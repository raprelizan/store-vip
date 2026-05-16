import { Module } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';
import { NotificationsModule } from '../notifications/notifications.module';
import { WebhooksController } from './webhooks.controller';

@Module({ imports: [NotificationsModule], controllers: [WebhooksController], providers: [PrismaService] })
export class WebhooksModule {}
