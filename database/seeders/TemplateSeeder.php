<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            // Classic Templates
            [
                'name' => 'كلاسيك بسيط',
                'slug' => 'classic-simple',
                'description' => 'قالب كلاسيكي بسيط ومهني، مناسب لجميع المجالات',
                'thumbnail' => 'templates/classic-simple.jpg',
                'category' => 'classic',
                'is_premium' => false,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#3b82f6',
                    'secondary_color' => '#1e40af',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'single-column',
                    'header_style' => 'centered',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'كلاسيك أنيق',
                'slug' => 'classic-elegant',
                'description' => 'تصميم كلاسيكي أنيق مع لمسات عصرية',
                'thumbnail' => 'templates/classic-elegant.jpg',
                'category' => 'classic',
                'is_premium' => false,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#1f2937',
                    'secondary_color' => '#6b7280',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'single-column',
                    'header_style' => 'left-aligned',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'كلاسيك احترافي',
                'slug' => 'classic-professional',
                'description' => 'قالب احترافي للمناصب الإدارية والتنفيذية',
                'thumbnail' => 'templates/classic-professional.jpg',
                'category' => 'classic',
                'is_premium' => true,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#0f172a',
                    'secondary_color' => '#334155',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'two-column',
                    'header_style' => 'centered',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],

            // Modern Templates
            [
                'name' => 'عصري ملون',
                'slug' => 'modern-colorful',
                'description' => 'تصميم عصري بألوان جذابة للمجالات الإبداعية',
                'thumbnail' => 'templates/modern-colorful.jpg',
                'category' => 'modern',
                'is_premium' => false,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#8b5cf6',
                    'secondary_color' => '#6366f1',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'single-column',
                    'header_style' => 'gradient',
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'عصري مينيمال',
                'slug' => 'modern-minimal',
                'description' => 'تصميم عصري بسيط يركز على المحتوى',
                'thumbnail' => 'templates/modern-minimal.jpg',
                'category' => 'modern',
                'is_premium' => true,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#10b981',
                    'secondary_color' => '#059669',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'single-column',
                    'header_style' => 'minimal',
                ],
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'عصري ديناميكي',
                'slug' => 'modern-dynamic',
                'description' => 'قالب عصري ديناميكي مع تصميم غير تقليدي',
                'thumbnail' => 'templates/modern-dynamic.jpg',
                'category' => 'modern',
                'is_premium' => true,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#f59e0b',
                    'secondary_color' => '#d97706',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'two-column',
                    'header_style' => 'side',
                ],
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'عصري تقني',
                'slug' => 'modern-tech',
                'description' => 'مصمم خصيصاً للمطورين ومهندسي البرمجيات',
                'thumbnail' => 'templates/modern-tech.jpg',
                'category' => 'modern',
                'is_premium' => true,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#06b6d4',
                    'secondary_color' => '#0891b2',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'two-column',
                    'header_style' => 'tech',
                ],
                'is_active' => true,
                'sort_order' => 7,
            ],

            // Creative Templates
            [
                'name' => 'إبداعي فني',
                'slug' => 'creative-artistic',
                'description' => 'تصميم إبداعي للفنانين والمصممين',
                'thumbnail' => 'templates/creative-artistic.jpg',
                'category' => 'creative',
                'is_premium' => true,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#ec4899',
                    'secondary_color' => '#db2777',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'asymmetric',
                    'header_style' => 'artistic',
                ],
                'is_active' => true,
                'sort_order' => 8,
            ],
            [
                'name' => 'إبداعي جريء',
                'slug' => 'creative-bold',
                'description' => 'تصميم جريء يبرز شخصيتك المميزة',
                'thumbnail' => 'templates/creative-bold.jpg',
                'category' => 'creative',
                'is_premium' => true,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#ef4444',
                    'secondary_color' => '#dc2626',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'creative',
                    'header_style' => 'bold',
                ],
                'is_active' => true,
                'sort_order' => 9,
            ],
            [
                'name' => 'إبداعي ملهم',
                'slug' => 'creative-inspiring',
                'description' => 'قالب ملهم للمبدعين ورواد الأعمال',
                'thumbnail' => 'templates/creative-inspiring.jpg',
                'category' => 'creative',
                'is_premium' => true,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#f97316',
                    'secondary_color' => '#ea580c',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'magazine',
                    'header_style' => 'inspiring',
                ],
                'is_active' => true,
                'sort_order' => 10,
            ],

            // ATS-Friendly Templates
            [
                'name' => 'متوافق مع ATS',
                'slug' => 'ats-friendly',
                'description' => 'قالب بسيط متوافق 100% مع أنظمة تتبع المتقدمين',
                'thumbnail' => 'templates/ats-friendly.jpg',
                'category' => 'ats',
                'is_premium' => false,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#374151',
                    'secondary_color' => '#6b7280',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'single-column',
                    'header_style' => 'simple',
                    'ats_optimized' => true,
                ],
                'is_active' => true,
                'sort_order' => 11,
            ],
            [
                'name' => 'ATS احترافي',
                'slug' => 'ats-professional',
                'description' => 'احترافي ومتوافق مع ATS للشركات الكبرى',
                'thumbnail' => 'templates/ats-professional.jpg',
                'category' => 'ats',
                'is_premium' => true,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#1e3a8a',
                    'secondary_color' => '#1e40af',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'single-column',
                    'header_style' => 'professional',
                    'ats_optimized' => true,
                ],
                'is_active' => true,
                'sort_order' => 12,
            ],
            [
                'name' => 'ATS مبسط',
                'slug' => 'ats-simple',
                'description' => 'تصميم مبسط يضمن قراءة صحيحة من ATS',
                'thumbnail' => 'templates/ats-simple.jpg',
                'category' => 'ats',
                'is_premium' => false,
                'blade_view' => 'templates.default',
                'styles' => [
                    'primary_color' => '#000000',
                    'secondary_color' => '#4b5563',
                    'font_family' => 'Cairo',
                ],
                'settings' => [
                    'layout' => 'single-column',
                    'header_style' => 'minimal',
                    'ats_optimized' => true,
                ],
                'is_active' => true,
                'sort_order' => 13,
            ],
        ];

        foreach ($templates as $template) {
            Template::create($template);
        }

        $this->command->info('✅ تم إنشاء ' . count($templates) . ' قالب بنجاح!');
    }
}
