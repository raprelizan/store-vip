import { Body, Controller, Get, Param, Patch, Post, Query } from '@nestjs/common';
import { IsIn, IsOptional, IsString } from 'class-validator';
import { NotificationsService } from './notifications.service';

class CreateNotificationDto {
  @IsString()
  title!: string;

  @IsString()
  body!: string;

  @IsOptional()
  @IsString()
  userId?: string;

  @IsOptional()
  @IsIn(['IN_APP', 'EMAIL'])
  channel?: 'IN_APP' | 'EMAIL';
}

@Controller('notifications')
export class NotificationsController {
  constructor(private readonly notifications: NotificationsService) {}

  @Get()
  list(@Query('userId') userId?: string) {
    return this.notifications.list(userId);
  }

  @Post()
  create(@Body() dto: CreateNotificationDto) {
    return this.notifications.create(dto.title, dto.body, dto.userId, dto.channel);
  }

  @Patch(':id/read')
  markRead(@Param('id') id: string) {
    return this.notifications.markRead(id);
  }
}
