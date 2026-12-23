<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_account_it_makes_can_sign_in_to_the_dashboard(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Email', 'Owner@example.test')
            ->expectsQuestion('Password (8 characters or more)', 'first-pass-1')
            ->expectsQuestion('Repeat the password', 'first-pass-1')
            ->assertSuccessful();

        $this->post('/login', ['email' => 'owner@example.test', 'password' => 'first-pass-1'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get('/admin')->assertOk();
    }

    public function test_running_it_again_replaces_the_password(): void
    {
        User::factory()->admin()->create(['email' => 'owner@example.test']);

        $this->artisan('admin:create')
            ->expectsQuestion('Email', 'owner@example.test')
            ->expectsQuestion('Password (8 characters or more)', 'second-pass-2')
            ->expectsQuestion('Repeat the password', 'second-pass-2')
            ->assertSuccessful();

        $this->assertDatabaseCount('users', 1);
        $this->post('/login', ['email' => 'owner@example.test', 'password' => 'password'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'owner@example.test', 'password' => 'second-pass-2'])->assertRedirect(route('admin.dashboard'));
    }

    public function test_passwords_that_differ_change_nothing(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Email', 'owner@example.test')
            ->expectsQuestion('Password (8 characters or more)', 'first-pass-1')
            ->expectsQuestion('Repeat the password', 'first-pass-2')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }
}
