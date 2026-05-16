import { ConflictException, Injectable, NotFoundException, UnauthorizedException } from '@nestjs/common';
import { JwtService } from '@nestjs/jwt';
import { PrismaService } from '../common/prisma.service';
import * as bcrypt from 'bcrypt';

@Injectable()
export class AuthService {
  constructor(private readonly prisma: PrismaService, private readonly jwt: JwtService) {}

  async register(name: string, email: string, password: string) {
    const existing = await this.prisma.user.findUnique({ where: { email } });
    if (existing) throw new ConflictException('Email is already registered');

    const agentRole = await this.prisma.role.findFirst({ where: { name: 'Agent' } });
    if (!agentRole) throw new NotFoundException('Agent role has not been seeded');

    const user = await this.prisma.user.create({
      data: {
        name,
        email,
        passwordHash: await bcrypt.hash(password, 12),
        roleId: agentRole.id,
        status: 'PENDING',
        isApproved: false
      },
      select: { id: true, name: true, email: true, status: true, createdAt: true }
    });

    await this.prisma.activityLog.create({ data: { userId: user.id, action: 'AGENT_REGISTERED', entity: 'User', entityId: user.id } });
    return { user, message: 'Registration received. An administrator must approve this agent account.' };
  }

  async login(email: string, password: string) {
    const user = await this.prisma.user.findUnique({
      where: { email },
      include: { role: { include: { permissions: { include: { permission: true } } } } }
    });

    if (!user || !user.isApproved || !(await bcrypt.compare(password, user.passwordHash))) {
      throw new UnauthorizedException('Invalid credentials or pending approval');
    }

    await this.prisma.activityLog.create({ data: { userId: user.id, action: 'LOGIN', entity: 'User', entityId: user.id } });

    return {
      accessToken: await this.jwt.signAsync({
        sub: user.id,
        role: user.role.name,
        permissions: user.role.permissions.map((rolePermission) => rolePermission.permission.key)
      }),
      user: { id: user.id, name: user.name, role: user.role.name }
    };
  }

  async requestPasswordReset(email: string) {
    const user = await this.prisma.user.findUnique({ where: { email } });
    if (user) await this.prisma.activityLog.create({ data: { userId: user.id, action: 'PASSWORD_RESET_REQUESTED', entity: 'User', entityId: user.id } });
    return { message: 'If the email exists, a password reset link will be sent.' };
  }

  async verifyEmail(userId: string) {
    const user = await this.prisma.user.update({ where: { id: userId }, data: { emailVerifiedAt: new Date() } });
    await this.prisma.activityLog.create({ data: { userId, action: 'EMAIL_VERIFIED', entity: 'User', entityId: userId } });
    return user;
  }
}
