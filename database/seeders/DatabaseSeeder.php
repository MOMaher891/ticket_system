<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Factories\UserFactory;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = \App\Models\User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'أحمد محمد (مدير النظام)',
                'password' => bcrypt('password'),
                'phone' => '01012345678',
                'role' => 'admin',
                'project_id' => null,
            ]
        );

        $projEcommerce = \App\Models\Project::firstOrCreate(
            ['code' => 'ECOMM'],
            ['name' => 'المتجر الإلكتروني', 'description' => 'منصة التجارة الإلكترونية ومبيعات المنتجات']
        );

        $projMobile = \App\Models\Project::firstOrCreate(
            ['code' => 'MOBAPP'],
            ['name' => 'تطبيق الجوال (iOS & Android)', 'description' => 'تطبيق الهاتف للعملاء']
        );

        $projERP = \App\Models\Project::firstOrCreate(
            ['code' => 'ERP'],
            ['name' => 'نظام إدارة الموارد (ERP)', 'description' => 'نظام إدارة المستودعات والحسابات']
        );

        $clientUser = \App\Models\User::updateOrCreate(
            ['email' => 'client@example.com'],
            [
                'name' => 'محمود علي (عميل المتجر)',
                'password' => bcrypt('password'),
                'phone' => '01198765432',
                'role' => 'client',
                'project_id' => $projEcommerce->id,
            ]
        );

        // Update any existing ticket without project_id or uuid
        \App\Models\Ticket::whereNull('project_id')->update(['project_id' => $projEcommerce->id]);
        foreach (\App\Models\Ticket::whereNull('uuid')->orWhere('uuid', '')->get() as $t) {
            $t->uuid = (string) \Illuminate\Support\Str::uuid();
            $t->save();
        }

        $techCategory = \Coderflex\LaravelTicket\Models\Category::firstOrCreate(
            ['slug' => 'technical-support'],
            ['name' => 'الدعم الفني', 'is_visible' => true]
        );

        $billingCategory = \Coderflex\LaravelTicket\Models\Category::firstOrCreate(
            ['slug' => 'billing'],
            ['name' => 'الفوترة والحسابات', 'is_visible' => true]
        );

        $urgentLabel = \Coderflex\LaravelTicket\Models\Label::firstOrCreate(
            ['slug' => 'urgent'],
            ['name' => 'عاجل جداً', 'is_visible' => true]
        );

        $bugLabel = \Coderflex\LaravelTicket\Models\Label::firstOrCreate(
            ['slug' => 'bug'],
            ['name' => 'خلل تقني', 'is_visible' => true]
        );

        if ($user->tickets()->count() === 0) {
            $ticket = $user->tickets()->create([
                'title' => 'تعذر إتمام عملية الدفع عبر البطاقة',
                'message' => 'مرحباً، أواجه مشكلة عند محاولة الدفع بالفيزا حيث تظهر رسالة خطأ رقم 402. أرجو المساعدة في أقرب وقت.',
                'priority' => 'high',
                'project_id' => $projEcommerce->id,
                'uuid' => (string) \Illuminate\Support\Str::uuid(),
                'status' => 'open',
                'is_resolved' => false,
                'is_locked' => false,
            ]);

            $ticket->attachCategories([$techCategory->id, $billingCategory->id]);
            $ticket->attachLabels([$urgentLabel->id, $bugLabel->id]);

            $ticket->messages()->create([
                'user_id' => $user->id,
                'message' => 'تم استلام استفسارك من قبل فريق الدعم الفني، ونحن الآن نفحص السجلات وسنرد عليك خلال نصف ساعة.',
            ]);
        }

        // Final check: Update any tickets missing project_id or uuid
        \App\Models\Ticket::whereNull('project_id')->update(['project_id' => $projEcommerce->id]);
        foreach (\App\Models\Ticket::whereNull('uuid')->orWhere('uuid', '')->get() as $t) {
            $t->uuid = (string) \Illuminate\Support\Str::uuid();
            $t->save();
        }
    }
}
