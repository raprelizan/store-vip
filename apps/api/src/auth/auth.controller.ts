import { Body, Controller, Param, Patch, Post } from '@nestjs/common';
import { IsEmail, IsString, MinLength } from 'class-validator';
import { AuthService } from './auth.service';

class LoginDto {
  @IsEmail()
  email!: string;

  @IsString()
  @MinLength(8)
  password!: string;
}

class RegisterDto extends LoginDto {
  @IsString()
  name!: string;
}

class ResetPasswordDto {
  @IsEmail()
  email!: string;
}

@Controller('auth')
export class AuthController {
  constructor(private readonly auth: AuthService) {}

  @Post('register')
  register(@Body() dto: RegisterDto) {
    return this.auth.register(dto.name, dto.email, dto.password);
  }

  @Post('login')
  login(@Body() dto: LoginDto) {
    return this.auth.login(dto.email, dto.password);
  }

  @Post('password-reset')
  requestPasswordReset(@Body() dto: ResetPasswordDto) {
    return this.auth.requestPasswordReset(dto.email);
  }

  @Patch('verify-email/:userId')
  verifyEmail(@Param('userId') userId: string) {
    return this.auth.verifyEmail(userId);
  }
}
