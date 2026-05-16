import { Body, Controller, Get, Put, Query } from '@nestjs/common';
import { Allow, IsOptional, IsString } from 'class-validator';
import { SettingsService } from './settings.service';

class UpsertSettingDto {
  @IsString()
  key!: string;

  @Allow()
  value!: unknown;

  @IsOptional()
  @IsString()
  storeId?: string;
}

@Controller('settings')
export class SettingsController {
  constructor(private readonly settings: SettingsService) {}

  @Get()
  list(@Query('storeId') storeId?: string) {
    return this.settings.list(storeId);
  }

  @Put()
  upsert(@Body() dto: UpsertSettingDto) {
    return this.settings.upsert(dto.key, dto.value, dto.storeId);
  }
}
