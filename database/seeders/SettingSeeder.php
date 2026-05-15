<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General Settings
            ['key' => 'store_name', 'value' => 'POS Store', 'type' => 'text', 'group' => 'general'],
            ['key' => 'store_email', 'value' => 'store@pos.com', 'type' => 'email', 'group' => 'general'],
            ['key' => 'store_phone', 'value' => '+855 12 345 678', 'type' => 'text', 'group' => 'general'],
            ['key' => 'store_address', 'value' => 'Phnom Penh, Cambodia', 'type' => 'textarea', 'group' => 'general'],
            ['key' => 'currency', 'value' => 'USD', 'type' => 'select', 'group' => 'general'],
            ['key' => 'timezone', 'value' => 'Asia/Phnom_Penh', 'type' => 'select', 'group' => 'general'],
            ['key' => 'auto_logout', 'value' => '30', 'type' => 'number', 'group' => 'general'],

            // Appearance Settings
            ['key' => 'theme', 'value' => 'light', 'type' => 'select', 'group' => 'appearance'],
            ['key' => 'compact_mode', 'value' => '0', 'type' => 'boolean', 'group' => 'appearance'],
            ['key' => 'collapsed_sidebar', 'value' => '0', 'type' => 'boolean', 'group' => 'appearance'],
            ['key' => 'accent_color', 'value' => '#6366f1', 'type' => 'color', 'group' => 'appearance'],

            // Notification Settings
            ['key' => 'browser_notifications', 'value' => '1', 'type' => 'boolean', 'group' => 'notifications'],
            ['key' => 'sound_effects', 'value' => '1', 'type' => 'boolean', 'group' => 'notifications'],
            ['key' => 'order_confirmation', 'value' => '1', 'type' => 'boolean', 'group' => 'notifications'],
            ['key' => 'low_stock_alert', 'value' => '1', 'type' => 'boolean', 'group' => 'notifications'],
            ['key' => 'low_stock_threshold', 'value' => '5', 'type' => 'number', 'group' => 'notifications'],
            ['key' => 'daily_summary', 'value' => '0', 'type' => 'boolean', 'group' => 'notifications'],
            ['key' => 'weekly_reports', 'value' => '0', 'type' => 'boolean', 'group' => 'notifications'],

            // Security Settings
            ['key' => 'two_factor_auth', 'value' => '0', 'type' => 'boolean', 'group' => 'security'],
            ['key' => 'session_timeout', 'value' => '30', 'type' => 'select', 'group' => 'security'],
            ['key' => 'login_alerts', 'value' => '0', 'type' => 'boolean', 'group' => 'security'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
