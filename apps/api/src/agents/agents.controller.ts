import { Body, Controller, Get, Param, Patch, Query } from '@nestjs/common';
import { IsOptional, IsString } from 'class-validator';
import { AgentsService } from './agents.service';

class ApproveAgentDto {
  @IsOptional()
  @IsString()
  adminId?: string;
}

@Controller('agents')
export class AgentsController {
  constructor(private readonly agents: AgentsService) {}

  @Get()
  list(@Query('status') status?: 'PENDING' | 'APPROVED' | 'SUSPENDED') {
    return this.agents.list(status);
  }

  @Patch(':id/approve')
  approve(@Param('id') id: string, @Body() dto: ApproveAgentDto) {
    return this.agents.approve(id, dto.adminId);
  }

  @Get(':id/performance')
  performance(@Param('id') id: string) {
    return this.agents.performance(id);
  }
}
