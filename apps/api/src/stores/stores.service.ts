import { Injectable } from '@nestjs/common';
import { randomBytes } from 'crypto';
import { PrismaService } from '../common/prisma.service';

@Injectable()
export class StoresService {
  constructor(private readonly prisma: PrismaService) {}

  list() {
    return this.prisma.store.findMany({ include: { _count: { select: { orders: true } } }, orderBy: { createdAt: 'desc' } });
  }

  create(name: string) {
    return this.prisma.store.create({
      data: {
        name,
        apiKey: `sv_${randomBytes(24).toString('hex')}`,
        webhookSecret: randomBytes(32).toString('hex')
      }
    });
  }

  rotateKeys(id: string) {
    return this.prisma.store.update({
      where: { id },
      data: { apiKey: `sv_${randomBytes(24).toString('hex')}`, webhookSecret: randomBytes(32).toString('hex') }
    });
  }
}
