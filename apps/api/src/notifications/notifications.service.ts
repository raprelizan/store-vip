import { Injectable } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';
import { NotificationsGateway } from './notifications.gateway';

@Injectable()
export class NotificationsService {
  constructor(private readonly prisma: PrismaService, private readonly realtime: NotificationsGateway) {}

  list(userId?: string) {
    return this.prisma.notification.findMany({ where: userId ? { userId } : {}, orderBy: { createdAt: 'desc' }, take: 100 });
  }

  async create(title: string, body: string, userId?: string, channel: 'IN_APP' | 'EMAIL' = 'IN_APP') {
    const notification = await this.prisma.notification.create({ data: { title, body, userId, channel } });
    this.realtime.emitNotification(notification);
    return notification;
  }

  markRead(id: string) {
    return this.prisma.notification.update({ where: { id }, data: { readAt: new Date() } });
  }
}
