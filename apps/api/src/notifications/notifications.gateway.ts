import { WebSocketGateway, WebSocketServer } from '@nestjs/websockets';
import { Server } from 'socket.io';
@WebSocketGateway({ cors: { origin: process.env.WEB_ORIGIN ?? '*' }, namespace: 'realtime' })
export class NotificationsGateway {
  @WebSocketServer() server!: Server;
  emitOrderCreated(payload: unknown) { this.server.emit('orders.created', payload); }
  emitOrderUpdated(payload: unknown) { this.server.emit('orders.updated', payload); }
  emitNotification(payload: unknown) { this.server.emit('notifications.created', payload); }
}
