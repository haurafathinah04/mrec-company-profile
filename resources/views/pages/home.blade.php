@extends('layouts.app')

@section('content')

<!-- HERO UTAMA -->
<section class="relative flex min-h-[594px] w-full items-center overflow-hidden bg-white pb-12 pt-24 font-sora sm:pb-16 sm:pt-28 lg:h-screen lg:max-h-[760px] lg:py-0 lg:pt-16">
    <img src="{{ asset('asset/images/HeroHome.jpg') }}"
        alt="Interior futuristik Metaverse Research and Experience Center"
        class="absolute inset-0 z-0 h-full w-full object-cover object-center">

    <div class="pointer-events-none absolute inset-0 z-10 bg-white/55"></div>

    <div class="pointer-events-none absolute right-[6.1%] top-[34%] z-20 hidden aspect-square w-[282px] items-center justify-center md:flex" aria-hidden="true">
        <div class="relative h-full w-full animate-[spin_24s_linear_infinite]">
            <div class="absolute inset-0 rounded-full border border-red-500/10"></div>
            <div class="absolute inset-[13px] rounded-full border border-red-500/20"></div>
            <div class="absolute inset-[26px] rounded-full border border-red-500/30"></div>
            <div class="absolute left-1/2 top-[26px] h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#B9160C] shadow-[0_0_7px_rgba(185,22,12,.35)]"></div>
        </div>
    </div>

    <div class="relative z-30 w-full px-5 sm:px-10 lg:px-[62px]">
        <div class="max-w-[850px]">
            <h1 class="font-sora text-3xl font-bold leading-[1.2] text-[#D81808] min-[380px]:text-4xl sm:text-[54px] lg:text-[65px]">
                <span class="block">Metaverse Research</span>
                <span class="block">and Experience Center</span>
            </h1>

            <p class="mt-6 max-w-[795px] font-hanken text-[15px] font-normal leading-relaxed text-[#344054] sm:mt-9 sm:text-[16px] sm:leading-[24px]">
                MREC (Metaverse Research and Experience Center) adalah Pusat Keunggulan (Center of Excellence)<br class="hidden lg:block">
                di Universitas Telkom yang berfokus pada penelitian dan pengembangan teknologi metaverse dan<br class="hidden lg:block">
                realitas virtual. MREC bertujuan untuk menjadi pionir dalam inovasi digital dengan mengintegrasikan<br class="hidden lg:block">
                berbagai disiplin ilmu untuk menciptakan solusi yang relevan dengan kebutuhan masa depan.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3 font-poppins sm:mt-11 sm:gap-4">
                <a href="{{ route('projects.index') }}" class="flex h-[46px] w-full items-center justify-center rounded-full border border-[#D81808] bg-[#D81808] text-[14px] font-semibold text-white transition-colors duration-200 hover:border-[#B9160C] hover:bg-[#B9160C] sm:w-[202px]">
                    Explore Our Projects
                </a>
                <a href="{{ route('contact.index') }}" class="flex h-[46px] w-full items-center justify-center rounded-full border border-[#344054] bg-transparent text-[14px] font-semibold text-[#344054] transition-colors duration-200 hover:bg-[#344054] hover:text-white sm:w-[204px]">
                    Collaborate With Us
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. ABOUT SECTION -->
<section class="relative z-10 overflow-hidden bg-white py-16 sm:py-24 lg:py-32">
    <div class="relative flex w-full flex-col items-center px-5 sm:px-10 lg:flex-row lg:px-0">
        <div class="w-full space-y-5 sm:space-y-6 lg:w-[580px] lg:pl-16">
            <h2 class="font-poppins text-3xl font-semibold leading-[1.1] text-[#D21502] sm:text-4xl lg:text-[48px]">
                Where Research Meets Experience.
            </h2>

            <p class="font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-[16px]">
                We bridge the gap between rigorous academic collaboration and high-end experiential technology. Our work focuses on the core missions of human-centric experiences, spatial computing, and immersive narratives to build the foundations of the next digital frontier.
            </p>

            <a href="/about" class="inline-flex items-center gap-2 pt-2 font-poppins text-[14px] font-semibold text-[#D21502] hover:underline">
                Learn More About MREC
                <span>→</span>
            </a>
        </div>

        <div class="relative mt-8 h-60 w-full max-w-[574px] shrink-0 overflow-hidden rounded-3xl border border-gray-100 shadow-lg sm:h-80 lg:absolute lg:ml-[664px] lg:mr-[42px] lg:mt-0 lg:h-[400px] lg:w-[574px]">
            <img src="{{ asset('asset/images/AboutFoto.jpeg') }}"
                alt="About MREC Photo"
                class="h-full w-full object-cover">

            <div class="absolute bottom-4 left-6 font-poppins text-sm font-medium text-white drop-shadow-md">
                Telkom University Affiliated Lab
            </div>
        </div>
    </div>
</section>

<!-- 3. OUR SERVICES SECTION -->
<section class="bg-[#F7F9FB] py-16 sm:py-20 lg:pb-28">
    <div class="mx-auto w-full max-w-[1440px] px-5 sm:px-10 lg:px-12">
        <div class="mx-auto mb-10 max-w-4xl text-center">
            <h2 class="mb-4 font-poppins text-3xl font-semibold leading-tight text-[#D21502] sm:text-4xl lg:text-[48px]">
                Our Services
            </h2>

            <p class="mx-auto max-w-[780px] font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-[16px] sm:leading-[26px]">
                Innovative solutions tailored for the future. We combine research, creativity, and technology<br class="hidden md:inline" />
                to build impactful digital experiences for education, industry, and society.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-6 xl:grid-cols-4">
            <div class="flex flex-col justify-between rounded-3xl border border-gray-200/80 bg-white p-6 shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl sm:p-8">
                <div>
                    <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-xl text-[#D21502]">
                        <i class="fa-solid fa-vr-cardboard"></i>
                    </div>

                    <h3 class="mb-3 font-poppins text-[18px] font-semibold text-gray-900 sm:text-[20px]">
                        VR/AR Development
                    </h3>

                    <p class="mb-6 font-hanken text-[15px] font-normal leading-relaxed text-gray-500 sm:mb-8 sm:text-[16px]">
                        We develop immersive Virtual and Augmented Reality solutions tailored for education, training, and industry needs.
                    </p>
                </div>

                <a href="/services#vr-ar" class="inline-flex items-center gap-1 font-poppins text-[14px] font-semibold text-[#D21502] hover:underline">
                    Learn More →
                </a>
            </div>

            <div class="flex flex-col justify-between rounded-3xl border border-gray-200/80 bg-white p-6 shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl sm:p-8">
                <div>
                    <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-xl text-[#D21502]">
                        <i class="fa-solid fa-gamepad"></i>
                    </div>

                    <h3 class="mb-3 font-poppins text-[18px] font-semibold text-gray-900 sm:text-[20px]">
                        Game Development
                    </h3>

                    <p class="mb-6 font-hanken text-[15px] font-normal leading-relaxed text-gray-500 sm:mb-8 sm:text-[16px]">
                        We create engaging and innovative games for entertainment, education, simulations, and interactive learning experiences.
                    </p>
                </div>

                <a href="/services#game" class="inline-flex items-center gap-1 font-poppins text-[14px] font-semibold text-[#D21502] hover:underline">
                    Learn More →
                </a>
            </div>

            <div class="flex flex-col justify-between rounded-3xl border border-gray-200/80 bg-white p-6 shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl sm:p-8">
                <div>
                    <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-xl text-[#D21502]">
                        <i class="fa-solid fa-cube"></i>
                    </div>

                    <h3 class="mb-3 font-poppins text-[18px] font-semibold text-gray-900 sm:text-[20px]">
                        3D Design
                    </h3>

                    <p class="mb-6 font-hanken text-[15px] font-normal leading-relaxed text-gray-500 sm:mb-8 sm:text-[16px]">
                        Professional 3D modeling, animation, rendering, digital assets, and immersive visual experiences.
                    </p>
                </div>

                <a href="/services#3d-design" class="inline-flex items-center gap-1 font-poppins text-[14px] font-semibold text-[#D21502] hover:underline">
                    Learn More →
                </a>
            </div>

            <div class="flex flex-col justify-between rounded-3xl border border-gray-200/80 bg-white p-6 shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl sm:p-8">
                <div>
                    <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-xl text-[#D21502]">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>

                    <h3 class="mb-3 font-poppins text-[18px] font-semibold text-gray-900 sm:text-[20px]">
                        Web & Mobile Apps
                    </h3>

                    <p class="mb-6 font-hanken text-[15px] font-normal leading-relaxed text-gray-500 sm:mb-8 sm:text-[16px]">
                        Modern web and mobile applications designed to support digital transformation and business growth.
                    </p>
                </div>

                <a href="/services#web-mobile" class="inline-flex items-center gap-1 font-poppins text-[14px] font-semibold text-[#D21502] hover:underline">
                    Learn More →
                </a>
            </div>
        </div>
    </div>
</section>

<!-- DECORATIVE HALF CIRCLE -->
<div class="pointer-events-none relative z-20 hidden h-0 sm:block">
    <div class="absolute -left-20 -top-28 aspect-square w-[240px] sm:w-[260px] lg:-left-24 lg:w-[280px]">
        <div class="relative h-full w-full animate-[spin_20s_linear_infinite]">
            <div class="absolute inset-8 rounded-full border border-[#D21502]/40"></div>
            <div class="absolute inset-5 rounded-full border border-[#D21502]/25"></div>
            <div class="absolute inset-0 rounded-full border border-[#D21502]/15"></div>
            <div class="absolute left-1/2 top-8 h-2.5 w-2.5 -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#D21502] shadow-[0_0_8px_#D21502]"></div>
        </div>
    </div>
</div>

<!-- 4. WHY WORK WITH US -->
<section class="relative overflow-hidden bg-white py-16 sm:py-20 lg:py-24">
    <div class="relative z-10 mx-auto grid w-full max-w-[1440px] grid-cols-1 items-center gap-10 px-5 sm:px-10 lg:grid-cols-12 lg:gap-12 lg:px-16">
        <div class="lg:col-span-5">
            <h2 class="mb-5 font-poppins text-3xl font-semibold leading-[1.1] text-[#D21502] sm:mb-6 sm:text-4xl lg:text-[48px]">
                Why Work With Us
            </h2>

            <p class="mb-6 font-hanken text-base font-normal leading-relaxed text-gray-600 sm:mb-8 sm:text-[18px]">
                Our approach integrates multidisciplinary expertise with future-driven technology to deliver research-backed, end-to-end solutions.
            </p>

            <a href="{{ route('contact.index') }}" class="flex h-11 w-full items-center justify-center rounded-lg bg-[#D21502] font-poppins text-[14px] font-semibold text-white shadow-sm transition-all duration-200 hover:bg-red-700 sm:w-[170px]">
                Partner With Us
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:col-span-7">
            <div class="flex h-full min-h-[140px] w-full items-start gap-4 rounded-2xl border border-gray-200/80 bg-[#F7F9FB] p-5 shadow-sm sm:p-6">
                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gray-200/70 text-base text-[#D21502]">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="mb-1.5 font-poppins text-[16px] font-semibold leading-snug text-gray-900">
                        Expert multidisciplinary team
                    </h4>
                    <p class="font-hanken text-[14px] font-normal leading-relaxed text-gray-500">
                        Skilled researchers, engineers, and creators specializing in XR, game development, and 3D design.
                    </p>
                </div>
            </div>

            <div class="flex h-full min-h-[140px] w-full items-start gap-4 rounded-2xl border border-gray-200/80 bg-[#F7F9FB] p-5 shadow-sm sm:p-6">
                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gray-200/70 text-base text-[#D21502]">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="mb-1.5 font-poppins text-[16px] font-semibold leading-snug text-gray-900">
                        Future-driven technology
                    </h4>
                    <p class="font-hanken text-[14px] font-normal leading-relaxed text-gray-500">
                        Developing solutions using the latest XR, AI, and interactive media technologies.
                    </p>
                </div>
            </div>

            <div class="flex h-full min-h-[140px] w-full items-start gap-4 rounded-2xl border border-gray-200/80 bg-[#F7F9FB] p-5 shadow-sm sm:p-6">
                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gray-200/70 text-base text-[#D21502]">
                    <i class="fa-solid fa-microscope"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="mb-1.5 font-poppins text-[16px] font-semibold leading-snug text-gray-900">
                        Research-Backed Approach
                    </h4>
                    <p class="font-hanken text-[14px] font-normal leading-relaxed text-gray-500">
                        Grounded in research, user testing, and industry standards to ensure reliability.
                    </p>
                </div>
            </div>

            <div class="flex h-full min-h-[140px] w-full items-start gap-4 rounded-2xl border border-gray-200/80 bg-[#F7F9FB] p-5 shadow-sm sm:p-6">
                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gray-200/70 text-base text-[#D21502]">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="mb-1.5 font-poppins text-[16px] font-semibold leading-snug text-gray-900">
                        End-to-End Development
                    </h4>
                    <p class="font-hanken text-[14px] font-normal leading-relaxed text-gray-500">
                        From concept design, prototyping, to deployment for seamless scalable solutions.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. MEMBER OF MREC -->
<link rel="stylesheet" href="{{ asset('css/mrec-home-balance.css') }}">
<section class="mrec-home-member" aria-labelledby="mrec-home-member-title">
    <div class="mrec-home-member-inner">
        <div class="mrec-home-member-copy">
            <h2 id="mrec-home-member-title">Member of MREC?</h2>
            <p>Scan your ID card here ↓</p>
            <a href="https://mrec-web-ar.vercel.app/" target="_blank" rel="noopener noreferrer" class="mrec-home-member-link">Go to website</a>
        </div>
        <div class="mrec-home-member-cards" aria-label="MREC membership cards">
            <img src="{{ asset('asset/images/about/Kartu_Nama_Belakang.png') }}"
                 alt="Kartu MREC Irham Mulkan"
                 class="mrec-home-member-card mrec-home-member-card-back" width="340" height="215" loading="lazy">
            <img src="{{ asset('asset/images/about/Kartu_Nama_Depan.png') }}"
                 alt="Kartu kontak MREC Telkom University"
                 class="mrec-home-member-card mrec-home-member-card-front" width="340" height="215" loading="lazy">
        </div>
    </div>
</section>

@endsection