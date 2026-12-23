<?php

namespace App\Support;

use ArrayAccess;
use Illuminate\Support\Facades\DB;

/**
 * Text and links the owner edits from the dashboard: key => [label, input type, rules, default].
 *
 * @implements ArrayAccess<string, ?string>
 */
class SiteSettings implements ArrayAccess
{
    public const FIELDS = [
        'name' => ['الاسم في الواجهة', 'text', 'required|string|max:60', 'Momen'],
        'full_name' => ['الاسم الكامل', 'text', 'required|string|max:100', 'Momen Akram Al-Jabali'],
        'job_title' => ['المسمى الوظيفي', 'text', 'required|string|max:80', 'Full-Stack Web Developer'],
        'tagline' => ['الجملة التعريفية', 'textarea', 'required|string|max:300', 'I build web applications from database to interface with Laravel, Vue.js and Tailwind CSS, and I teach others how to do the same through real projects.'],
        'about_title' => ['عنوان النبذة', 'text', 'required|string|max:120', 'Full-Stack Developer & Programming Instructor'],
        'about' => ['النبذة (سطر فارغ بين الفقرات)', 'textarea', 'required|string|max:2000', "I am a fourth-year Computer Engineering student and a full-stack web developer. I work with PHP, Laravel and MySQL on the back end, and Vue.js and Tailwind CSS on the front end.\n\nI also teach programming. My mission is to help beginners become developers by building real projects and practical applications."],
        'years_teaching' => ['سنوات التدريس (فارغ = إخفاء)', 'number', 'nullable|integer|min:1|max:60', '3'],
        'students_count' => ['عدد الطلاب (فارغ = إخفاء)', 'number', 'nullable|integer|min:1|max:1000000', '250'],
        'email' => ['البريد', 'email', 'required|email|max:150', 'momenjabali9@gmail.com'],
        'phone' => ['الهاتف (فارغ = إخفاء)', 'text', 'nullable|string|max:30', '+972 59 5371792'],
        'location' => ['المكان', 'text', 'nullable|string|max:80', 'Palestine'],
        'github' => ['رابط GitHub', 'url', 'nullable|url:https|max:255', 'https://github.com/momenjabali9-ship-it'],
        'linkedin' => ['رابط LinkedIn (فارغ = إخفاء)', 'url', 'nullable|url:https|max:255', null],
        'facebook' => ['رابط Facebook (فارغ = إخفاء)', 'url', 'nullable|url:https|max:255', null],
        'instagram' => ['رابط Instagram (فارغ = إخفاء)', 'url', 'nullable|url:https|max:255', 'https://www.instagram.com/momen_jb1'],
    ];

    private ?array $values = null;

    public function all(): array
    {
        return $this->values ??= array_merge(
            array_map(fn ($field) => $field[3], self::FIELDS),
            DB::table('settings')->whereIn('key', array_keys(self::FIELDS))->pluck('value', 'key')->all(),
        );
    }

    public function save(array $values): void
    {
        $rows = collect($values)->only(array_keys(self::FIELDS))->map(fn ($value, $key) => ['key' => $key, 'value' => $value]);

        DB::table('settings')->upsert($rows->values()->all(), ['key'], ['value']);
        $this->values = null;
    }

    public function offsetExists(mixed $key): bool
    {
        return isset($this->all()[$key]);
    }

    public function offsetGet(mixed $key): ?string
    {
        return $this->all()[$key] ?? null;
    }

    public function offsetSet(mixed $key, mixed $value): void
    {
        throw new \LogicException('Use save().');
    }

    public function offsetUnset(mixed $key): void
    {
        throw new \LogicException('Use save().');
    }
}
