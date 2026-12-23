    <header id="siteHeader"
        class="fixed top-0 left-0 w-full z-50 backdrop-blur-xl bg-slate-900/70 border-b border-slate-800 shadow-lg shadow-black/20 transition-all duration-300">


        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex justify-between items-center h-16 sm:h-20">


                <a href="{{ $base }}#home"
                    class="text-2xl sm:text-3xl font-black tracking-tight font-display focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-md">
                    M<span class="text-cyan-400">.</span>
                </a>



                <nav class="hidden lg:flex gap-7 xl:gap-9 text-sm xl:text-[15px] font-medium">

                    @foreach ($nav as $id => $label)
                        <a href="{{ $base }}#{{ $id }}" class="nav-link" data-nav>{{ $label }}</a>
                    @endforeach

                </nav>



                <div class="hidden lg:flex items-center gap-5">
                @unless ($static)
                    <a href="{{ $accountUrl }}" class="nav-link text-sm font-medium">{{ $accountLabel }}</a>
                @endunless
                <a href="{{ $base }}#contact"
                    class="inline-flex items-center gap-2 px-5 xl:px-6 py-2.5 xl:py-3 rounded-xl bg-cyan-500 hover:bg-cyan-400 text-sm xl:text-base font-semibold shadow-lg shadow-cyan-500/20 hover:shadow-cyan-500/40 hover:-translate-y-0.5 transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-900">
                    Hire Me
                </a>
                </div>



                <button id="menuBtn" aria-label="Open menu"
                    class="lg:hidden text-2xl sm:text-3xl p-2 -mr-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-lg">

                    <i class="fa-solid fa-bars"></i>

                </button>


            </div>

        </div>

    </header>

    <div id="mobileOverlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    <div id="mobileMenu"
        class="fixed top-0 right-0 h-full w-[78%] max-w-[300px] sm:w-72 bg-slate-900 border-l border-slate-800 flex flex-col z-50 transform translate-x-full transition-transform duration-300 overflow-y-auto shadow-2xl">

        <div class="flex justify-between items-center px-6 h-16 border-b border-slate-800">
            <span class="text-xl font-black font-display">M<span class="text-cyan-400">.</span></span>
            <button id="closeMenuBtn" aria-label="Close menu"
                class="text-3xl p-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <nav class="flex flex-col text-center mt-4">

            @foreach ($nav as $id => $label)
                <a href="{{ $base }}#{{ $id }}" class="py-4 text-lg hover:bg-slate-800 hover:text-cyan-400 duration-200">{{ $label }}</a>
            @endforeach
            @unless ($static)
                <a href="{{ $accountUrl }}" class="py-4 text-lg hover:bg-slate-800 hover:text-cyan-400 duration-200">{{ $accountLabel }}</a>
            @endunless

            <a href="{{ $base }}#contact"
                class="mx-6 mt-4 px-6 py-3 rounded-xl bg-cyan-500 text-slate-950 font-semibold text-center">
                Hire Me
            </a>

        </nav>


    </div>
