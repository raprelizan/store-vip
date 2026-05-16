import { BadRequestException, Injectable } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';
import { NotificationsGateway } from '../notifications/notifications.gateway';

@Injectable()
export class OrdersService {
  constructor(private readonly prisma: PrismaService, private readonly realtime: NotificationsGateway) {}

  async listQueue() {
    return this.prisma.order.findMany({
      where: { status: { in: ['NEW', 'NO_ANSWER', 'FOLLOW_UP'] } },
      orderBy: { createdAt: 'asc' },
      include: { store: true, lock: true }
    });
  }

  async lock(orderId: string, agentId: string, seconds = 600) {
    const expiresAt = new Date(Date.now() + seconds * 1000);
    const existing = await this.prisma.orderLock.findUnique({ where: { orderId } });

    if (existing && existing.expiresAt > new Date() && existing.agentId !== agentId) {
      throw new BadRequestException('Order is locked by another agent');
    }

    const lock = await this.prisma.orderLock.upsert({
      where: { orderId },
      update: { agentId, expiresAt },
      create: { orderId, agentId, expiresAt }
    });

    this.realtime.emitOrderUpdated({ orderId, lock });
    return lock;
  }

  async decide(orderId: string, agentId: string, status: 'CONFIRMED' | 'REJECTED' | 'NO_ANSWER' | 'WRONG_NUMBER' | 'FAKE' | 'DUPLICATE', reason?: string) {
    if (['REJECTED', 'WRONG_NUMBER', 'FAKE', 'DUPLICATE'].includes(status) && !reason) {
      throw new BadRequestException('Reason is mandatory');
    }

    await this.prisma.orderLock.deleteMany({ where: { orderId } });

    const order = await this.prisma.order.update({
      where: { id: orderId },
      data: { status, assignedAgentId: agentId, rejectionReason: reason, processedAt: new Date() }
    });

    if (status === 'CONFIRMED') {
      await this.prisma.commissionLedger.create({
        data: { agentId, orderId, amount: Number(order.price) * 0.05, reason: 'ORDER_CONFIRMED' }
      });
    }

    await this.prisma.activityLog.create({ data: { userId: agentId, action: `ORDER_${status}`, entity: 'Order', entityId: orderId } });
    this.realtime.emitOrderUpdated(order);
    return order;
  }
}
