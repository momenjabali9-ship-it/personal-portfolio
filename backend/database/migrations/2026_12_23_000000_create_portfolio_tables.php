<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->string('role', 20)->default('student'));

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
        });

        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('window_label')->nullable();
            $t->string('category', 20);
            $t->string('summary');
            $t->text('description')->nullable();
            $t->json('technologies')->nullable();
            $t->string('role')->nullable();
            $t->string('timeline')->nullable();
            $t->string('github_url')->nullable();
            $t->string('live_url')->nullable();
            $t->string('image')->nullable();
            $this->look($t);
        });

        Schema::create('skills', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('category')->nullable();
            $t->unsignedTinyInteger('level')->nullable();
            $this->look($t);
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('description');
            $this->look($t);
        });

        Schema::create('certificates', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('issuer')->nullable();
            $t->string('url')->nullable();
            $this->look($t);
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('course')->nullable();
            $t->text('quote');
            $t->unsignedTinyInteger('rating')->default(5);
            $this->look($t);
        });

        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('tag')->nullable();
            $t->string('excerpt');
            $t->longText('body')->nullable();
            $this->look($t);
        });

        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->string('description');
            $t->decimal('price', 8, 2)->default(0);
            $this->look($t);
        });

        Schema::create('lessons', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->longText('body')->nullable();
            $t->string('video_url')->nullable();
            $t->unsignedInteger('position')->default(0);
            $t->timestamps();
        });

        Schema::create('enrollments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('course_id')->constrained()->restrictOnDelete();
            $t->string('status', 20)->default('pending');
            $t->decimal('amount', 8, 2)->nullable();
            $t->string('stripe_session_id')->nullable();
            $t->timestamp('activated_at')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'course_id']);
        });

        Schema::create('enrollment_lesson', function (Blueprint $t) {
            $t->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $t->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $t->timestamp('completed_at')->useCurrent();
            $t->primary(['enrollment_id', 'lesson_id']);
        });

        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('subject');
            $t->text('message');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    /** Columns shared by every piece of content shown on the home page. */
    private function look(Blueprint $t): void
    {
        $t->string('icon')->default('fa-solid fa-code');
        $t->string('theme', 20)->default('cyan');
        $t->unsignedInteger('position')->default(0);
        $t->boolean('is_published')->default(true);
        $t->timestamps();
    }

    public function down(): void
    {
        foreach (['messages', 'enrollment_lesson', 'enrollments', 'lessons', 'courses', 'posts', 'testimonials', 'certificates', 'services', 'skills', 'projects', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
