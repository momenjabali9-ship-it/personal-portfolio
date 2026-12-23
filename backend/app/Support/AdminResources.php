<?php

namespace App\Support;

use App\Models;

/**
 * Describes each content type once; one controller and two views handle them all.
 * Field: name => [label, input type, rules, options or hint].
 */
class AdminResources
{
    private const ICON = 'regex:/^fa-(solid|brands|regular) fa-[a-z0-9-]+$/';

    public static function find(string $key): array
    {
        return self::all()[$key] ?? abort(404);
    }

    public static function all(): array
    {
        $url = 'nullable|url:http,https|max:255';

        return [
            'projects' => ['model' => Models\Project::class, 'title' => 'المشاريع', 'single' => 'مشروع', 'name' => 'title', 'icon' => 'fa-solid fa-diagram-project', 'fields' => [
                'title' => ['العنوان', 'text', 'required|string|max:120'],
                'category' => ['التصنيف', 'select', 'required|in:'.implode(',', array_keys(Models\Project::CATEGORIES)), Models\Project::CATEGORIES],
                'summary' => ['وصف قصير للبطاقة', 'textarea', 'required|string|max:255'],
                'description' => ['الوصف الكامل', 'textarea', 'nullable|string|max:3000'],
                'technologies' => ['التقنيات (بينها فاصلة)', 'tags', 'nullable|string|max:255'],
                'role' => ['دورك', 'text', 'nullable|string|max:100'],
                'timeline' => ['المدة', 'text', 'nullable|string|max:60'],
                'github_url' => ['رابط GitHub', 'url', $url],
                'live_url' => ['رابط الموقع', 'url', $url],
                'image' => ['صورة (اختيارية، حتى 2MB)', 'image', 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'],
                'window_label' => ['النص أعلى البطاقة', 'text', 'nullable|string|max:40'],
                ...self::look(),
            ]],
            'skills' => ['model' => Models\Skill::class, 'title' => 'المهارات', 'single' => 'مهارة', 'name' => 'name', 'icon' => 'fa-solid fa-star', 'fields' => [
                'name' => ['الاسم', 'text', 'required|string|max:60'],
                'category' => ['المجال', 'text', 'nullable|string|max:40'],
                'level' => ['النسبة % (فارغ = بدون شريط)', 'number', 'nullable|integer|min:1|max:100'],
                ...self::look(),
            ]],
            'services' => ['model' => Models\Service::class, 'title' => 'ماذا أدرّس', 'single' => 'عنصر', 'name' => 'title', 'icon' => 'fa-solid fa-chalkboard-user', 'fields' => [
                'title' => ['العنوان', 'text', 'required|string|max:60'],
                'description' => ['الوصف', 'textarea', 'required|string|max:255'],
                ...self::look(),
            ]],
            'courses' => ['model' => Models\Course::class, 'title' => 'الدورات', 'single' => 'دورة', 'name' => 'title', 'icon' => 'fa-solid fa-graduation-cap', 'fields' => [
                'title' => ['العنوان', 'text', 'required|string|max:120'],
                'description' => ['الوصف', 'textarea', 'required|string|max:255'],
                'price' => ['السعر بالدولار (0 = مجانية)', 'number', 'required|numeric|min:0|max:9999'],
                ...self::look(),
            ]],
            'lessons' => ['model' => Models\Lesson::class, 'title' => 'الدروس', 'single' => 'درس', 'name' => 'title', 'icon' => 'fa-solid fa-book-open', 'fields' => [
                'course_id' => ['الدورة', 'select', 'required|exists:courses,id', fn () => Models\Course::ordered()->pluck('title', 'id')->all()],
                'title' => ['العنوان', 'text', 'required|string|max:150'],
                'body' => ['الشرح (يدعم Markdown)', 'editor', 'nullable|string|max:60000'],
                'video_url' => ['رابط الفيديو', 'url', $url],
                'position' => ['الترتيب', 'number', 'required|integer|min:0|max:9999'],
            ]],
            'posts' => ['model' => Models\Post::class, 'title' => 'المقالات', 'single' => 'مقال', 'name' => 'title', 'icon' => 'fa-solid fa-newspaper', 'fields' => [
                'title' => ['العنوان', 'text', 'required|string|max:150'],
                'tag' => ['الوسم', 'text', 'nullable|string|max:30'],
                'excerpt' => ['المقدمة', 'textarea', 'required|string|max:255'],
                'body' => ['المقال (يدعم Markdown)', 'editor', 'required|string|max:60000'],
                ...self::look(),
            ]],
            'certificates' => ['model' => Models\Certificate::class, 'title' => 'الشهادات', 'single' => 'شهادة', 'name' => 'title', 'icon' => 'fa-solid fa-award', 'fields' => [
                'title' => ['العنوان', 'text', 'required|string|max:120'],
                'issuer' => ['الجهة المانحة', 'text', 'nullable|string|max:120'],
                'url' => ['رابط الشهادة', 'url', $url],
                ...self::look(),
            ]],
            'testimonials' => ['model' => Models\Testimonial::class, 'title' => 'آراء الطلاب', 'single' => 'رأي', 'name' => 'name', 'icon' => 'fa-solid fa-comment-dots', 'fields' => [
                'name' => ['اسم الطالب', 'text', 'required|string|max:80'],
                'course' => ['الدورة', 'text', 'nullable|string|max:100'],
                'quote' => ['الرأي', 'textarea', 'required|string|max:1000'],
                'rating' => ['التقييم من 5', 'number', 'required|integer|min:1|max:5'],
                'position' => ['الترتيب', 'number', 'required|integer|min:0|max:9999'],
                'is_published' => ['ظاهر في الموقع', 'bool', 'boolean'],
            ]],
        ];
    }

    private static function look(): array
    {
        return [
            'icon' => ['الأيقونة (من Font Awesome)', 'text', ['required', 'string', 'max:60', self::ICON]],
            'theme' => ['اللون', 'select', 'required|in:'.implode(',', array_keys(Theme::ALL)), Theme::options()],
            'position' => ['الترتيب', 'number', 'required|integer|min:0|max:9999'],
            'is_published' => ['ظاهر في الموقع', 'bool', 'boolean'],
        ];
    }
}
