<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Footer Settings
        $footerSettings = [
            [
                'key' => 'footer_tagline',
                'value' => 'Premium barber experience for men who care about detail. Modern cuts, classic style.',
                'group' => 'footer',
                'type' => 'textarea',
                'description' => 'Footer tagline/description',
            ],
            [
                'key' => 'footer_address',
                'value' => '123 Barber Street, City',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Business address',
            ],
            [
                'key' => 'footer_phone',
                'value' => '+1 (555) 123-4567',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Contact phone number',
            ],
            [
                'key' => 'footer_email',
                'value' => 'info@barbarsden.com',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Contact email',
            ],
            [
                'key' => 'footer_facebook',
                'value' => '#',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Facebook URL',
            ],
            [
                'key' => 'footer_instagram',
                'value' => '#',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Instagram URL',
            ],
            [
                'key' => 'footer_twitter',
                'value' => '#',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Twitter URL',
            ],
            [
                'key' => 'footer_hours_monday_friday',
                'value' => '9:00 AM - 7:00 PM',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Monday to Friday hours',
            ],
            [
                'key' => 'footer_hours_saturday',
                'value' => '8:00 AM - 6:00 PM',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Saturday hours',
            ],
            [
                'key' => 'footer_hours_sunday',
                'value' => '10:00 AM - 4:00 PM',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Sunday hours',
            ],
            [
                'key' => 'footer_copyright',
                'value' => "© " . date('Y') . " Barbar's Den. All rights reserved.",
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Copyright text',
            ],
            [
                'key' => 'footer_privacy_link',
                'value' => '#',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Privacy Policy link',
            ],
            [
                'key' => 'footer_terms_link',
                'value' => '#',
                'group' => 'footer',
                'type' => 'text',
                'description' => 'Terms of Service link',
            ],
        ];

        // Hero Settings
        $heroSettings = [
            [
                'key' => 'hero_heading',
                'value' => 'Modern Cuts.',
                'group' => 'hero',
                'type' => 'text',
                'description' => 'Hero main heading',
            ],
            [
                'key' => 'hero_heading_highlight',
                'value' => 'Classic Style.',
                'group' => 'hero',
                'type' => 'text',
                'description' => 'Hero heading highlight text',
            ],
            [
                'key' => 'hero_description',
                'value' => 'Premium barber experience for men who care about detail.',
                'group' => 'hero',
                'type' => 'textarea',
                'description' => 'Hero description',
            ],
            [
                'key' => 'hero_button_text',
                'value' => 'Book Appointment',
                'group' => 'hero',
                'type' => 'text',
                'description' => 'Hero button text',
            ],
            [
                'key' => 'hero_button_link',
                'value' => '#contact',
                'group' => 'hero',
                'type' => 'text',
                'description' => 'Hero button link',
            ],
        ];

        foreach (array_merge($footerSettings, $heroSettings) as $setting) {
            Setting::create($setting);
        }
    }
}
