import { Body, Controller, Get, Param, Patch, Post, Query } from '@nestjs/common';
import { IsIn, IsNumber, IsOptional, IsString, Min } from 'class-validator';
import { WithdrawalsService } from './withdrawals.service';

class RequestWithdrawalDto {
  @IsString()
  agentId!: string;

  @IsNumber()
  @Min(1)
  amount!: number;

  @IsIn(['CASH', 'CCP', 'BARIDIMOB', 'BANK_TRANSFER', 'BINANCE', 'USDT'])
  method!: 'CASH' | 'CCP' | 'BARIDIMOB' | 'BANK_TRANSFER' | 'BINANCE' | 'USDT';
}

class DecideWithdrawalDto {
  @IsString()
  adminId!: string;

  @IsIn(['APPROVED', 'REJECTED'])
  status!: 'APPROVED' | 'REJECTED';

  @IsOptional()
  @IsString()
  adminNote?: string;
}

@Controller('withdrawals')
export class WithdrawalsController {
  constructor(private readonly withdrawals: WithdrawalsService) {}

  @Get()
  list(@Query('status') status?: 'PENDING' | 'APPROVED' | 'REJECTED') {
    return this.withdrawals.list(status);
  }

  @Post()
  request(@Body() dto: RequestWithdrawalDto) {
    return this.withdrawals.request(dto.agentId, dto.amount, dto.method);
  }

  @Patch(':id/decision')
  decide(@Param('id') id: string, @Body() dto: DecideWithdrawalDto) {
    return this.withdrawals.decide(id, dto.adminId, dto.status, dto.adminNote);
  }
}
