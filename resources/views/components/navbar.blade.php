@php
    $navItems = [
        ['label' => 'Home', 'href' => route('home'), 'active' => Request::is('/')],
        ['label' => 'About', 'href' => route('about'), 'active' => Request::is('about')],
        ['label' => 'Services', 'href' => route('services'), 'active' => Request::is('services')],
        ['label' => 'Projects', 'href' => route('projects.index'), 'active' => Request::is('projects*')],
        ['label' => 'Blog', 'href' => route('blog'), 'active' => Request::is('blog*')],
        ['label' => 'Our Members', 'href' => route('our-members'), 'active' => Request::is('our-members')],
    ];
    $ctaClass = 'inline-block whitespace-nowrap rounded-full bg-[#2D3748] px-5 py-1.5 font-poppins font-semibold text-[13px] text-white shadow-sm transition-all duration-200 hover:bg-[#1A202C] hover:shadow-md lg:px-6 lg:py-2';
    $mobileCtaClass = 'block w-full text-center rounded-full bg-[#2D3748] font-poppins font-semibold text-white shadow-sm transition active:scale-[0.98] hover:bg-[#1A202C] text-[clamp(0.875rem,3.4vw,1.05rem)] py-[clamp(0.65rem,2.4vw,0.9rem)] px-5';
@endphp

<!-- NAVBAR FIXED -->
<nav id="main-navbar" class="fixed top-0 left-0 right-0 z-50 w-full border-b border-gray-100 bg-white/90 backdrop-blur-md">
    <div class="flex h-14 w-full max-w-full items-center justify-between px-4 sm:h-16 sm:px-8 lg:px-12">

        <!-- KIRI: LOGO + MENU DESKTOP (> 700px) -->
        <div class="flex items-center gap-5 lg:gap-10">
            <a href="{{ route('home') }}" class="flex flex-shrink-0 items-center">
                <img src="{{ asset('asset/images/509d17f950.png') }}" alt="Logo MREC" class="h-[34px] w-[76px] object-contain">
            </a>

            <div class="hidden min-[701px]:flex items-center space-x-4 lg:space-x-7 font-poppins font-semibold text-[13px] text-gray-800">
                @foreach ($navItems as $item)
                    <a href="{{ $item['href'] }}"
                       class="whitespace-nowrap {{ $item['active'] ? 'border-b-2 border-[#D21502] pb-0.5 text-[#D21502]' : 'transition-colors duration-200 hover:text-[#D21502]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- KANAN DESKTOP (> 700px): LOGOUT / LET'S COLLABORATE -->
        <div class="hidden min-[701px]:block flex-shrink-0">
            @if(auth()->check())
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $ctaClass }}">Logout</button>
                </form>
            @else
                <a href="{{ route('contact.index') }}" class="{{ $ctaClass }}">Let's Collaborate</a>
            @endif
        </div>

        <!-- TOMBOL HAMBURGER (<= 700px) -->
        <button id="nav-toggle"
                type="button"
                aria-label="Toggle menu"
                aria-expanded="false"
                aria-controls="mobile-menu"
                class="hidden max-[700px]:inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white/95 text-gray-800 transition hover:bg-gray-50 active:scale-95 w-[clamp(2.35rem,7.5vw,2.75rem)] h-[clamp(2.35rem,7.5vw,2.75rem)]">
            <i id="nav-icon" class="fa-solid fa-bars text-[clamp(1rem,3.8vw,1.25rem)]"></i>
        </button>
    </div>

    <!-- MENU DROPDOWN MOBILE (<= 700px) -->
    <div id="mobile-menu" class="hidden min-[701px]:hidden border-t border-gray-100 bg-white/95 backdrop-blur-md shadow-lg max-h-[85dvh] overflow-y-auto">
        <div class="flex flex-col font-poppins px-[clamp(1rem,4vw,1.75rem)] py-[clamp(0.75rem,3vw,1.25rem)] gap-[clamp(0.25rem,1.2vw,0.5rem)]">
            @foreach ($navItems as $item)
                <a href="{{ $item['href'] }}"
                   class="flex items-center justify-between rounded-xl font-semibold transition active:scale-[0.99] text-[clamp(0.9rem,3.5vw,1.125rem)] px-[clamp(0.75rem,3vw,1.15rem)] py-[clamp(0.55rem,2.2vw,0.85rem)] {{ $item['active'] ? 'bg-red-50 text-[#D21502]' : 'text-gray-800 hover:bg-gray-100 hover:text-[#D21502]' }}">
                    <span>{{ $item['label'] }}</span>
                    @if($item['active'])
                        <span class="h-2 w-2 rounded-full bg-[#D21502]"></span>
                    @endif
                </a>
            @endforeach

            <div class="my-1 border-t border-gray-100"></div>

            @if(auth()->check())
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="{{ $mobileCtaClass }}">Logout</button>
                </form>
            @else
                <a href="{{ route('contact.index') }}" class="{{ $mobileCtaClass }}">Let's Collaborate</a>
            @endif
        </div>
    </div>
</nav>

<script>
    (() => {
        const nav = document.getElementById('main-navbar');
        const btn = document.getElementById('nav-toggle');
        const menu = document.getElementById('mobile-menu');
        const icon = document.getElementById('nav-icon');
        if (!nav || !btn || !menu || !icon) return;

        const setOpen = (open) => {
            menu.classList.toggle('hidden', !open);
            btn.setAttribute('aria-expanded', String(open));
            icon.classList.toggle('fa-bars', !open);
            icon.classList.toggle('fa-xmark', open);
        };

        btn.addEventListener('click', () => setOpen(menu.classList.contains('hidden')));
        menu.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => setOpen(false)));
        document.addEventListener('click', (e) => !nav.contains(e.target) && setOpen(false));
        document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));
        window.matchMedia('(min-width: 701px)').addEventListener('change', (e) => e.matches && setOpen(false));
    })();
</script>
