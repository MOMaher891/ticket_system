<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Project;

class UserSwitchTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $client;

    protected function setUp(): void
    {
        parent::setUp();

        $project = Project::create(['name' => 'مشروع متجر تجريبي', 'code' => 'SHOP', 'description' => 'وصف']);

        $this->admin = User::create([
            'name' => 'أحمد محمد (مدير النظام)',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->client = User::create([
            'name' => 'محمود علي (عميل المتجر)',
            'email' => 'client@test.com',
            'password' => bcrypt('password'),
            'role' => 'client',
            'project_id' => $project->id,
        ]);
    }

    public function test_admin_sees_switch_dropdown_with_real_users(): void
    {
        $response = $this->actingAs($this->admin)->get('/tickets');

        $response->assertStatus(200);
        $response->assertSee('account-dropdown-menu');
        $response->assertSee($this->admin->name);
        $response->assertSee($this->client->name);
    }

    public function test_client_cannot_see_switch_dropdown(): void
    {
        $response = $this->actingAs($this->client)->get('/tickets');

        $response->assertStatus(200);
        $response->assertDontSee('id="account-dropdown-wrap"', false);
        $response->assertDontSee('id="account-dropdown-menu"', false);
        $response->assertSee('عميل: ' . $this->client->name);
    }

    public function test_client_cannot_call_switch_user_route(): void
    {
        $response = $this->actingAs($this->client)->get('/switch-user/' . $this->admin->id);

        $response->assertStatus(403);
    }

    public function test_admin_can_impersonate_and_switch_back(): void
    {
        // 1. Admin switches to Client
        $response = $this->actingAs($this->admin)->get('/switch-user/' . $this->client->id);
        $response->assertRedirect('/tickets');
        $response->assertSessionHas('impersonated_by', $this->admin->id);

        // 2. Following redirect as impersonated client
        $responseFollow = $this->actingAs($this->client)->withSession(['impersonated_by' => $this->admin->id])->get('/tickets');
        $responseFollow->assertStatus(200);
        $responseFollow->assertSee('وضع المعاينة');
        $responseFollow->assertSee('العودة لحساب الإدارة');
        $responseFollow->assertSee('account-dropdown-menu');

        // 3. Switch back to admin
        $responseBack = $this->actingAs($this->client)->withSession(['impersonated_by' => $this->admin->id])->get('/switch-user-back');
        $responseBack->assertRedirect('/tickets');
        $responseBack->assertSessionMissing('impersonated_by');
    }

    public function test_can_search_tickets_by_title_and_uuid(): void
    {
        $ticket1 = \App\Models\Ticket::create([
            'title' => 'مشكلة في تسجيل الدخول login',
            'message' => 'تفاصيل المشكلة الأولى',
            'priority' => 'high',
            'user_id' => $this->admin->id,
            'status' => 'open',
            'is_resolved' => false,
            'is_locked' => false,
        ]);

        $ticket2 = \App\Models\Ticket::create([
            'title' => 'تعذر إتمام عملية الدفع عبر البطاقة',
            'message' => 'تفاصيل المشكلة الثانية',
            'priority' => 'normal',
            'user_id' => $this->admin->id,
            'status' => 'open',
            'is_resolved' => false,
            'is_locked' => false,
        ]);

        // 1. Search by problem title "login"
        $response = $this->actingAs($this->admin)->get('/tickets?search=login');
        $response->assertStatus(200);
        $response->assertSee('مشكلة في تسجيل الدخول login');
        $response->assertDontSee('تعذر إتمام عملية الدفع عبر البطاقة');

        // 2. Search by reference code (first 8 chars of UUID)
        $shortCode = substr($ticket2->uuid, 0, 8);
        $responseByUuid = $this->actingAs($this->admin)->get('/tickets?search=' . $shortCode);
        $responseByUuid->assertStatus(200);
        $responseByUuid->assertSee('تعذر إتمام عملية الدفع عبر البطاقة');
        $responseByUuid->assertDontSee('مشكلة في تسجيل الدخول login');

        // 3. Search with non-existent term
        $responseEmpty = $this->actingAs($this->admin)->get('/tickets?search=nonexistentcode123');
        $responseEmpty->assertStatus(200);
        $responseEmpty->assertSee('لا توجد نتائج بحث مطابقة');
    }
}
