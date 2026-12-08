<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MREC - Metaverse Research and Experience Center</title>
    <link rel="icon" type="image/png" href="{{ asset('asset/images/Mrec-logo-favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,100..900;1,100..900&family=Poppins:wght@300;400;500;600;700&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/mrec-footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mrec-hero.css') }}">

    <!-- Config Font & Animation Custom CDN -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sora: ['Sora', 'sans-serif'],
                        hanken: ['"Hanken Grotesk"', 'sans-serif'],
                        poppins: ['Poppins', 'sans-serif'],
                    },
                    keyframes: {
                        bounceSlow: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-8px)' },
                        },
                        floatCard: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-12px)' },
                        }
                    },
                    animation: {
                        'bounce-slow': 'bounceSlow 3s ease-in-out infinite',
                        'float-card': 'floatCard 4s ease-in-out infinite',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-white text-gray-800 antialiased font-hanken overflow-x-hidden">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    <!-- FLOATING CARD ID (Draggable & Responsif <= 700px) -->
    <div id="draggableCard"
         class="fixed bottom-3 right-3 z-50 touch-none select-none cursor-grab active:cursor-grabbing max-[700px]:bottom-2.5 max-[700px]:right-2.5">
        <div class="flex flex-col items-center">

            <!-- Gambar Kartu (380px di desktop, mengecil interaktif di layar <= 700px) -->
            <div class="pointer-events-none relative mb-1 w-[380px] -translate-x-12 max-[700px]:w-[clamp(150px,42vw,260px)] max-[700px]:-translate-x-[12%]">
                <img src="{{ asset('asset/images/card.png') }}"
                     alt="MREC Card Flow"
                     class="h-full w-full animate-bounce-slow object-contain drop-shadow-2xl">
            </div>

            <!-- Tombol Scan ID Card -->
            <a href="https://mrec-web-ar.vercel.app/"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex w-[210px] items-center justify-center gap-2 rounded-xl bg-[#D21502] px-4 py-2 font-poppins text-xs font-semibold text-white shadow-xl transition-all hover:bg-[#b01101] active:scale-95 max-[700px]:w-[clamp(130px,34vw,180px)] max-[700px]:gap-1.5 max-[700px]:px-3 max-[700px]:py-1.5 max-[700px]:text-[clamp(10px,2.6vw,12px)]">
                <span>Scan ID Card Here</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px] max-[700px]:text-[9px]"></i>
            </a>
        </div>
    </div>

    {{-- Tampilkan footer KECUALI di halaman /login --}}
    @unless (Request::is('login'))
        @include('components.footer')
    @endunless

    <!-- DRAGGABLE LOGIC -->
    <script>
        const card = document.getElementById('draggableCard');
        let isDragging = false;
        let currentX, currentY, initialX, initialY;
        let xOffset = 0, yOffset = 0;

        if (card) {
            card.addEventListener('mousedown', dragStart);
            document.addEventListener('mouseup', dragEnd);
            document.addEventListener('mousemove', drag);

            card.addEventListener('touchstart', dragStart, { passive: true });
            document.addEventListener('touchend', dragEnd);
            document.addEventListener('touchmove', drag, { passive: false });
        }

        function dragStart(e) {
            if (e.target.closest('a')) return;
            if (e.type === "touchstart") {
                initialX = e.touches[0].clientX - xOffset;
                initialY = e.touches[0].clientY - yOffset;
            } else {
                initialX = e.clientX - xOffset;
                initialY = e.clientY - yOffset;
            }
            isDragging = true;
        }

        function dragEnd() {
            initialX = currentX;
            initialY = currentY;
            isDragging = false;
        }

        function drag(e) {
            if (!isDragging) return;
            if (e.type === "touchmove") {
                e.preventDefault();
                currentX = e.touches[0].clientX - initialX;
                currentY = e.touches[0].clientY - initialY;
            } else {
                currentX = e.clientX - initialX;
                currentY = e.clientY - initialY;
            }

            const rect = card.getBoundingClientRect();
            const viewportWidth = window.innerWidth;
            const viewportHeight = window.innerHeight;

            let nextLeft = rect.left + (currentX - xOffset);
            let nextRight = rect.right + (currentX - xOffset);
            let nextTop = rect.top + (currentY - yOffset);
            let nextBottom = rect.bottom + (currentY - yOffset);

            if (nextLeft < 10) currentX += (10 - nextLeft);
            else if (nextRight > viewportWidth - 10) currentX -= (nextRight - (viewportWidth - 10));

            if (nextTop < 10) currentY += (10 - nextTop);
            else if (nextBottom > viewportHeight - 10) currentY -= (nextBottom - (viewportHeight - 10));

            xOffset = currentX;
            yOffset = currentY;
            setTranslate(currentX, currentY, card);
        }

        function setTranslate(xPos, yPos, el) {
            el.style.transform = `translate3d(${xPos}px, ${yPos}px, 0)`;
        }
    </script>
</body>
</html>