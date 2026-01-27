<?php

namespace Database\Seeders;

use PDO;

class SettingsSeeder
{
    public function __construct(private PDO $pdo)
    {
    }

    public function run(): void
    {
        $settings = [
            ['store_name', 'Store VIP'],
            ['store_tagline', 'Order fast. Deliver smarter.'],
            ['contact_phone', '+21300000000'],
            ['contact_email', 'support@storevip.dz'],
            ['contact_address', 'Algiers, Algeria'],
            ['whatsapp_enabled', '1'],
            ['maintenance', '0'],
            ['home_hero_title', 'Order fast. Deliver smarter.'],
            ['home_hero_subtitle', 'Modern, lightweight storefront built for Algeria. Reliable shipping across all 58 wilayas with transparent delivery pricing.'],
            ['home_primary_cta_text', 'Browse Products'],
            ['home_primary_cta_link', '/products'],
            ['home_secondary_cta_text', 'Learn More'],
            ['home_secondary_cta_link', '/page?slug=about'],
            ['home_categories_title', 'Categories'],
            ['home_featured_title', 'Featured Products'],
            ['home_custom_html', ''],
            ['home_custom_css', ''],
            ['home_custom_js', ''],
            ['dashboard_title', 'Dashboard Overview'],
            ['dashboard_subtitle', 'Track orders, visitors, and store performance.'],
            ['footer_note', 'Fast ordering across Algeria'],
            ['order_code_prefix', 'TH200'],
            ['order_code_padding', '4'],
        ];

        foreach ($settings as $setting) {
            $stmt = $this->pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)');
            $stmt->execute([$setting[0], $setting[1]]);
        }
    }
}
