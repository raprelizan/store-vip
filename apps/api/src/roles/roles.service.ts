import { Injectable } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';

@Injectable()
export class RolesService {
  constructor(private readonly prisma: PrismaService) {}

  permissions() {
    return this.prisma.permission.findMany({ orderBy: { key: 'asc' } });
  }

  roles() {
    return this.prisma.role.findMany({
      include: { permissions: { include: { permission: true } }, _count: { select: { users: true } } },
      orderBy: { name: 'asc' }
    });
  }

  async createRole(name: string, description: string | undefined, permissionKeys: string[]) {
    const permissions = await this.prisma.permission.findMany({ where: { key: { in: permissionKeys } } });
    return this.prisma.role.create({
      data: {
        name,
        description,
        permissions: { create: permissions.map((permission) => ({ permissionId: permission.id })) }
      },
      include: { permissions: { include: { permission: true } } }
    });
  }

  async assignRole(userId: string, roleId: string, adminId?: string) {
    const user = await this.prisma.user.update({ where: { id: userId }, data: { roleId } });
    await this.prisma.activityLog.create({ data: { userId: adminId, action: 'ROLE_ASSIGNED', entity: 'User', entityId: userId, metadata: { roleId } } });
    return user;
  }
}
