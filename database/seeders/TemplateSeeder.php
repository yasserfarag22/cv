<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'ATS Friendly',
                'slug' => 'ats-friendly',
                'description' => 'قالب بسيط وواضح، مصمم خصيصاً ليكون متوافق مع أنظمة تتبع المتقدمين (ATS). الخيار الأمثل للتقديم في الشركات الكبرى.',
                'is_ats_friendly' => true,
                'is_premium' => false,
                'category' => 'simple',
                'is_active' => true,
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'description' => 'تصميم احترافي كلاسيكي يناسب جميع المجالات والمستويات الوظيفية.',
                'is_ats_friendly' => false,
                'is_premium' => false,
                'category' => 'professional',
                'is_active' => true,
            ],
            [
                'name' => 'Modern',
                'slug' => 'modern',
                'description' => 'تصميم عصري وملون يناسب المجالات الإبداعية والتقنية.',
                'is_ats_friendly' => false,
                'is_premium' => true,
                'category' => 'creative',
                'is_active' => true,
            ],
            [
                'name' => 'Creative',
                'slug' => 'creative',
                'description' => 'تصميم إبداعي مميز للمصممين والفنانين.',
                'is_ats_friendly' => false,
                'is_premium' => true,
                'category' => 'creative',
                'is_active' => true,
            ],
            [
                'name' => 'Technical',
                'slug' => 'technical',
                'description' => 'تصميم مخصص للمبرمجين والتقنيين مع تركيز على المهارات والمشاريع.',
                'is_ats_friendly' => false,
                'is_premium' => true,
                'category' => 'technical',
                'is_active' => true,
            ],
        ];

        foreach ($templates as $template) {
            Template::create($template);
        }
    }
}
