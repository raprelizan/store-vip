import { Injectable } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';

@Injectable()
export class AgentsService {
  constructor(private readonly prisma: PrismaService) {}

  list(status?: 'PENDING' | 'APPROVED' | 'SUSPENDED') {
    return this.prisma.user.findMany({
      where: { role: { name: { in: ['Agent', 'Supervisor'] } }, ...(status ? { status } : {}) },
      select: {
        id: true,
        name: true,
        email: true,
        avatarUrl: true,
        status: true,
        isApproved: true,
        createdAt: true,
        role: { select: { name: true } },
        _count: { select: { assignedOrders: true, withdrawals: true, logs: true } }
      },
      orderBy: { createdAt: 'desc' }
    });
  }

  async approve(agentId: string, adminId?: string) {
    const agent = await this.prisma.user.update({
      where: { id: agentId },
      data: { status: 'APPROVED', isApproved: true }
    });

    await this.prisma.activityLog.create({
      data: { userId: adminId, action: 'AGENT_APPROVED', entity: 'User', entityId: agentId }
    });

    return agent;
  }

  performance(agentId: string) {
    return this.prisma.order.groupBy({
      by: ['status'],
      where: { assignedAgentId: agentId },
      _count: { _all: true },
      _sum: { price: true }
    });
  }
}
