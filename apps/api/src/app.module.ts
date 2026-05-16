import { Module } from '@nestjs/common';
import { ConfigModule } from '@nestjs/config';
import { ThrottlerModule } from '@nestjs/throttler';
import { AuthModule } from './auth/auth.module';
import { OrdersModule } from './orders/orders.module';
import { WebhooksModule } from './webhooks/webhooks.module';
import { PrismaService } from './common/prisma.service';
import { AgentsModule } from './agents/agents.module';
import { WithdrawalsModule } from './withdrawals/withdrawals.module';
import { RolesModule } from './roles/roles.module';
import { AnalyticsModule } from './analytics/analytics.module';
import { SettingsModule } from './settings/settings.module';
import { NotificationsModule } from './notifications/notifications.module';
import { StoresModule } from './stores/stores.module';

@Module({
  imports: [
    ConfigModule.forRoot({ isGlobal: true }),
    ThrottlerModule.forRoot([{ ttl: 60000, limit: 120 }]),
    AuthModule,
    OrdersModule,
    WebhooksModule,
    AgentsModule,
    WithdrawalsModule,
    RolesModule,
    AnalyticsModule,
    SettingsModule,
    NotificationsModule,
    StoresModule
  ],
  providers: [PrismaService]
})
export class AppModule {}
