<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use App\Support\AdminResources;
use App\Support\SiteSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private const LOOK = ['icon' => 'fa-solid fa-code', 'theme' => 'cyan', 'position' => 1, 'is_published' => 1];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public static function types(): array
    {
        return [
            'projects' => ['projects', ['title' => 'New', 'category' => 'app', 'summary' => 's', 'technologies' => 'PHP، Laravel, '] + self::LOOK],
            'skills' => ['skills', ['name' => 'New', 'level' => ''] + self::LOOK],
            'services' => ['services', ['title' => 'New', 'description' => 'd'] + self::LOOK],
            'courses' => ['courses', ['title' => 'New', 'description' => 'd', 'price' => '19.99'] + self::LOOK],
            'lessons' => ['lessons', ['title' => 'New', 'course_id' => 1, 'position' => 1]],
            'posts' => ['posts', ['title' => 'New', 'excerpt' => 'e', 'body' => 'b'] + self::LOOK],
            'certificates' => ['certificates', ['title' => 'New'] + self::LOOK],
            'testimonials' => ['testimonials', ['name' => 'New', 'quote' => 'q', 'rating' => 5, 'position' => 1, 'is_published' => 1]],
        ];
    }

    #[DataProvider('types')]
    public function test_each_content_type_can_be_added_edited_and_deleted(string $type, array $data): void
    {
        Course::create(['title' => 'Base', 'description' => 'x']);
        $resource = AdminResources::find($type);
        $url = "/admin/content/{$type}";

        $this->get($url)->assertOk();
        $this->get("{$url}/create")->assertOk();
        $this->post($url, [])->assertSessionHasErrors($resource['name']);
        $this->post($url, $data)->assertRedirect($url)->assertSessionHasNoErrors();

        $item = $resource['model']::latest('id')->first();
        $this->get($url)->assertSee('New');
        $this->get("{$url}/{$item->id}/edit")->assertOk()->assertSee('New');
        $this->put("{$url}/{$item->id}", [$resource['name'] => 'Changed'] + $data)->assertRedirect($url)->assertSessionHasNoErrors();
        $this->assertSame('Changed', $item->fresh()->{$resource['name']});
        $this->get('/')->assertOk();

        $this->delete("{$url}/{$item->id}");
        $this->assertNull($item->fresh());
    }

    public function test_every_type_is_covered_above(): void
    {
        $this->assertSame(array_keys(AdminResources::all()), array_intersect(array_keys(AdminResources::all()), array_keys(self::types())));
        $this->get('/admin/content/users')->assertNotFound();
    }

    public function test_unchecking_visible_hides_the_item_and_images_are_replaced(): void
    {
        Storage::fake('uploads');
        $data = self::types()['projects'][1];
        $this->post('/admin/content/projects', $data + ['image' => UploadedFile::fake()->image('a.png')]);
        $project = Project::sole();
        $this->assertSame(['PHP', 'Laravel'], $project->technologies);
        Storage::disk('uploads')->assertExists($old = $project->image);

        unset($data['is_published']);
        $this->put("/admin/content/projects/{$project->id}", $data + ['image' => UploadedFile::fake()->image('b.png')]);
        $this->assertFalse($project->fresh()->is_published);
        Storage::disk('uploads')->assertMissing($old)->assertExists($project->fresh()->image);

        $this->put("/admin/content/projects/{$project->id}", $data);
        $this->assertNotNull($project->fresh()->image);
        $this->put("/admin/content/projects/{$project->id}", $data + ['image' => UploadedFile::fake()->create('x.php', 5)])->assertSessionHasErrors('image');
    }

    public function test_settings_change_the_site_and_empty_links_disappear(): void
    {
        $values = app(SiteSettings::class)->all();
        $this->put('/admin/settings', ['linkedin' => 'https://www.linkedin.com/in/momen', 'students_count' => '', 'job_title' => 'Laravel Developer'] + $values)->assertSessionHasNoErrors();
        $this->get('/')->assertSee('linkedin.com/in/momen')->assertSee('Laravel Developer')->assertDontSee('Students</p>', false);

        $this->put('/admin/settings', ['linkedin' => 'javascript:alert(1)'] + $values)->assertSessionHasErrors('linkedin');
    }

    public function test_messages_are_marked_read_and_deleted(): void
    {
        $message = Message::create(['name' => 'Sara', 'email' => 's@example.com', 'subject' => 'Hi', 'message' => '<b>x</b>']);
        $this->get('/admin')->assertOk()->assertSee('Hi');
        $this->get("/admin/messages/{$message->id}")->assertOk()->assertDontSee('<b>x</b>', false);
        $this->assertNotNull($message->fresh()->read_at);
        $this->delete("/admin/messages/{$message->id}")->assertRedirect('/admin/messages');
        $this->assertNull($message->fresh());
    }

    public function test_a_course_with_students_cannot_be_deleted(): void
    {
        $course = Course::create(['title' => 'Busy', 'description' => 'x']);
        User::factory()->create()->enrollments()->create(['course_id' => $course->id, 'status' => 'active']);

        $this->delete("/admin/content/courses/{$course->id}")->assertSessionHas('error');
        $this->assertNotNull($course->fresh());
        $this->get('/admin/enrollments')->assertOk()->assertSee('Busy');
    }
}
