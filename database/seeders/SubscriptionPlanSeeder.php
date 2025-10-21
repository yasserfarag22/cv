<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $plans = [
            // Free Plan
            [
                'name' => 'مجاني',
                'slug' => 'free',
                'price' => 0.00,
                'billing_period' => 'monthly',
                'stripe_price_id' => null,
                'features' => [
                    'إنشاء سيرة ذاتية واحدة',
                    'الوصول للقوالب الأساسية',
                    'تصدير PDF فقط',
                    'دعم عبر البريد الإلكتروني',
                ],
                'limits' => [
                    'max_resumes' => 1,
                    'max_templates' => 5,
                    'premium_templates' => false,
                    'export_formats' => ['pdf'],
                    'remove_watermark' => false,
                    'ai_words_limit' => 0,
                    'cover_letters' => false,
                    'custom_domain' => false,
                    'analytics' => false,
                ],
                'is_active' => true,
                'trial_days' => 0,
                'sort_order' => 1,
            ],

            // Basic Plan
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'price' => 9.99,
                'billing_period' => 'monthly',
                'stripe_price_id' => 'price_basic_monthly',
                'features' => [
                    '5 سير ذاتية',
                    'جميع القوالب الأساسية',
                    'تصدير PDF + Word',
                    'بدون علامة مائية',
                    '1000 كلمة بالذكاء الاصطناعي',
                    'دعم أولوية',
                ],
                'limits' => [
                    'max_resumes' => 5,
                    'max_templates' => 10,
                    'premium_templates' => false,
                    'export_formats' => ['pdf', 'word'],
                    'remove_watermark' => true,
                    'ai_words_limit' => 1000,
                    'cover_letters' => true,
                    'custom_domain' => false,
                    'analytics' => false,
                ],
                'is_active' => true,
                'trial_days' => 7,
                'sort_order' => 2,
            ],

            // Basic Yearly
            [
                'name' => 'Basic سنوي',
                'slug' => 'basic-yearly',
                'price' => 99.99,
                'billing_period' => 'yearly',
                'stripe_price_id' => 'price_basic_yearly',
                'features' => [
                    '5 سير ذاتية',
                    'جميع القوالب الأساسية',
                    'تصدير PDF + Word',
                    'بدون علامة مائية',
                    '1000 كلمة بالذكاء الاصطناعي',
                    'دعم أولوية',
                    'وفر شهرين مجاناً',
                ],
                'limits' => [
                    'max_resumes' => 5,
                    'max_templates' => 10,
                    'premium_templates' => false,
                    'export_formats' => ['pdf', 'word'],
                    'remove_watermark' => true,
                    'ai_words_limit' => 1000,
                    'cover_letters' => true,
                    'custom_domain' => false,
                    'analytics' => false,
                ],
                'is_active' => true,
                'trial_days' => 14,
                'sort_order' => 3,
            ],

            // Pro Plan
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price' => 19.99,
                'billing_period' => 'monthly',
                'stripe_price_id' => 'price_pro_monthly',
                'features' => [
                    'سير ذاتية غير محدودة',
                    'جميع القوالب المميزة',
                    'تصدير جميع الصيغ (PDF, Word, HTML, Image)',
                    'بدون علامة مائية',
                    'ذكاء اصطناعي غير محدود',
                    'خطابات تغطية غير محدودة',
                    'تخصيص كامل للقوالب',
                    'تحليلات متقدمة',
                    'دومين مخصص',
                    'دعم VIP على مدار الساعة',
                ],
                'limits' => [
                    'max_resumes' => 999999,
                    'max_templates' => 999999,
                    'premium_templates' => true,
                    'export_formats' => ['pdf', 'word', 'html', 'image'],
                    'remove_watermark' => true,
                    'ai_words_limit' => 999999,
                    'cover_letters' => true,
                    'custom_domain' => true,
                    'analytics' => true,
                    'priority_support' => true,
                    'custom_branding' => true,
                ],
                'is_active' => true,
                'trial_days' => 14,
                'sort_order' => 4,
            ],

            // Pro Yearly
            [
                'name' => 'Pro سنوي',
                'slug' => 'pro-yearly',
                'price' => 199.99,
                'billing_period' => 'yearly',
                'stripe_price_id' => 'price_pro_yearly',
                'features' => [
                    'سير ذاتية غير محدودة',
                    'جميع القوالب المميزة',
                    'تصدير جميع الصيغ',
                    'بدون علامة مائية',
                    'ذكاء اصطناعي غير محدود',
                    'خطابات تغطية غير محدودة',
                    'تخصيص كامل للقوالب',
                    'تحليلات متقدمة',
                    'دومين مخصص',
                    'دعم VIP على مدار الساعة',
                    'وفر شهرين مجاناً',
                ],
                'limits' => [
                    'max_resumes' => 999999,
                    'max_templates' => 999999,
                    'premium_templates' => true,
                    'export_formats' => ['pdf', 'word', 'html', 'image'],
                    'remove_watermark' => true,
                    'ai_words_limit' => 999999,
                    'cover_letters' => true,
                    'custom_domain' => true,
                    'analytics' => true,
                    'priority_support' => true,
                    'custom_branding' => true,
                ],
                'is_active' => true,
                'trial_days' => 14,
                'sort_order' => 5,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::create($plan);
        }

        $this->command->info('✅ تم إنشاء ' . count($plans) . ' خطة اشتراك بنجاح!');
    }
}
