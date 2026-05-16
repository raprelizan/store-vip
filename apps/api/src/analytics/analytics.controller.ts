import { Controller, Get, Query } from '@nestjs/common';
import { AnalyticsService } from './analytics.service';

@Controller('analytics')
export class AnalyticsController {
  constructor(private readonly analytics: AnalyticsService) {}

  @Get('dashboard')
  dashboard() {
    return this.analytics.dashboard();
  }

  @Get('top-agents')
  topAgents(@Query('limit') limit?: string) {
    return this.analytics.topAgents(limit ? Number(limit) : 10);
  }
}
