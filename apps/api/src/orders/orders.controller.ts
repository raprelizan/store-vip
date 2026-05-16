import { Body, Controller, Get, Param, Patch, Post } from '@nestjs/common';
import { IsIn, IsOptional, IsString } from 'class-validator';
import { OrdersService } from './orders.service';
class DecisionDto { @IsString() agentId!: string; @IsIn(['CONFIRMED','REJECTED','NO_ANSWER','WRONG_NUMBER','FAKE','DUPLICATE']) status!: 'CONFIRMED'|'REJECTED'|'NO_ANSWER'|'WRONG_NUMBER'|'FAKE'|'DUPLICATE'; @IsOptional() @IsString() reason?: string; }
@Controller('orders')
export class OrdersController { constructor(private orders: OrdersService) {} @Get('queue') queue(){ return this.orders.listQueue(); } @Post(':id/lock') lock(@Param('id') id:string,@Body('agentId') agentId:string){ return this.orders.lock(id, agentId); } @Patch(':id/decision') decide(@Param('id') id:string,@Body() dto:DecisionDto){ return this.orders.decide(id, dto.agentId, dto.status, dto.reason); } }
