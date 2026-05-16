import { Body, Controller, Get, Param, Patch, Post } from '@nestjs/common';
import { IsString } from 'class-validator';
import { StoresService } from './stores.service';

class CreateStoreDto {
  @IsString()
  name!: string;
}

@Controller('stores')
export class StoresController {
  constructor(private readonly stores: StoresService) {}

  @Get()
  list() {
    return this.stores.list();
  }

  @Post()
  create(@Body() dto: CreateStoreDto) {
    return this.stores.create(dto.name);
  }

  @Patch(':id/rotate-keys')
  rotateKeys(@Param('id') id: string) {
    return this.stores.rotateKeys(id);
  }
}
