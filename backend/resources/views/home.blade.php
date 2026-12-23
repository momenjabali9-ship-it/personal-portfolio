@extends('layouts.site')

@section('content')
    <section id="home"
        class="scroll-mt-20 min-h-screen flex items-center relative bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 pt-24 lg:pt-20 bg-grid">

        <div
            class="absolute inset-0 bg-gradient-radial from-cyan-500/10 via-transparent to-transparent pointer-events-none">
        </div>
        <div class="blob blob-cyan"></div>
        <div class="blob blob-blue"></div>

        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-2 gap-12 lg:gap-16 xl:gap-20 items-center relative">


            <div class="text-center lg:text-left order-2 lg:order-1 reveal-up">


                <p
                    class="inline-flex items-center gap-2 text-cyan-400 uppercase tracking-[3px] sm:tracking-[5px] text-xs sm:text-sm font-semibold font-mono">
                    <span class="w-8 h-[2px] bg-cyan-400 hidden sm:inline-block"></span>
                    &lt;{{ $site['job_title'] }} /&gt;
                </p>



                <h1
                    class="text-4xl sm:text-5xl md:text-6xl xl:text-7xl font-black mt-5 leading-[1.1] text-balance font-display">
                    Hi, I'm
                    <span class="gradient-name">{{ $site['name'] }}</span>
                </h1>



                <p
                    class="mt-6 sm:mt-8 text-slate-300 text-base sm:text-lg leading-7 sm:leading-8 max-w-md mx-auto lg:mx-0">
                    {{ $site['tagline'] }}
                </p>



                <div class="flex flex-col sm:flex-row justify-center lg:justify-start gap-4 sm:gap-5 mt-8 sm:mt-10">

                    <a href="#courses"
                        class="btn-shine px-8 py-3.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-center font-semibold shadow-lg shadow-cyan-500/20 hover:shadow-cyan-500/40 hover:-translate-y-0.5 transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950">
                        My Courses
                    </a>

                    <a href="#portfolio"
                        class="px-8 py-3.5 rounded-xl border border-slate-700 hover:border-cyan-500 hover:bg-slate-900 text-center font-semibold transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950">
                        View Work
                    </a>

                </div>



                <div
                    class="flex flex-wrap justify-center lg:justify-start gap-x-8 gap-y-4 sm:gap-x-10 mt-10 sm:mt-12 border-t border-slate-800/80 pt-8">

                    @foreach (array_filter([['Students', $site['students_count'], '+'], ['Projects', $projects->count(), ''], ['Courses', $courses->count(), '']], fn ($s) => $s[1]) as [$label, $count, $suffix])
                        <div>
                            <h2 class="text-3xl sm:text-4xl text-cyan-400 font-black font-display counter" data-target="{{ $count }}" data-suffix="{{ $suffix }}">0</h2>
                            <p class="text-slate-400 text-sm sm:text-base">{{ $label }}</p>
                        </div>
                    @endforeach

                </div>


            </div>



            <div class="flex justify-center order-1 lg:order-2 reveal-up" style="--delay:120ms">

                <div class="relative w-[220px] sm:w-[300px] md:w-[360px] lg:w-[400px]">

                    <div
                        class="absolute -inset-3 rounded-full bg-gradient-to-r from-cyan-500 to-blue-600 opacity-30 blur-2xl">
                    </div>

                    <div class="relative rounded-full bg-gradient-to-r from-cyan-500 to-blue-600 p-2 float-anim">
                        <div
                            class="rounded-full overflow-hidden bg-slate-900 w-full aspect-square ring-1 ring-white/10">
                            <img src="{{ $image('momen.jpg') }}" alt="{{ $site['full_name'] }}" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <!-- Floating code-window signature -->
                    <div class="hidden sm:block absolute -left-16 -bottom-8 w-56 code-window float-anim-slow">
                        <div class="code-window-bar">
                            <span class="dot bg-red-500/80"></span>
                            <span class="dot bg-yellow-500/80"></span>
                            <span class="dot bg-green-500/80"></span>
                            <span class="ml-2 text-[10px] text-slate-400 font-mono">momen.dev</span>
                        </div>
                        <div class="p-3 font-mono text-[11px] leading-5 text-left">
                            <span class="text-purple-400">const</span> <span class="text-cyan-300">developer</span> = {<br>
                            &nbsp;&nbsp;name: <span class="text-emerald-400">'{{ $site['name'] }}'</span>,<br>
                            &nbsp;&nbsp;stack: [<span class="text-emerald-400">'Laravel'</span>, <span class="text-emerald-400">'Vue'</span>],<br>
                            &nbsp;&nbsp;teaching: <span class="text-orange-400">true</span><br>
                            };
                        </div>
                    </div>

                    @if ($site['years_teaching'])
                    <div class="hidden sm:flex absolute -right-4 top-6 items-center gap-2 bg-slate-900/90 border border-slate-700 rounded-2xl px-4 py-2.5 shadow-xl float-anim-slow"
                        style="animation-delay:0.4s">
                        <i class="fa-solid fa-code text-cyan-400"></i>
                        <span class="text-xs font-semibold font-mono">{{ $site['years_teaching'] }}+ yrs teaching</span>
                    </div>
                    @endif

                </div>


            </div>



        </div>

        <a href="#about" aria-label="Scroll down"
            class="hidden md:flex absolute bottom-8 left-1/2 -translate-x-1/2 flex-col items-center gap-2 text-slate-500 hover:text-cyan-400 transition-colors duration-300 scroll-cue">
            <span class="text-[11px] uppercase tracking-[3px] font-mono">Scroll</span>
            <i class="fa-solid fa-chevron-down text-sm"></i>
        </a>


    </section>

    <section class="bg-slate-900 border-y border-slate-800 py-6 sm:py-7 overflow-hidden">
        <div class="marquee">
            <div class="marquee-track">
                @foreach ([false, true] as $copy)
                    <div class="marquee-group" @if ($copy) aria-hidden="true" @endif>
                        @foreach ($skills as $skill)
                            <span class="tech-chip"><i class="{{ $skill->icon }} {{ $skill->look('icon') }}"></i> {{ $skill->name }}</span>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="about" class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-900">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12 sm:mb-16 lg:mb-20 reveal-up">
                <p class="eyebrow">About Me</p>
                <h2 class="section-title">Who Am I?</h2>
                <div class="title-underline"></div>
            </div>

            <div class="grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">

                <div class="flex justify-center reveal-up">
                    <div class="relative">
                        <div class="absolute -inset-4 rounded-3xl border border-cyan-500/20"></div>
                        <img src="{{ $image('momenp.png') }}" alt="{{ $site['full_name'] }}" loading="lazy"
                            class="rounded-3xl shadow-2xl shadow-black/40 ring-1 ring-white/10 w-full max-w-[320px] sm:max-w-[380px] lg:max-w-[450px] h-auto relative">
                    </div>
                </div>

                <div class="text-center lg:text-left reveal-up" style="--delay:120ms">

                    <h3 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-5 sm:mb-6 leading-tight font-display">
                        {{ $site['about_title'] }}
                    </h3>

                    @foreach (preg_split('/\R\s*\R/', trim($site['about'])) as $paragraph)
                        <p class="text-slate-300 leading-7 sm:leading-8 mb-5 sm:mb-6 text-sm sm:text-base">{{ $paragraph }}</p>
                    @endforeach

                    <div class="grid grid-cols-2 gap-3 sm:gap-6">

                        @foreach (array_filter([['Teaching', $site['years_teaching'], '+ Years'], ['Students', $site['students_count'], '+'], ['Courses', $courses->count(), ''], ['Projects', $projects->count(), '']], fn ($s) => $s[1]) as [$label, $count, $suffix])
                            <div class="stat-card">
                                <h4 class="text-cyan-400 font-bold mb-2 text-sm sm:text-base">{{ $label }}</h4>
                                <p class="text-sm sm:text-base">{{ $count.$suffix }}</p>
                            </div>
                        @endforeach

                    </div>

                    <a href="#contact"
                        class="inline-flex items-center gap-2 mt-8 sm:mt-10 text-cyan-400 font-semibold hover:gap-3 transition-all duration-300">
                        Let's work together <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>

            </div>

        </div>

    </section>

    @if ($skills->isNotEmpty())
    <section id="skills" class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-950">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12 sm:mb-16 lg:mb-20 reveal-up">
                <p class="eyebrow">Skills</p>
                <h2 class="section-title">My Programming Skills</h2>
                <div class="title-underline"></div>
            </div>

            <div class="grid sm:grid-cols-2 gap-5 sm:gap-8">

                @foreach ($skills as $skill)
                    <div class="skill-card reveal-up {{ $skill->look('hover') }}" style="--delay:{{ ($loop->index % 4) * 80 }}ms">
                        <div class="flex justify-between {{ $skill->level ? 'mb-4' : '' }}">
                            <span class="font-bold text-sm sm:text-base flex items-center gap-2">
                                <i class="{{ $skill->icon }} {{ $skill->look('icon') }}"></i> {{ $skill->name }}
                            </span>
                            <span class="text-cyan-400 text-sm sm:text-base font-semibold font-mono">{{ $skill->level ? $skill->level.'%' : $skill->category }}</span>
                        </div>
                        @if ($skill->level)
                            <div class="h-2.5 sm:h-3 bg-slate-800 rounded-full overflow-hidden" role="progressbar" aria-valuenow="{{ $skill->level }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $skill->name }}">
                                <div class="skill-bar {{ $skill->look('bar') }}" data-width="{{ $skill->level }}"></div>
                            </div>
                        @endif
                    </div>
                @endforeach

            </div>

        </div>

    </section>
    @endif

    @if ($services->isNotEmpty())
    <section id="services" class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-900">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12 sm:mb-16 lg:mb-20 reveal-up">
                <p class="eyebrow">Services</p>
                <h2 class="section-title">What I Teach</h2>
                <div class="title-underline"></div>
            </div>

            <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 sm:gap-8">

                @foreach ($services as $service)
                    <div class="service-card reveal-up {{ $service->look('hover') }}" style="--delay:{{ ($loop->index % 4) * 80 }}ms">
                        <i class="{{ $service->icon }} text-5xl sm:text-6xl {{ $service->look('icon') }} mb-5 sm:mb-6"></i>
                        <h3 class="text-xl sm:text-2xl font-bold mb-3 sm:mb-4 font-display">{{ $service->title }}</h3>
                        <p class="text-slate-400 text-sm sm:text-base leading-6">{{ $service->description }}</p>
                    </div>
                @endforeach

            </div>

        </div>

    </section>
    @endif

    @if ($projects->isNotEmpty())
    <section id="portfolio" class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-950">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12 sm:mb-16 lg:mb-20 reveal-up">
                <p class="eyebrow">Portfolio</p>
                <h2 class="section-title">Featured Projects</h2>
                <div class="title-underline"></div>
                <p class="text-slate-400 mt-5 text-sm sm:text-base max-w-lg mx-auto">
                    Applications and websites I built, with their source code where it is public.
                </p>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap justify-center gap-3 mb-10 sm:mb-14 reveal-up">
                <button class="filter-btn active" data-filter="all">All</button>
                @foreach (array_intersect_key(\App\Models\Project::CATEGORIES, $projects->groupBy('category')->all()) as $key => $label)
                    <button class="filter-btn" data-filter="{{ $key }}">{{ $label }}</button>
                @endforeach
            </div>

            <div id="projectGrid" class="grid sm:grid-cols-2 xl:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($projects as $project)
                    <article class="project-card reveal-up flex flex-col" data-category="{{ $project->category }}" style="--delay:{{ ($loop->index % 4) * 80 }}ms">
                        <div class="code-window">
                            <div class="code-window-bar">
                                <span class="dot bg-red-500/80"></span><span class="dot bg-yellow-500/80"></span><span class="dot bg-green-500/80"></span>
                                <span class="ml-2 text-[10px] text-slate-400 font-mono">{{ $project->window_label ?: $project->slug }}</span>
                            </div>
                            <div class="project-preview bg-gradient-to-br {{ $project->look('cover') }}">
                                @if ($project->image)
                                    <img src="{{ $upload($project->image) }}" alt="" loading="lazy" class="w-full h-full object-cover">
                                @else
                                    <i class="{{ $project->icon }}"></i>
                                @endif
                            </div>
                        </div>
                        <div class="p-5 sm:p-6 flex flex-col flex-1 items-start">
                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach ($project->technologies ?? [] as $tech)<span class="tag">{{ $tech }}</span>@endforeach
                            </div>
                            <h3 class="text-lg sm:text-xl font-bold mb-2 font-display">{{ $project->title }}</h3>
                            <p class="text-slate-400 text-sm leading-6 mb-4">{{ $project->summary }}</p>
                            <button class="project-view-btn mt-auto" data-project="{{ $project->slug }}">View Details <i class="fa-solid fa-arrow-right text-xs"></i></button>
                        </div>
                    </article>
                @endforeach

            </div>

        </div>

    </section>
    @endif

    <div id="projectModal"
        class="fixed inset-0 bg-black/80 backdrop-blur-sm hidden justify-center items-center z-50 p-3 sm:p-6">
        <div
            class="bg-slate-900 border border-slate-800 w-full sm:w-[90%] lg:w-[820px] max-h-[85vh] rounded-3xl relative overflow-y-auto shadow-2xl shadow-black/50">
            <button id="closeProjectModal" aria-label="Close"
                class="absolute right-4 sm:right-6 top-4 sm:top-5 z-10 text-2xl sm:text-3xl w-9 h-9 flex items-center justify-center rounded-full bg-slate-900/80 hover:bg-slate-800 transition-colors duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400">×</button>
            <div id="projectModalPreview" class="project-preview !h-56 sm:!h-64 !rounded-none"><i
                    class="fa-solid fa-code"></i></div>
            <div class="p-6 sm:p-8">
                <div id="projectModalTags" class="flex flex-wrap gap-2 mb-4"></div>
                <h3 id="projectModalTitle" class="text-2xl sm:text-3xl font-bold mb-4 font-display"></h3>
                <p id="projectModalDesc" class="text-slate-300 leading-7 mb-6 text-sm sm:text-base"></p>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="stat-card">
                        <h4 class="text-cyan-400 font-bold mb-1 text-sm">Role</h4>
                        <p id="projectModalRole" class="text-sm"></p>
                    </div>
                    <div class="stat-card">
                        <h4 class="text-cyan-400 font-bold mb-1 text-sm">Timeline</h4>
                        <p id="projectModalTime" class="text-sm"></p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3 mb-6">
                    <a id="projectModalGithub" target="_blank" rel="noopener" class="btn hidden"><i class="fa-brands fa-github"></i> Source code</a>
                    <a id="projectModalLive" target="_blank" rel="noopener" class="btn btn-ghost hidden"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open site</a>
                </div>
                <a href="#contact"
                    class="modal-close-link inline-flex items-center gap-2 text-cyan-400 font-semibold hover:gap-3 transition-all duration-300">
                    Discuss a similar project <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <script type="application/json" id="projectData">{!! json_encode($projects->mapWithKeys(fn ($p) => [$p->slug => [
        'title' => $p->title, 'tags' => $p->technologies ?? [], 'icon' => $p->icon, 'gradient' => $p->look('cover'), 'image' => $p->image ? $upload($p->image) : null,
        'desc' => $p->description ?: $p->summary, 'role' => $p->role, 'time' => $p->timeline, 'github' => $p->github_url, 'live' => $p->live_url,
    ]]), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) !!}</script>

    @if ($courses->isNotEmpty())
    <section id="courses" class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-900">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12 sm:mb-16 lg:mb-20 reveal-up">
                <p class="eyebrow">My Courses</p>
                <h2 class="section-title">Programming Courses</h2>
                <p class="text-slate-400 mt-5 text-sm sm:text-base max-w-lg mx-auto">
                    Learn programming from beginner to professional.
                </p>
            </div>

            <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 sm:gap-8">
                @foreach ($courses as $course)
                    @php($enrollment = $enrollments->get($course->id))
                    <div class="course-card reveal-up" style="--delay:{{ ($loop->index % 4) * 80 }}ms">
                        <div class="course-cover bg-gradient-to-br {{ $course->look('cover') }}"><i class="{{ $course->icon }}"></i></div>
                        <div class="p-6 sm:p-7 flex flex-col flex-1">
                            <h3 class="text-xl sm:text-2xl font-bold min-h-[56px] sm:min-h-[64px] font-display">{{ $course->title }}</h3>
                            <p class="text-slate-400 mb-5 text-sm sm:text-base">{{ $course->description }}</p>
                            <div class="flex justify-between text-xs sm:text-sm text-slate-400 mb-3">
                                <span>{{ $course->lessons_count }} {{ Str::plural('Lesson', $course->lessons_count) }}</span>
                                <span>{{ $enrollment?->isActive() ? $enrollment->progress().'%' : $course->priceLabel() }}</span>
                            </div>
                            @if ($enrollment?->isActive())
                                <div class="w-full h-2.5 bg-slate-800 rounded-full mb-6 overflow-hidden">
                                    <div class="{{ $course->look('bar') }} h-full rounded-full" style="width: {{ $enrollment->progress() }}%"></div>
                                </div>
                            @endif
                            <a href="{{ $static ? '#contact' : route('courses.show', $course) }}" class="course-btn mt-auto text-center">{{ $static ? 'Ask About It' : 'Open Course' }}</a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

    </section>
    @endif

    @if ($certificates->isNotEmpty())
    <section id="certificates" class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12 sm:mb-16 lg:mb-20 reveal-up">
                <p class="eyebrow">Achievements</p>
                <h2 class="section-title">Certificates & Badges</h2>
                <div class="title-underline"></div>
            </div>

            <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 sm:gap-6">

                @foreach ($certificates as $certificate)
                    <{{ $certificate->url ? 'a' : 'div' }} class="cert-card reveal-up block" style="--delay:{{ ($loop->index % 4) * 80 }}ms" @if ($certificate->url) href="{{ $certificate->url }}" target="_blank" rel="noopener" @endif>
                        <div class="cert-icon"><i class="{{ $certificate->icon }}"></i></div>
                        <h3 class="font-bold text-base sm:text-lg mb-1 font-display">{{ $certificate->title }}</h3>
                        <p class="text-slate-400 text-xs sm:text-sm">{{ $certificate->issuer }}</p>
                    </{{ $certificate->url ? 'a' : 'div' }}>
                @endforeach

            </div>

        </div>
    </section>
    @endif

    @if ($testimonials->isNotEmpty())
    <section id="testimonials"
        class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-900 relative overflow-hidden">
        <div class="blob blob-blue opacity-40"></div>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative">

            <div class="text-center mb-12 sm:mb-16 reveal-up">
                <p class="eyebrow">Testimonials</p>
                <h2 class="section-title">What Students Say</h2>
                <div class="title-underline"></div>
            </div>

            <div class="relative">

                <div id="testimonialTrack" class="overflow-hidden">
                    <div id="testimonialSlides" class="flex transition-transform duration-500 ease-out">

                        @foreach ($testimonials as $testimonial)
                            <div class="w-full shrink-0 px-2">
                                <div class="testimonial-card">
                                    <div class="code-window-bar mb-5">
                                        <span class="dot bg-red-500/80"></span><span class="dot bg-yellow-500/80"></span><span class="dot bg-green-500/80"></span>
                                    </div>
                                    <div class="flex gap-1 text-yellow-400 mb-4" role="img" aria-label="{{ $testimonial->rating }} out of 5">
                                        @for ($i = 0; $i < $testimonial->rating; $i++)<i class="fa-solid fa-star"></i>@endfor
                                    </div>
                                    <p class="text-slate-200 text-base sm:text-lg leading-8 mb-6" dir="auto">"{{ $testimonial->quote }}"</p>
                                    <div class="flex items-center gap-3">
                                        <div class="avatar">{{ Str::upper(collect(preg_split('/\s+/u', $testimonial->name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')) }}</div>
                                        <div>
                                            <h4 class="font-semibold">{{ $testimonial->name }}</h4>
                                            <p class="text-slate-400 text-sm">{{ $testimonial->course }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <button id="testimonialPrev" aria-label="Previous testimonial"
                    class="testi-nav-btn left-0 sm:-left-5"><i class="fa-solid fa-chevron-left"></i></button>
                <button id="testimonialNext" aria-label="Next testimonial" class="testi-nav-btn right-0 sm:-right-5"><i
                        class="fa-solid fa-chevron-right"></i></button>

                <div id="testimonialDots" class="flex justify-center gap-2 mt-8"></div>

            </div>

        </div>
    </section>
    @endif

    @if ($posts->isNotEmpty())
    <section id="blog" class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12 sm:mb-16 lg:mb-20 reveal-up">
                <p class="eyebrow">Blog</p>
                <h2 class="section-title">Latest Articles</h2>
                <div class="title-underline"></div>
                <p class="text-slate-400 mt-5 text-sm sm:text-base max-w-lg mx-auto">Short, practical write-ups on
                    front-end development and learning to code.</p>
            </div>

            <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5 sm:gap-8">

                @foreach ($posts as $post)
                    <article class="blog-card reveal-up" style="--delay:{{ ($loop->index % 4) * 80 }}ms">
                        <a href="{{ $static ? '#blog' : route('posts.show', $post) }}" class="block">
                            <div class="blog-cover bg-gradient-to-br {{ $post->look('cover') }}"><i class="{{ $post->icon }}"></i></div>
                            <div class="p-5 sm:p-6">
                                @if ($post->tag)<span class="tag mb-3 inline-block">{{ $post->tag }}</span>@endif
                                <h3 class="font-bold text-base sm:text-lg mb-2 font-display leading-snug">{{ $post->title }}</h3>
                                <p class="text-slate-400 text-sm leading-6 mb-4">{{ $post->excerpt }}</p>
                                <span class="text-xs text-slate-500 font-mono"><i class="fa-regular fa-clock mr-1"></i>{{ $post->minutes() }} min read</span>
                            </div>
                        </a>
                    </article>
                @endforeach

            </div>

        </div>
    </section>
    @endif

    <section id="contact"
        class="scroll-mt-20 py-16 sm:py-20 md:py-24 lg:py-28 xl:py-32 bg-slate-900 relative overflow-hidden">
        <div class="blob blob-cyan opacity-30"></div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">

            <div class="text-center mb-12 sm:mb-16 reveal-up">
                <p class="eyebrow">Contact</p>
                <h2 class="section-title">Let's Work Together</h2>
                <div class="title-underline"></div>
                <p class="text-slate-400 mt-5 text-sm sm:text-base max-w-lg mx-auto">Have a project in mind or want to
                    join a course? Send a message.</p>
            </div>

            <div class="grid lg:grid-cols-5 gap-8 lg:gap-12">

                <div class="lg:col-span-2 flex flex-col gap-4 sm:gap-5 reveal-up">
                    @foreach (array_filter([['Email', $site['email'], 'fa-envelope', 'mailto:'.$site['email']], ['Phone', $site['phone'], 'fa-phone', 'tel:'.preg_replace('/[^+\d]/', '', (string) $site['phone'])], ['Location', $site['location'], 'fa-location-dot', null]], fn ($c) => $c[1]) as [$label, $value, $icon, $link])
                        <div class="contact-info-card">
                            <i class="fa-solid {{ $icon }}"></i>
                            <div>
                                <h4 class="font-semibold text-sm sm:text-base">{{ $label }}</h4>
                                <p class="text-slate-400 text-xs sm:text-sm break-all">@if ($link)<a href="{{ $link }}" class="hover:text-cyan-400">{{ $value }}</a>@else{{ $value }}@endif</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <form id="contactForm" class="lg:col-span-3 reveal-up" style="--delay:120ms" novalidate method="post"
                    @if ($static) data-mailto="{{ $site['email'] }}" @else action="{{ route('contact') }}" @endif>
                    @unless ($static)
                        @csrf
                        <div class="hidden" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
                    @endunless
                    <div class="grid sm:grid-cols-2 gap-4 sm:gap-5 mb-4 sm:mb-5">
                        <div>
                            <label for="cName" class="form-label">Name</label>
                            <input id="cName" name="name" type="text" required class="form-input"
                                placeholder="Your name">
                            <p class="form-error" data-error-for="cName"></p>
                        </div>
                        <div>
                            <label for="cEmail" class="form-label">Email</label>
                            <input id="cEmail" name="email" type="email" required class="form-input"
                                placeholder="you@example.com">
                            <p class="form-error" data-error-for="cEmail"></p>
                        </div>
                    </div>
                    <div class="mb-4 sm:mb-5">
                        <label for="cSubject" class="form-label">Subject</label>
                        <input id="cSubject" name="subject" type="text" required class="form-input"
                            placeholder="What's this about?">
                        <p class="form-error" data-error-for="cSubject"></p>
                    </div>
                    <div class="mb-5 sm:mb-6">
                        <label for="cMessage" class="form-label">Message</label>
                        <textarea id="cMessage" name="message" rows="5" required class="form-input resize-none"
                            placeholder="Tell me about your project or question..."></textarea>
                        <p class="form-error" data-error-for="cMessage"></p>
                    </div>
                    <button type="submit"
                        class="btn-shine w-full sm:w-auto px-8 py-3.5 rounded-xl bg-cyan-500 hover:bg-cyan-400 font-semibold shadow-lg shadow-cyan-500/20 hover:shadow-cyan-500/40 hover:-translate-y-0.5 transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900">
                        Send Message
                    </button>
                    <p id="formSuccess" role="status" class="{{ session('success') ? '' : 'hidden' }} mt-4 text-emerald-400 text-sm font-medium">
                        <i class="fa-solid fa-circle-check mr-1"></i> <span>{{ session('success') }}</span>
                    </p>
                    <p id="formFailure" role="alert" class="hidden mt-4 text-red-400 text-sm font-medium">
                        The message was not sent. Please try again, or write to {{ $site['email'] }}.
                    </p>
                </form>

            </div>

        </div>
    </section>
@endsection
