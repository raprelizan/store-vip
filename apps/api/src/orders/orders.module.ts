import { Module } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';
import { NotificationsModule } from '../notifications/notifications.module';
import { OrdersController } from './orders.controller';
import { OrdersService } from './orders.service';

@Module({ imports: [NotificationsModule], controllers: [OrdersController], providers: [OrdersService, PrismaService] })
export class OrdersModule {}
