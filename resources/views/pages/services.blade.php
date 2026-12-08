@extends('layouts.app')

@section('title', 'MREC - Our Services')

@section('content')

<!-- ========================================= -->
<!-- 1. HERO SECTION SERVICES (CENTERED) -->
<!-- ========================================= -->
<section class="bg-[#FBFBFC] relative overflow-hidden pt-28 pb-16 lg:pt-36 lg:pb-20 text-center">
    <div class="w-full max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16">

        <!-- Icon 3 Gear Solid -->
        <div class="flex justify-center mb-4 text-[#334155]">
            <svg class="w-16 h-16" viewBox="0 0 100 100" fill="currentColor">
                <!-- Gear 1 (Kiri Atas) -->
                <g transform="translate(8, 5) scale(0.9)">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="
                        M 25 5 L 30 5 L 30 11.27 A 19.8 19.8 0 0 1 36.17 13.83 L 40.6 9.4 L 44.14 12.94 L 39.7 17.37 A 19.8 19.8 0 0 1 42.27 23.54 L 48.54 23.54 L 48.54 28.54 L 42.27 28.54 A 19.8 19.8 0 0 1 39.7 34.71 L 44.14 39.14 L 40.6 42.68 L 36.17 38.25 A 19.8 19.8 0 0 1 30 40.81 L 30 47.08 L 25 47.08 L 25 40.81 A 19.8 19.8 0 0 1 18.83 38.25 L 14.4 42.68 L 10.86 39.14 L 15.3 34.71 A 19.8 19.8 0 0 1 12.73 28.54 L 6.46 28.54 L 6.46 23.54 L 12.73 23.54 A 19.8 19.8 0 0 1 15.3 17.37 L 10.86 12.94 L 14.4 9.4 L 18.83 13.83 A 19.8 19.8 0 0 1 25 11.27 Z
                        M 27.5 18.04 A 8 8 0 1 0 27.5 34.04 A 8 8 0 1 0 27.5 18.04 Z
                    " />
                </g>
                <!-- Gear 2 (Kanan Atas) -->
                <g transform="translate(46, 15) scale(0.9)">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="
                        M 25 5 L 30 5 L 30 11.27 A 19.8 19.8 0 0 1 36.17 13.83 L 40.6 9.4 L 44.14 12.94 L 39.7 17.37 A 19.8 19.8 0 0 1 42.27 23.54 L 48.54 23.54 L 48.54 28.54 L 42.27 28.54 A 19.8 19.8 0 0 1 39.7 34.71 L 44.14 39.14 L 40.6 42.68 L 36.17 38.25 A 19.8 19.8 0 0 1 30 40.81 L 30 47.08 L 25 47.08 L 25 40.81 A 19.8 19.8 0 0 1 18.83 38.25 L 14.4 42.68 L 10.86 39.14 L 15.3 34.71 A 19.8 19.8 0 0 1 12.73 28.54 L 6.46 28.54 L 6.46 23.54 L 12.73 23.54 A 19.8 19.8 0 0 1 15.3 17.37 L 10.86 12.94 L 14.4 9.4 L 18.83 13.83 A 19.8 19.8 0 0 1 25 11.27 Z
                        M 27.5 18.04 A 8 8 0 1 0 27.5 34.04 A 8 8 0 1 0 27.5 18.04 Z
                    " />
                </g>
                <!-- Gear 3 (Bawah Tengah) -->
                <g transform="translate(27, 46) scale(0.9)">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="
                        M 25 5 L 30 5 L 30 11.27 A 19.8 19.8 0 0 1 36.17 13.83 L 40.6 9.4 L 44.14 12.94 L 39.7 17.37 A 19.8 19.8 0 0 1 42.27 23.54 L 48.54 23.54 L 48.54 28.54 L 42.27 28.54 A 19.8 19.8 0 0 1 39.7 34.71 L 44.14 39.14 L 40.6 42.68 L 36.17 38.25 A 19.8 19.8 0 0 1 30 40.81 L 30 47.08 L 25 47.08 L 25 40.81 A 19.8 19.8 0 0 1 18.83 38.25 L 14.4 42.68 L 10.86 39.14 L 15.3 34.71 A 19.8 19.8 0 0 1 12.73 28.54 L 6.46 28.54 L 6.46 23.54 L 12.73 23.54 A 19.8 19.8 0 0 1 15.3 17.37 L 10.86 12.94 L 14.4 9.4 L 18.83 13.83 A 19.8 19.8 0 0 1 25 11.27 Z
                        M 27.5 18.04 A 8 8 0 1 0 27.5 34.04 A 8 8 0 1 0 27.5 18.04 Z
                    " />
                </g>
            </svg>
        </div>

        <!-- Judul Utama -->
        <h1 class="mb-4 font-sora text-4xl font-bold leading-tight text-[#D21502] sm:text-5xl lg:text-[64px]">
            Our Services
        </h1>

        <!-- Subtitle -->
        <p class="mx-auto max-w-2xl font-hanken text-[15px] font-normal leading-relaxed text-gray-500 sm:text-[16px]">
            (Garis Besar Layanan Yang Ditawarkan dan Keuntungannya Untuk Client)
        </p>

    </div>
</section>

<!-- ========================================= -->
<!-- 2. SERVICES LIST -->
<!-- ========================================= -->
<section class="bg-[#F3F4F6] py-12 sm:py-20">
    <div class="mx-auto flex w-full max-w-[1360px] flex-col gap-10 px-5 sm:gap-16 sm:px-10">

        <!-- ITEM 1: VR/AR DEVELOPMENT -->
        <div id="vr-ar" class="grid scroll-mt-28 grid-cols-1 items-center gap-6 sm:gap-10 lg:grid-cols-12 lg:gap-14">
            <!-- Foto VR.png -->
            <div class="lg:col-span-5">
                <div class="h-56 w-full overflow-hidden rounded-2xl border border-gray-200/80 bg-gray-100 shadow-md sm:h-72 lg:h-[320px]">
                    <img src="{{ asset('asset/images/services/vr-ar-development.jpg') }}"
                         alt="VR/AR Development"
                         class="h-full w-full object-cover object-center" width="736" height="552" loading="lazy">
                </div>
            </div>
            <!-- Card Penjelasan -->
            <div class="flex flex-col justify-center rounded-3xl border border-gray-200/60 bg-white p-5 shadow-[0_20px_45px_rgba(0,0,0,0.12)] sm:p-8 lg:col-span-7 lg:p-10">
                <h2 class="mb-3 font-poppins text-2xl font-semibold uppercase leading-tight text-[#D21502] sm:text-3xl lg:text-[36px]">
                    VR/AR DEVELOPMENT
                </h2>
                <p class="text-left font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-justify sm:text-[16px]">
                    Kami mengembangkan solusi Virtual Reality (VR) dan Augmented Reality (AR) yang imersif untuk kebutuhan pendidikan, pelatihan, hiburan, maupun industri. Dengan menggabungkan teknologi terbaru dan pendekatan berbasis pengalaman, kami mampu menghadirkan simulasi interaktif yang mereplikasi situasi dunia nyata secara akurat. Setiap proyek VR/AR dirancang untuk meningkatkan efektivitas pembelajaran, memperkuat retensi materi, serta memberikan pengalaman digital yang lebih hidup dan mendalam.
                </p>
            </div>
        </div>

        <!-- ITEM 2: GAME DEVELOPMENT -->
        <div id="game" class="grid scroll-mt-28 grid-cols-1 items-center gap-6 sm:gap-10 lg:grid-cols-12 lg:gap-14">
            <!-- Card Penjelasan -->
            <div class="order-2 flex flex-col justify-center rounded-3xl border border-gray-200/60 bg-white p-5 shadow-[0_20px_45px_rgba(0,0,0,0.12)] sm:p-8 lg:order-1 lg:col-span-7 lg:p-10">
                <h2 class="mb-3 font-poppins text-2xl font-semibold uppercase leading-tight text-[#D21502] sm:text-3xl lg:text-[36px]">
                    GAME DEVELOPMENT
                </h2>
                <p class="text-left font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-justify sm:text-[16px]">
                    Tim kami merancang dan membangun game interaktif untuk keperluan hiburan, edukasi, simulasi, hingga gamifikasi proses bisnis. Kami menggabungkan konsep cerita yang kuat, mekanik permainan yang menarik, dan visual yang memukau untuk menciptakan pengalaman bermain yang berkesan. Dengan pendekatan end-to-end — mulai dari konsep, desain, pengembangan, hingga pengujian — kami memastikan setiap game memiliki kualitas tinggi dan mampu memenuhi tujuan pengguna maupun kebutuhan proyek.
                </p>
            </div>
            <!-- Foto Gamedev.png -->
            <div class="order-1 lg:order-2 lg:col-span-5">
                <div class="h-56 w-full overflow-hidden rounded-2xl border border-gray-200/80 bg-gray-100 shadow-md sm:h-72 lg:h-[320px]">
                    <img src="{{ asset('asset/images/services/game-development.jpg') }}"
                         alt="Game Development"
                         class="h-full w-full object-cover object-center" width="405" height="405" loading="lazy">
                </div>
            </div>
        </div>

        <!-- ITEM 3: 3D DESIGN -->
        <div id="3d-design" class="grid scroll-mt-28 grid-cols-1 items-center gap-6 sm:gap-10 lg:grid-cols-12 lg:gap-14">
            <!-- Foto 3D.png -->
            <div class="lg:col-span-5">
                <div class="h-56 w-full overflow-hidden rounded-2xl border border-gray-200/80 bg-gray-100 shadow-md sm:h-72 lg:h-[320px]">
                    <img src="{{ asset('asset/images/services/3d-design.jpg') }}"
                         alt="3D Design"
                         class="h-full w-full object-cover object-center" width="661" height="1600" loading="lazy">
                </div>
            </div>
            <!-- Card Penjelasan -->
            <div class="flex flex-col justify-center rounded-3xl border border-gray-200/60 bg-white p-5 shadow-[0_20px_45px_rgba(0,0,0,0.12)] sm:p-8 lg:col-span-7 lg:p-10">
                <h2 class="mb-3 font-poppins text-2xl font-semibold uppercase leading-tight text-[#D21502] sm:text-3xl lg:text-[36px]">
                    3D DESIGN
                </h2>
                <p class="text-left font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-justify sm:text-[16px]">
                    Kami menyediakan layanan desain 3D profesional, mencakup pemodelan, animasi, hingga visualisasi realistis untuk berbagai bidang seperti arsitektur, penelitian, pemasaran, simulasi, dan pengembangan produk. Melalui detail yang presisi dan visual yang berkualitas tinggi, hasil desain 3D kami membantu klien mempresentasikan ide dengan jelas, mempercepat proses pengambilan keputusan, serta meningkatkan kualitas presentasi proyek.
                </p>
            </div>
        </div>

        <!-- ITEM 4: WEB/MOBILE APP DEVELOPMENT -->
        <div id="web-mobile" class="grid scroll-mt-28 grid-cols-1 items-stretch gap-6 sm:gap-10 lg:grid-cols-12 lg:gap-14">
            <!-- Card Penjelasan -->
            <div class="order-2 flex flex-col justify-center rounded-3xl border border-gray-200/60 bg-white p-5 shadow-[0_20px_45px_rgba(0,0,0,0.12)] sm:p-8 lg:order-1 lg:col-span-6 lg:p-10">
                <h2 class="mb-3 font-poppins text-2xl font-semibold uppercase leading-tight text-[#D21502] sm:text-3xl lg:text-[36px]">
                    WEB/MOBILE APP DEVELOPMENT
                </h2>
                <p class="text-left font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-justify sm:text-[16px]">
                    Kami membangun aplikasi web dan mobile yang modern, responsif, dan mudah digunakan untuk mendukung kebutuhan digital organisasi maupun bisnis Anda. Setiap aplikasi dikembangkan dengan fokus pada performa, keamanan, skalabilitas, dan pengalaman pengguna. Mulai dari platform informasi, sistem manajemen, hingga aplikasi berbasis data, kami menyediakan solusi yang dapat diandalkan untuk mendorong transformasi digital Anda.
                </p>
            </div>
            <!-- Tangkapan layar website MREC untuk layanan Web/Mobile -->
            <div class="order-1 lg:order-2 lg:col-span-6">
                <div class="relative h-56 w-full overflow-hidden rounded-2xl border border-gray-200/80 bg-gray-100 shadow-md sm:h-72 lg:h-full lg:min-h-[320px]">
                <img src="{{ asset('asset/images/services/Website.jpg') }}"
                    alt="Tampilan website MREC sebagai contoh pengembangan aplikasi web dan mobile"
                    class="absolute inset-0 block h-full w-full object-cover object-[35%_center]" width="1350" height="594" loading="lazy">
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ========================================= -->
<!-- 3. CALL TO ACTION (CTA) -->
<!-- ========================================= -->
{{-- CTA and wave are rendered once by components.footer in layouts.app. --}}


<script>
    // Scroll ke bagian layanan sesuai hash (#vr-ar, #game, #3d-design, #web-mobile)
    window.addEventListener('load', function () {
        if (!window.location.hash) return;
        var target = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
        if (target) setTimeout(function () { target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }, 150);
    });
</script>
@endsection