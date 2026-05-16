import { BadRequestException, Injectable } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';
import { NotificationsGateway } from '../notifications/notifications.gateway';

@Injectable()
export class WithdrawalsService {
  constructor(private readonly prisma: PrismaService, private readonly realtime: NotificationsGateway) {}

  list(status?: 'PENDING' | 'APPROVED' | 'REJECTED') {
    return this.prisma.withdrawal.findMany({
      where: status ? { status } : {},
      include: { agent: { select: { id: true, name: true, email: true } } },
      orderBy: { createdAt: 'desc' }
    });
  }

  async request(agentId: string, amount: number, method: 'CASH' | 'CCP' | 'BARIDIMOB' | 'BANK_TRANSFER' | 'BINANCE' | 'USDT') {
    if (amount <= 0) throw new BadRequestException('Withdrawal amount must be greater than zero');

    const withdrawal = await this.prisma.withdrawal.create({ data: { agentId, amount, method } });
    await this.prisma.activityLog.create({ data: { userId: agentId, action: 'WITHDRAWAL_REQUESTED', entity: 'Withdrawal', entityId: withdrawal.id } });
    this.realtime.emitNotification({ title: 'Withdrawal requested', withdrawalId: withdrawal.id });
    return withdrawal;
  }

  async decide(id: string, adminId: string, status: 'APPROVED' | 'REJECTED', adminNote?: string) {
    const withdrawal = await this.prisma.withdrawal.update({
      where: { id },
      data: { status, adminNote, decidedAt: new Date() }
    });

    await this.prisma.activityLog.create({ data: { userId: adminId, action: `WITHDRAWAL_${status}`, entity: 'Withdrawal', entityId: id } });
    this.realtime.emitNotification({ title: `Withdrawal ${status.toLowerCase()}`, withdrawalId: id });
    return withdrawal;
  }
}
