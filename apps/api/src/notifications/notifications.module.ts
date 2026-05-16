import { Module } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';
import { NotificationsController } from './notifications.controller';
import { NotificationsGateway } from './notifications.gateway';
import { NotificationsService } from './notifications.service';

@Module({ controllers: [NotificationsController], providers: [NotificationsService, NotificationsGateway, PrismaService], exports: [NotificationsGateway] })
export class NotificationsModule {}
