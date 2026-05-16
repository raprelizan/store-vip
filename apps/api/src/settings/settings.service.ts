import { Injectable } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';

@Injectable()
export class SettingsService {
  constructor(private readonly prisma: PrismaService) {}

  list(storeId?: string) {
    return this.prisma.setting.findMany({ where: { storeId: storeId ?? null }, orderBy: { key: 'asc' } });
  }

  upsert(key: string, value: unknown, storeId?: string) {
    return this.prisma.setting.upsert({
      where: { storeId_key: { storeId: storeId ?? null, key } },
      update: { value: value as object },
      create: { storeId, key, value: value as object }
    });
  }
}
