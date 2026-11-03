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

    <!-- Config Font Custom CDN -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sora: ['Sora', 'sans-serif'],
                        hanken: ['"Hanken Grotesk"', 'sans-serif'],
                        poppins: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Custom CSS Floating Card -->
    <style>
        @keyframes bounceSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .animate-bounce-slow {
            animation: bounceSlow 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased font-hanken overflow-x-hidden">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    <!-- FLOATING CARD ID (Draggable & Diberi jarak aman dikit dari garis tepi) -->
    <div id="draggableCard" 
         class="fixed bottom-3 right-3 z-50 touch-none select-none cursor-grab active:cursor-grabbing">
        <div class="flex flex-col items-center bg-transparent p-0 border-0 shadow-none">
            
            <!-- Gambar Kartu (Lebar 380px, digeser ke kiri agar center, jarak bawah rapat mb-1) -->
            <div class="relative mb-1 pointer-events-none -translate-x-12" style="width: 380px;">
                <img src="{{ asset('asset/images/card.png') }}"
                     alt="MREC Card Flow" 
                     class="w-full h-full object-contain animate-bounce-slow drop-shadow-2xl">
            </div>

            <!-- Tombol Scan ID Card -->
            <a href="https://mrec-web-ar.vercel.app/" 
               target="_blank" 
               rel="noopener noreferrer" 
               style="width: 210px;"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#D21502] hover:bg-[#b01101] text-white font-poppins font-semibold text-xs rounded-xl transition-all shadow-xl active:scale-95">
                <span>Scan ID Card Here</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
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