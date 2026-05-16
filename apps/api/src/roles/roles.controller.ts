import { Body, Controller, Get, Patch, Post } from '@nestjs/common';
import { ArrayNotEmpty, IsArray, IsOptional, IsString } from 'class-validator';
import { RolesService } from './roles.service';

class CreateRoleDto {
  @IsString()
  name!: string;

  @IsOptional()
  @IsString()
  description?: string;

  @IsArray()
  @ArrayNotEmpty()
  permissionKeys!: string[];
}

class AssignRoleDto {
  @IsString()
  userId!: string;

  @IsString()
  roleId!: string;

  @IsOptional()
  @IsString()
  adminId?: string;
}

@Controller('roles')
export class RolesController {
  constructor(private readonly rolesService: RolesService) {}

  @Get()
  roles() {
    return this.rolesService.roles();
  }

  @Get('permissions')
  permissions() {
    return this.rolesService.permissions();
  }

  @Post()
  create(@Body() dto: CreateRoleDto) {
    return this.rolesService.createRole(dto.name, dto.description, dto.permissionKeys);
  }

  @Patch('assign')
  assign(@Body() dto: AssignRoleDto) {
    return this.rolesService.assignRole(dto.userId, dto.roleId, dto.adminId);
  }
}
