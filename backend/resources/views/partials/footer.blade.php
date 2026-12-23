    <footer class="bg-slate-950 border-t border-slate-800">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 sm:gap-12">

                <div>
                    <h2 class="text-3xl sm:text-4xl font-black mb-4 sm:mb-5 font-display">M<span
                            class="text-cyan-400">.</span></h2>
                    <p class="text-slate-400 leading-7 sm:leading-8 text-sm sm:text-base">
                        {{ $site['job_title'] }}. {{ $site['tagline'] }}
                    </p>
                </div>

                <div>
                    <h3 class="text-lg sm:text-xl font-bold mb-5 sm:mb-6 font-display">Quick Links</h3>
                    <ul class="space-y-3 sm:space-y-4">
                        @foreach ($nav->take(5) as $id => $label)
                            <li><a href="{{ $base }}#{{ $id }}" class="footer-link">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg sm:text-xl font-bold mb-5 sm:mb-6 font-display">More</h3>
                    <ul class="space-y-3 sm:space-y-4">
                        @foreach ($nav->skip(5) as $id => $label)
                            <li><a href="{{ $base }}#{{ $id }}" class="footer-link">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg sm:text-xl font-bold mb-5 sm:mb-6 font-display">Follow Me</h3>
                    <div class="flex gap-3 sm:gap-4">
                        @foreach (['github' => ['GitHub', 'fa-github', 'hover:bg-gray-700'], 'linkedin' => ['LinkedIn', 'fa-linkedin-in', 'hover:bg-sky-500'], 'facebook' => ['Facebook', 'fa-facebook-f', 'hover:bg-cyan-500'], 'instagram' => ['Instagram', 'fa-instagram', 'hover:bg-pink-500']] as $key => [$label, $icon, $hover])
                            @if ($site[$key])
                                <a href="{{ $site[$key] }}" target="_blank" rel="noopener" aria-label="{{ $label }}" class="social-btn {{ $hover }}"><i class="fa-brands {{ $icon }}"></i></a>
                            @endif
                        @endforeach
                    </div>
                </div>

            </div>

            <div class="border-t border-slate-800 my-8 sm:my-10"></div>

            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-center">
                <p class="text-slate-500 text-sm sm:text-base">© {{ date('Y') }} {{ $site['full_name'] }}. All Rights Reserved.</p>
                <p class="text-slate-500 text-sm sm:text-base">Made with <span class="text-red-500">♥</span> using
                    Laravel & Tailwind CSS</p>
            </div>

        </div>

    </footer>
