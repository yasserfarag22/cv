<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 بدء عملية الـ Seeding...');
        $this->command->newLine();

        // Seed Subscription Plans First
        $this->command->info('📊 إنشاء خطط الاشتراك...');
        $this->call(SubscriptionPlanSeeder::class);
        $this->command->newLine();

        // Seed Templates
        $this->command->info('🎨 إنشاء قوالب السير الذاتية...');
        $this->call(TemplateSeeder::class);
        $this->command->newLine();

        // Optional: Create Demo User
        if ($this->command->confirm('هل تريد إنشاء مستخدم تجريبي؟', true)) {
            $this->command->info('👤 إنشاء مستخدم تجريبي...');
            $this->call(DemoUserSeeder::class);
            $this->command->newLine();
        }

        $this->command->info('✅ تمت عملية الـ Seeding بنجاح!');
        $this->command->newLine();

        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('📝 ملخص البيانات المُنشأة:');
        $this->command->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->table(
            ['النوع', 'العدد'],
            [
                ['خطط الاشتراك', \App\Models\SubscriptionPlan::count()],
                ['القوالب', \App\Models\Template::count()],
                ['المستخدمين', \App\Models\User::count()],
            ]
        );
        $this->command->newLine();
    }
}
