import { Injectable } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';

@Injectable()
export class AnalyticsService {
  constructor(private readonly prisma: PrismaService) {}

  async dashboard() {
    const [ordersByStatus, onlineAgents, withdrawals, revenue] = await Promise.all([
      this.prisma.order.groupBy({ by: ['status'], _count: { _all: true }, _sum: { price: true } }),
      this.prisma.user.count({ where: { role: { name: 'Agent' }, isApproved: true } }),
      this.prisma.withdrawal.groupBy({ by: ['status'], _count: { _all: true }, _sum: { amount: true } }),
      this.prisma.order.aggregate({ where: { status: 'CONFIRMED' }, _sum: { price: true }, _count: true })
    ]);

    const confirmed = ordersByStatus.find((item) => item.status === 'CONFIRMED')?._count._all ?? 0;
    const rejected = ordersByStatus.find((item) => item.status === 'REJECTED')?._count._all ?? 0;
    const totalDecided = confirmed + rejected;

    return {
      ordersByStatus,
      onlineAgents,
      withdrawals,
      revenue,
      successRate: totalDecided === 0 ? 0 : Number(((confirmed / totalDecided) * 100).toFixed(2))
    };
  }

  topAgents(limit = 10) {
    return this.prisma.user.findMany({
      where: { role: { name: 'Agent' }, isApproved: true },
      take: limit,
      select: {
        id: true,
        name: true,
        avatarUrl: true,
        assignedOrders: { where: { status: 'CONFIRMED' }, select: { id: true, price: true } },
        _count: { select: { assignedOrders: true } }
      },
      orderBy: { assignedOrders: { _count: 'desc' } }
    });
  }
}
