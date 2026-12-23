<?php

namespace Database\Seeders;

use App\Models;
use Illuminate\Database\Seeder;

/** Fills an empty site. Content that already exists is never touched. */
class DatabaseSeeder extends Seeder
{
    private const GITHUB = 'https://github.com/momenjabali9-ship-it/';

    public function run(): void
    {
        $this->fill(Models\Project::class, ['title', 'category', 'icon', 'theme', 'technologies', 'summary', 'description', 'role', 'github_url', 'live_url'], [
            ['Zero to Hero', 'app', 'fa-solid fa-graduation-cap', 'cyan', ['Laravel', 'Vue.js', 'Inertia.js', 'Tailwind CSS'], 'An Arabic website for a training company, with courses, enrollment, news and videos.', 'A full Arabic website for a training company. Students browse courses and send enrollment requests. Admins and writers manage courses, videos and news from a dashboard, and new posts wait for approval before they appear.', 'Full-stack development', self::GITHUB.'zero-to-hero', null],
            ['Online Course Platform', 'app', 'fa-solid fa-laptop-code', 'violet', ['Laravel', 'MySQL', 'Stripe', 'Alpine.js'], 'A learning platform with student and admin dashboards and progress tracking.', 'Students join courses, open lessons and follow their progress. Admins manage the courses from their own dashboard, and paid courses use Stripe Checkout.', 'Full-stack development', null, null],
            ['Edue', 'app', 'fa-solid fa-language', 'emerald', ['Laravel', 'MySQL', 'Blade'], 'A bilingual content system for posts in Arabic and English.', 'Posts are written and shown in Arabic and English, with user accounts and a dashboard for managing content.', 'Full-stack development', self::GITHUB.'edue', null],
            ['Clean Blog', 'site', 'fa-solid fa-pen-nib', 'sky', ['Laravel', 'MySQL', 'Blade'], 'A blog that reads its posts from a database, with pages and a contact form.', 'A Laravel blog with paginated posts, single post pages, and a validated contact form that sends email.', 'Back-end development', self::GITHUB.'Clean-Blog', null],
            ['Thomson', 'site', 'fa-solid fa-briefcase', 'orange', ['Laravel', 'Blade'], 'A multi-page business website built with reusable Laravel layouts.', 'Business pages, portfolio pages and a blog layout built from shared Blade layouts and components, with a validated contact form that accepts attachments.', 'Laravel development', self::GITHUB.'thomson', null],
            ['Personal Portfolio', 'site', 'fa-solid fa-code', 'blue', ['Laravel', 'Tailwind CSS', 'JavaScript'], 'This website: a responsive design with its own dashboard, courses and messages.', 'A responsive personal website. All of its content, courses and messages are managed from an Arabic dashboard.', 'Design and full-stack development', self::GITHUB.'personal-portfolio', 'https://momenjabali9-ship-it.github.io/personal-portfolio/'],
        ]);

        $this->fill(Models\Skill::class, ['name', 'category', 'level', 'icon', 'theme'], [
            ['HTML', 'Front end', 95, 'fa-brands fa-html5', 'orange'],
            ['CSS', 'Front end', 90, 'fa-brands fa-css3-alt', 'blue'],
            ['JavaScript', 'Front end', 50, 'fa-brands fa-js', 'yellow'],
            ['Tailwind CSS', 'Front end', 90, 'fa-solid fa-wind', 'sky'],
            ['Laravel', 'Back end', null, 'fa-brands fa-laravel', 'rose'],
            ['PHP', 'Back end', null, 'fa-brands fa-php', 'violet'],
            ['MySQL', 'Database', null, 'fa-solid fa-database', 'cyan'],
            ['Vue.js', 'Front end', null, 'fa-brands fa-vuejs', 'emerald'],
            ['REST APIs', 'Back end', null, 'fa-solid fa-plug', 'cyan'],
            ['Git & GitHub', 'Tools', null, 'fa-brands fa-git-alt', 'orange'],
        ]);

        $this->fill(Models\Service::class, ['title', 'description', 'icon', 'theme'], [
            ['HTML', 'Learn semantic HTML from zero to professional.', 'fa-brands fa-html5', 'orange'],
            ['CSS', 'Master layouts, Flexbox, Grid and animations.', 'fa-brands fa-css3-alt', 'blue'],
            ['JavaScript', 'Build interactive and dynamic websites.', 'fa-brands fa-js', 'yellow'],
            ['Tailwind CSS', 'Create responsive modern interfaces faster.', 'fa-solid fa-wind', 'cyan'],
        ]);

        $this->courses();
        $this->hiddenSamples();
    }

    /** The four courses and lesson titles of the first website. Lesson text is still to be written. */
    private function courses(): void
    {
        if (Models\Course::exists()) {
            return;
        }

        $courses = [
            ['HTML Master Course', 'Complete HTML course from zero.', 'fa-brands fa-html5', 'orange', ['مقدمة في HTML', 'النصوص والعناصر', 'الروابط والصور', 'النماذج', 'الجداول والعناصر الدلالية']],
            ['CSS Master Course', 'Modern CSS + Flex + Grid.', 'fa-brands fa-css3-alt', 'blue', ['أساسيات CSS', 'Box Model', 'Flexbox', 'Grid', 'Animations']],
            ['JavaScript Course', 'Learn JavaScript professionally.', 'fa-brands fa-js', 'yellow', ['المتغيرات والأنواع', 'الدوال', 'DOM', 'المصفوفات والكائنات', 'Async/Await']],
            ['Tailwind CSS', 'Create modern responsive websites.', 'fa-solid fa-wind', 'sky', ['Utility-First', 'Spacing & Sizing', 'Flex & Grid', 'Responsive Design', 'تخصيص الثيم']],
        ];

        foreach ($courses as $i => [$title, $description, $icon, $theme, $lessons]) {
            $course = Models\Course::create(compact('title', 'description', 'icon', 'theme') + ['position' => $i + 1]);

            foreach ($lessons as $n => $lesson) {
                $course->lessons()->create(['title' => $lesson, 'position' => $n + 1]);
            }
        }
    }

    /** Carried over from the first website but hidden: show an item only if it is real. */
    private function hiddenSamples(): void
    {
        $this->fill(Models\Certificate::class, ['title', 'issuer', 'icon'], [
            ['Front-End Development', 'Professional Certificate', 'fa-solid fa-medal'],
            ['JavaScript Fundamentals', 'Advanced Certificate', 'fa-solid fa-award'],
            ['Responsive Web Design', 'Completion Certificate', 'fa-solid fa-certificate'],
            ['Tailwind CSS Mastery', 'Specialist Certificate', 'fa-solid fa-trophy'],
        ], hidden: true);

        $this->fill(Models\Testimonial::class, ['name', 'course', 'quote'], [
            ['Sara A.', 'HTML & CSS Course', 'Momen explains everything step by step with real projects, not just theory. I built my first website in the CSS course and actually understood every line.'],
            ['Omar K.', 'JavaScript Course', 'The JavaScript course finally made async/await click for me. The pacing was perfect for someone coming from zero programming background.'],
            ['Lina M.', 'Tailwind CSS Course', 'I went from not knowing what a utility class was to building responsive layouts in days. Highly recommend the Tailwind course to any beginner.'],
            ['Yousef H.', 'Full Front-End Path', 'Took the full front-end path over a few months and landed my first freelance project right after. Worth every hour.'],
        ], hidden: true);

        $this->fill(Models\Post::class, ['title', 'tag', 'excerpt', 'icon', 'theme'], [
            ['5 CSS Grid Tricks Every Beginner Should Know', 'CSS', 'Practical grid patterns that solve real layout problems, explained with visuals.', 'fa-solid fa-table-cells-large', 'blue'],
            ['Why Tailwind CSS Speeds Up Your Workflow', 'Tailwind', 'A look at utility-first CSS and why it fits fast-moving front-end projects.', 'fa-solid fa-wind', 'sky'],
            ['Async/Await Explained Simply', 'JavaScript', 'A beginner-friendly breakdown of asynchronous JavaScript, without the jargon.', 'fa-brands fa-js', 'yellow'],
            ['From Zero to Front-End Developer: A Roadmap', 'Career', 'The order I recommend students actually learn HTML, CSS, JS and Tailwind in.', 'fa-solid fa-route', 'emerald'],
        ], hidden: true);

        if (Models\Project::where('slug', 'taskflow')->doesntExist()) {
            foreach ([
                ['TaskFlow', 'app', 'fa-solid fa-list-check', 'cyan', ['HTML', 'CSS', 'JavaScript'], 'A drag-and-drop kanban board for organizing daily tasks.'],
                ['Bakery Landing Page', 'site', 'fa-solid fa-cookie-bite', 'orange', ['HTML', 'Tailwind'], 'A landing page for a local bakery with menu, gallery and order sections.'],
                ['Weather Now', 'app', 'fa-solid fa-cloud-sun', 'sky', ['JavaScript', 'API'], 'A weather lookup app fetching live data from a public API.'],
                ['EduCourse Dashboard UI', 'ui', 'fa-solid fa-table-columns', 'violet', ['Tailwind', 'UI Kit'], 'A reusable dashboard component kit for online course platforms.'],
                ['Student Template Pack', 'ui', 'fa-solid fa-layer-group', 'emerald', ['HTML', 'CSS', 'Tailwind'], 'Three reusable portfolio templates for students.'],
                ['Product Page & Cart UI', 'site', 'fa-solid fa-bag-shopping', 'rose', ['JavaScript', 'Tailwind'], 'A responsive product page with an interactive cart drawer.'],
            ] as $i => [$title, $category, $icon, $theme, $technologies, $summary]) {
                Models\Project::create(compact('title', 'category', 'icon', 'theme', 'technologies', 'summary') + ['position' => 100 + $i, 'is_published' => false]);
            }
        }
    }

    private function fill(string $model, array $columns, array $rows, bool $hidden = false): void
    {
        if ($model::exists()) {
            return;
        }

        foreach ($rows as $i => $row) {
            $model::create(array_combine($columns, $row) + ['position' => $i + 1, 'is_published' => ! $hidden]);
        }
    }
}
