import { Module } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';
import { NotificationsModule } from '../notifications/notifications.module';
import { WithdrawalsController } from './withdrawals.controller';
import { WithdrawalsService } from './withdrawals.service';

@Module({ imports: [NotificationsModule], controllers: [WithdrawalsController], providers: [WithdrawalsService, PrismaService] })
export class WithdrawalsModule {}
