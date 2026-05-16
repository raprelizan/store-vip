import { Body, Controller, Headers, Post, UnauthorizedException } from '@nestjs/common';
import { PrismaService } from '../common/prisma.service';
import { NotificationsGateway } from '../notifications/notifications.gateway';
import { createHmac, timingSafeEqual } from 'crypto';
@Controller('webhooks')
export class WebhooksController {
  constructor(private prisma: PrismaService, private realtime: NotificationsGateway) {}
  @Post('orders') async order(@Headers('x-store-key') key: string, @Headers('x-signature') signature: string, @Body() body: any) {
    const store = await this.prisma.store.findUnique({ where: { apiKey: key } });
    if (!store) throw new UnauthorizedException('Invalid store key');
    const expected = createHmac('sha256', store.webhookSecret).update(JSON.stringify(body)).digest('hex');
    const supplied = Buffer.from(signature ?? '', 'hex');
    const expectedBuffer = Buffer.from(expected, 'hex');
    if (supplied.length !== expectedBuffer.length || !timingSafeEqual(supplied, expectedBuffer)) throw new UnauthorizedException('Invalid signature');
    const order = await this.prisma.order.create({ data: { storeId: store.id, customerName: body.customerName, phone: body.phone, address: body.address, wilaya: body.wilaya, products: body.products, quantity: body.quantity ?? 1, price: body.price, notes: body.notes, source: body.source ?? 'webhook', status: 'NEW' } });
    this.realtime.emitOrderCreated(order);
    return { ok: true, orderId: order.id };
  }
}
