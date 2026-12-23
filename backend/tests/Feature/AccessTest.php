<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_registering_always_creates_a_student(): void
    {
        $this->post('/register', ['name' => 'Sara', 'email' => 'sara@example.com', 'password' => 'long-enough', 'password_confirmation' => 'long-enough', 'role' => 'admin'])->assertRedirect('/my-courses');

        $this->assertAuthenticated();
        $this->assertFalse(User::sole()->fresh()->isAdmin());
    }

    public function test_dashboard_is_for_admins_only(): void
    {
        foreach (['/admin', '/admin/settings', '/admin/messages', '/admin/enrollments', '/admin/content/projects'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }

        $this->actingAs(User::factory()->create());
        foreach (['/admin', '/admin/settings', '/admin/messages', '/admin/enrollments', '/admin/content/projects'] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->post('/admin/content/skills', ['name' => 'x'])->assertForbidden();
    }

    public function test_login_sends_each_role_home_and_blocks_guessing(): void
    {
        $admin = User::factory()->admin()->create();
        $this->post('/login', ['email' => strtoupper($admin->email), 'password' => 'password'])->assertRedirect('/admin');
        $this->post('/logout')->assertRedirect('/');

        $student = User::factory()->create();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $student->email, 'password' => 'wrong']);
        }
        $this->post('/login', ['email' => $student->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_password_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('success');
        $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class, function ($mail) use ($user) {
            $this->get("/reset-password/{$mail->token}?email={$user->email}")->assertOk();
            $this->post('/reset-password', ['token' => $mail->token, 'email' => $user->email, 'password' => 'brand-new-one', 'password_confirmation' => 'brand-new-one'])->assertRedirect('/login');

            return true;
        });
        $this->post('/login', ['email' => $user->email, 'password' => 'brand-new-one'])->assertRedirect('/my-courses');
    }
}
