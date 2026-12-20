<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAndLandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_landing_page_loads_with_seeded_data(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Exam Pad');
        $response->assertSee('বিসিএস');
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertStatus(403);
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $this->post('/admin/login', [
            'email' => 'admin@educare.com',
            'password' => 'Admin@12345',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('ড্যাশবোর্ড');
    }

    public function test_admin_can_create_question_and_validation_works(): void
    {
        $admin = User::where('email', 'admin@educare.com')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/questions', [])
            ->assertSessionHasErrors(['question_text', 'options', 'correct_answer', 'difficulty']);

        $this->actingAs($admin)
            ->post('/admin/questions', [
                'question_text' => 'বাংলাদেশের রাজধানীর নাম কী?',
                'options' => ['ঢাকা', 'চট্টগ্রাম', 'খুলনা', 'রাজশাহী'],
                'correct_answer' => 0,
                'difficulty' => 'easy',
                'is_active' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('questions', [
            'question_text' => 'বাংলাদেশের রাজধানীর নাম কী?',
        ]);
    }

    public function test_admin_can_create_module_item(): void
    {
        $admin = User::where('email', 'admin@educare.com')->firstOrFail();

        $this->actingAs($admin)
            ->post('/admin/m/books', [
                'title' => 'নতুন বিসিএস গাইড',
                'author' => 'এক্সাম প্যাড',
                'price' => 500,
                'stock' => 25,
                'is_active' => true,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('books', ['title' => 'নতুন বিসিএস গাইড']);
    }
}
