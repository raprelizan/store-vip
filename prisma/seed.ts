import { PrismaClient } from '@prisma/client';
import * as bcrypt from 'bcrypt';
import { randomBytes } from 'crypto';

const prisma = new PrismaClient();

const permissions = [
  ['manage_agents', 'Manage agents'],
  ['manage_orders', 'Manage orders'],
  ['approve_withdrawals', 'Approve withdrawals'],
  ['access_analytics', 'Access analytics'],
  ['view_financial_data', 'View financial data'],
  ['modify_commissions', 'Modify commissions'],
  ['delete_users', 'Delete users'],
  ['manage_roles', 'Manage roles'],
  ['manage_settings', 'Manage settings'],
  ['manage_stores', 'Manage stores']
];

async function main() {
  for (const [key, label] of permissions) {
    await prisma.permission.upsert({ where: { key }, update: { label }, create: { key, label } });
  }

  const allPermissions = await prisma.permission.findMany();
  const admin = await prisma.role.upsert({ where: { name: 'Admin' }, update: {}, create: { name: 'Admin', description: 'Full platform administrator' } });
  const supervisor = await prisma.role.upsert({ where: { name: 'Supervisor' }, update: {}, create: { name: 'Supervisor', description: 'Team lead with analytics and order access' } });
  const agent = await prisma.role.upsert({ where: { name: 'Agent' }, update: {}, create: { name: 'Agent', description: 'COD confirmation agent' } });

  await prisma.rolePermission.createMany({
    data: allPermissions.map((permission) => ({ roleId: admin.id, permissionId: permission.id })),
    skipDuplicates: true
  });

  const supervisorPermissions = allPermissions.filter((permission) => ['manage_orders', 'access_analytics', 'view_financial_data'].includes(permission.key));
  await prisma.rolePermission.createMany({ data: supervisorPermissions.map((permission) => ({ roleId: supervisor.id, permissionId: permission.id })), skipDuplicates: true });

  const agentPermissions = allPermissions.filter((permission) => permission.key === 'manage_orders');
  await prisma.rolePermission.createMany({ data: agentPermissions.map((permission) => ({ roleId: agent.id, permissionId: permission.id })), skipDuplicates: true });

  await prisma.user.upsert({
    where: { email: 'admin@storevip.local' },
    update: {},
    create: { name: 'Store VIP Admin', email: 'admin@storevip.local', passwordHash: await bcrypt.hash('ChangeMe123!', 12), roleId: admin.id, isApproved: true, status: 'APPROVED', emailVerifiedAt: new Date() }
  });

  const store = await prisma.store.upsert({
    where: { apiKey: 'sv_demo_key' },
    update: {},
    create: { name: 'Demo COD Store', apiKey: 'sv_demo_key', webhookSecret: randomBytes(32).toString('hex') }
  });

  await prisma.achievement.createMany({
    data: [
      { key: 'confirmed_100', name: 'Bronze Caller', description: 'Confirm 100 COD orders', threshold: 100, reward: 'Starter bonus' },
      { key: 'confirmed_500', name: 'Neon Closer', description: 'Confirm 500 COD orders', threshold: 500, reward: 'Commission booster' },
      { key: 'confirmed_1000', name: 'COD Legend', description: 'Confirm 1000 COD orders', threshold: 1000, reward: 'Reward eligibility' }
    ],
    skipDuplicates: true
  });

  await prisma.setting.upsert({
    where: { storeId_key: { storeId: store.id, key: 'order_lock_timeout_seconds' } },
    update: { value: 600 },
    create: { storeId: store.id, key: 'order_lock_timeout_seconds', value: 600 }
  });
}

main().finally(async () => prisma.$disconnect());
