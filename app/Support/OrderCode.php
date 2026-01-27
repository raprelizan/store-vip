<?php

namespace App\Support;

class OrderCode
{
    public static function format(int $orderId, array $settings): string
    {
        $prefix = trim((string)($settings['order_code_prefix'] ?? ''));
        $padding = (int)($settings['order_code_padding'] ?? 4);
        if ($padding < 1) {
            $padding = 1;
        }
        if ($padding > 12) {
            $padding = 12;
        }
        $number = str_pad((string)$orderId, $padding, '0', STR_PAD_LEFT);

        return $prefix . $number;
    }
}
