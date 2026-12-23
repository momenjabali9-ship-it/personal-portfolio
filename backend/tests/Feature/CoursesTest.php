<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use App\Support\StripeGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoursesTest extends TestCase
{
    use RefreshDatabase;

    private function course(float $price = 0): Course
    {
        $course = Course::create(['title' => 'Laravel', 'description' => 'Build things', 'price' => $price]);
        $course->lessons()->createMany([['title' => 'One', 'body' => 'First lesson', 'position' => 1], ['title' => 'Two', 'position' => 2]]);

        return $course;
    }

    private function stripe(): void
    {
        config(['services.stripe.secret' => 'sk_test_x', 'services.stripe.webhook_secret' => 'whsec_test']);
        $this->partialMock(StripeGateway::class)->shouldReceive('checkout')->andReturn(['id' => 'cs_1', 'url' => 'https://checkout.stripe.com/c/cs_1']);
    }

    private function webhook(int $enrollmentId, string $paymentStatus = 'paid', string $secret = 'whsec_test')
    {
        $payload = json_encode(['id' => 'evt_1', 'object' => 'event', 'type' => 'checkout.session.completed', 'data' => ['object' => [
            'id' => 'cs_1', 'object' => 'checkout.session', 'payment_status' => $paymentStatus, 'amount_total' => 2500, 'metadata' => ['enrollment_id' => (string) $enrollmentId],
        ]]]);
        $time = time();

        return $this->call('POST', '/stripe/webhook', server: [
            'HTTP_STRIPE_SIGNATURE' => "t={$time},v1=".hash_hmac('sha256', "{$time}.{$payload}", $secret), 'CONTENT_TYPE' => 'application/json',
        ], content: $payload);
    }

    public function test_free_course_from_joining_to_completion(): void
    {
        $course = $this->course();
        [$one, $two] = $course->lessons;
        $this->actingAs($user = User::factory()->create());

        $this->get("/courses/laravel/lessons/{$one->id}")->assertRedirect('/courses/laravel');
        $this->post('/courses/laravel/enroll');
        $this->get("/courses/laravel/lessons/{$one->id}")->assertOk()->assertSee('First lesson');

        $this->post("/courses/laravel/lessons/{$one->id}/complete")->assertRedirect("/courses/laravel/lessons/{$two->id}");
        $this->post("/courses/laravel/lessons/{$one->id}/complete");
        $this->get('/my-courses')->assertSee('50%');
        $this->post("/courses/laravel/lessons/{$two->id}/complete")->assertRedirect('/courses/laravel');
        $this->get('/courses/laravel')->assertSee('100%');
        $this->get('/')->assertSee('100%');
        $this->assertSame(1, $user->enrollments()->count());
    }

    public function test_guests_and_strangers_cannot_open_lessons(): void
    {
        $lesson = $this->course()->lessons->first();
        $other = Course::create(['title' => 'Other', 'description' => 'x']);

        $this->get("/courses/laravel/lessons/{$lesson->id}")->assertRedirect('/login');
        $this->actingAs(User::factory()->create());
        $this->post("/courses/laravel/lessons/{$lesson->id}/complete")->assertForbidden();
        $this->get("/courses/{$other->slug}/lessons/{$lesson->id}")->assertNotFound();
    }

    public function test_paid_course_without_stripe_waits_for_the_owner(): void
    {
        $course = $this->course(25);
        $this->actingAs($user = User::factory()->create());
        $this->post('/courses/laravel/enroll')->assertSessionHas('success');
        $this->post('/courses/laravel/enroll');

        $enrollment = $user->enrollments()->sole();
        $this->assertFalse($enrollment->isActive());
        $this->get('/courses/laravel/lessons/'.$course->lessons->first()->id)->assertRedirect('/courses/laravel');

        $this->actingAs(User::factory()->admin()->create())->put("/admin/enrollments/{$enrollment->id}");
        $this->assertTrue($enrollment->fresh()->isActive());
    }

    public function test_stripe_opens_the_course_only_after_a_signed_paid_event(): void
    {
        $this->stripe();
        $this->course(25);
        $this->actingAs($user = User::factory()->create());
        $this->post('/courses/laravel/enroll')->assertRedirect('https://checkout.stripe.com/c/cs_1');
        $enrollment = $user->enrollments()->sole();

        $this->get('/courses/laravel?payment=done')->assertSee('being confirmed');
        $this->assertFalse($enrollment->fresh()->isActive());

        $this->webhook($enrollment->id, secret: 'wrong')->assertStatus(400);
        $this->webhook($enrollment->id, 'unpaid')->assertOk();
        $this->assertFalse($enrollment->fresh()->isActive());

        $this->webhook($enrollment->id)->assertOk();
        $this->webhook($enrollment->id)->assertOk();
        $this->assertTrue($enrollment->fresh()->isActive());
        $this->assertSame('25.00', $enrollment->fresh()->amount);
    }

    public function test_hidden_course_is_closed_to_new_students_only(): void
    {
        $course = $this->course();
        $student = User::factory()->create();
        $this->actingAs($student)->post('/courses/laravel/enroll');
        $course->update(['is_published' => false]);

        $this->get('/courses/laravel')->assertOk();
        $this->actingAs(User::factory()->create())->get('/courses/laravel')->assertNotFound();
        $this->post('/courses/laravel/enroll')->assertNotFound();
    }
}
