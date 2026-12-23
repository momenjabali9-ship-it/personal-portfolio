<?php

namespace Tests\Feature;

use App\Mail\ContactReceived;
use App\Models\Message;
use App\Models\Post;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    private const CONTACT = ['name' => 'Sara', 'email' => 'sara@example.com', 'subject' => 'Hello', 'message' => 'I need a website.'];

    public function test_home_opens_with_and_without_content(): void
    {
        $this->get('/')->assertOk()->assertDontSee('id="testimonials"', false)->assertDontSee('id="projectGrid"', false);

        $this->seed();
        $this->get('/')->assertOk()->assertSee('Zero to Hero')->assertSee('HTML Master Course');
    }

    public function test_sample_content_from_the_old_site_stays_hidden(): void
    {
        $this->seed();

        $this->get('/')->assertDontSee('Sara A.')->assertDontSee('TaskFlow')->assertDontSee('Tailwind CSS Mastery')->assertDontSee('id="blog"', false);
        $this->get('/blog/'.Post::first()->slug)->assertNotFound();

        Testimonial::first()->update(['is_published' => true]);
        $this->get('/')->assertSee('Sara A.');
    }

    public function test_seeding_twice_changes_nothing(): void
    {
        $this->seed();
        $count = Project::count();
        $this->seed();

        $this->assertSame($count, Project::count());
    }

    public function test_contact_message_is_saved_and_emailed(): void
    {
        Mail::fake();

        $this->postJson('/contact', self::CONTACT)->assertOk()->assertJsonStructure(['message']);

        $this->assertDatabaseHas('messages', self::CONTACT);
        Mail::assertSent(ContactReceived::class, fn ($mail) => $mail->hasTo('momenjabali9@gmail.com') && $mail->hasReplyTo('sara@example.com'));
    }

    public function test_contact_rejects_bad_input_and_ignores_bots(): void
    {
        Mail::fake();

        $this->postJson('/contact', ['email' => 'nope'] + self::CONTACT)->assertJsonValidationErrors('email');
        $this->postJson('/contact', ['website' => 'spam.test'] + self::CONTACT)->assertOk();

        $this->assertSame(0, Message::count());
        Mail::assertNothingSent();
    }

    public function test_contact_still_works_when_email_is_down(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('smtp down'));

        $this->postJson('/contact', self::CONTACT)->assertOk();
        $this->assertSame(1, Message::count());
    }

    public function test_article_text_cannot_inject_html(): void
    {
        $post = Post::create(['title' => 'Safe', 'excerpt' => 'x', 'body' => '**bold** <script>alert(1)</script> [x](javascript:alert(1))']);

        $this->get('/blog/'.$post->slug)->assertOk()->assertSee('<strong>bold</strong>', false)
            ->assertDontSee('<script>alert(1)', false)->assertDontSee('javascript:alert', false);
    }

    public function test_project_data_cannot_close_the_script_tag(): void
    {
        Project::create(['title' => '</script><b>x', 'category' => 'app', 'summary' => 's']);

        $this->get('/')->assertOk()->assertDontSee('</script><b>x', false);
    }
}
