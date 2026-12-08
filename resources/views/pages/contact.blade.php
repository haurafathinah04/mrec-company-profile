@extends('layouts.app')

@section('title', 'Contact Us - MREC Telkom University')

@section('content')
<!-- ========================================= -->
<!-- 1. HERO SECTION CONTACT (Rapat dengan Navbar Fixed) -->
<!-- ========================================= -->
<section class="relative w-full overflow-hidden bg-[#FBFBFC] pb-6 pt-14 sm:pt-16">
    <!-- Wrapper Foto LatarBelakang.png -->
    <div class="relative mx-auto flex min-h-[220px] w-full max-w-[1280px] items-center overflow-hidden px-5 py-10 sm:h-[274px] sm:px-8 lg:px-[68px]">
        <!-- Gambar Latar Belakang -->
        <img src="{{ asset('asset/images/LatarBelakang.png') }}"
             alt="Latar Belakang Hero"
             class="pointer-events-none absolute inset-0 z-0 h-full w-full object-cover object-bottom">

        <!-- Teks & Judul Hero -->
        <div class="relative z-20 max-w-[600px] text-left">
            <p class="mb-1 font-poppins text-xs font-bold uppercase tracking-[0.28em] text-[#D21502]">
                GET IN TOUCH
            </p>
            <h1 class="mb-2 font-sora text-3xl font-bold leading-none text-[#D21502] sm:text-5xl lg:text-[64px]">
                Contact Us
            </h1>
            <p class="font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-[16px]">
                Feel free to reach out. We’re always open to consultation and collaboration.
            </p>
        </div>
    </div>
</section>

<!-- ========================================= -->
<!-- 2. MAIN CONTENT SECTION -->
<!-- ========================================= -->
<section class="bg-[#FBFBFC] py-8 sm:py-12">
    <div class="mx-auto flex w-full max-w-[1280px] flex-col items-center px-5 sm:px-6">

        <!-- 3 Cards Informasi Kontak -->
        <div class="mb-10 grid w-full max-w-[1104px] grid-cols-1 gap-4 sm:mb-12 sm:grid-cols-3 sm:gap-6">

            <!-- Card 1: WhatsApp -->
            <a href="https://wa.me/628111434331" target="_blank" rel="noreferrer"
               class="group flex min-h-[160px] w-full flex-col items-center justify-center rounded-2xl border border-gray-300 bg-white p-5 text-center shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl sm:h-[200px] sm:p-6">
                <div class="mb-3 flex h-8 w-8 items-center justify-center text-[32px] text-gray-800 transition group-hover:text-[#D21502]">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <h3 class="mb-1 font-poppins text-[18px] font-semibold text-gray-900 sm:text-[20px]">WhatsApp</h3>
                <p class="font-hanken text-[15px] font-normal text-gray-600 sm:text-[16px]">(+62) 811-1434-331</p>
            </a>

            <!-- Card 2: E-Mail -->
            <a href="mailto:mrec.telu@gmail.com"
               class="group flex min-h-[160px] w-full flex-col items-center justify-center rounded-2xl border border-gray-300 bg-white p-5 text-center shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl sm:h-[200px] sm:p-6">
                <div class="mb-3 flex h-8 w-8 items-center justify-center text-[32px] text-gray-800 transition group-hover:text-[#D21502]">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <h3 class="mb-1 font-poppins text-[18px] font-semibold text-gray-900 sm:text-[20px]">E-Mail</h3>
                <p class="break-all font-hanken text-[15px] font-normal text-gray-600 sm:break-normal sm:text-[16px]">mrec.telu@gmail.com</p>
            </a>

            <!-- Card 3: Instagram -->
            <a href="https://instagram.com/mrec.telu" target="_blank" rel="noreferrer"
               class="group flex min-h-[160px] w-full flex-col items-center justify-center rounded-2xl border border-gray-300 bg-white p-5 text-center shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl sm:h-[200px] sm:p-6">
                <div class="mb-3 flex h-8 w-8 items-center justify-center text-[32px] text-gray-800 transition group-hover:text-[#D21502]">
                    <i class="fa-brands fa-instagram"></i>
                </div>
                <h3 class="mb-1 font-poppins text-[18px] font-semibold text-gray-900 sm:text-[20px]">Instagram</h3>
                <p class="font-hanken text-[15px] font-normal text-gray-600 sm:text-[16px]">@mrec.telu</p>
            </a>

        </div>

        <!-- Grid Layout Bawah: Kiri (Map & Visit Us) | Kanan (Business Hours & Form) -->
        <div class="grid w-full max-w-[1120px] grid-cols-1 items-start justify-items-center gap-8 sm:gap-12 lg:grid-cols-2">

            <!-- Kolom Kiri: Google Maps & Visit Us -->
            <div class="flex w-full max-w-[512px] flex-col space-y-6">
                <!-- Map Box Tanpa Border -->
                <div class="aspect-square max-h-[360px] w-full overflow-hidden rounded-2xl border-0 bg-gray-200 shadow-sm sm:max-h-[460px] lg:h-[512px] lg:max-h-none">
                    <iframe title="Lokasi MREC Telkom University" class="h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        src="https://www.google.com/maps?q=GSG%20Telkom%20University%2C%20Jl.%20Telekomunikasi%20No.1%2C%20Bandung&output=embed">
                    </iframe>
                </div>

                <!-- Visit Us (Di bawah Maps) -->
                <div>
                    <h2 class="mb-2 font-sora text-xl font-bold text-[#D21502] sm:text-[24px]">Visit Us</h2>
                    <p class="mb-4 font-hanken text-[15px] font-normal leading-relaxed text-gray-600">
                        GSG, Jl. Telekomunikasi No.1 Lt. 2, Sukapura, Dayeuhkolot, Bandung Regency, West Java 40257, Indonesia
                    </p>
                    <a href="https://www.google.com/maps?q=GSG+Telkom+University,+Jl.+Telekomunikasi+No.1,+Bandung"
                       target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-lg bg-[#D21502] px-5 py-2.5 font-poppins text-[13px] font-semibold text-white shadow-sm transition hover:bg-[#b01101]">
                        Lihat Peta &rarr;
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Business Hours di atas Form Box -->
            <div class="flex w-full max-w-[580px] flex-col space-y-6">

                <!-- Business Hours (Di atas Form) -->
                <div>
                    <h2 class="mb-1 font-sora text-xl font-bold text-[#D21502] sm:text-[22px]">Business Hours</h2>
                    <p class="font-hanken text-[15px] font-normal leading-snug text-gray-600">
                        Monday - Friday<br>
                        10:00 AM - 17:00 PM
                    </p>
                </div>

                <!-- Form Box Card -->
                <div class="flex min-h-[400px] w-full flex-col justify-between rounded-2xl border border-gray-300 bg-white p-5 shadow-sm sm:p-6">
                    <div>
                        <h3 class="mb-1 font-sora text-xl font-bold text-[#D21502] sm:text-[22px]">
                            Send Us a Message
                        </h3>
                        <p class="mb-4 font-hanken text-[13px] font-normal text-gray-500">
                            Fill out the form below and we'll get back to you as soon as possible.
                        </p>

                        @if (session('status'))
                            <div class="mb-3 rounded-lg border border-green-200 bg-green-50 p-2.5 text-xs text-green-800">
                                {{ session('status') }}
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('contact.store') }}" class="flex flex-1 flex-col justify-between space-y-3">
                        @csrf

                        <!-- Row 1: Name & Email Sampingan -->
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your Name" required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 font-hanken text-xs transition focus:border-[#D21502] focus:outline-none" />
                                @error('name') <p class="mt-0.5 text-[10px] text-red-500">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="E-mail Address" required
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 font-hanken text-xs transition focus:border-[#D21502] focus:outline-none" />
                                @error('email') <p class="mt-0.5 text-[10px] text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Subject -->
                        <div>
                            <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Subject" required
                                class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 font-hanken text-xs transition focus:border-[#D21502] focus:outline-none" />
                            @error('subject') <p class="mt-0.5 text-[10px] text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Message textarea -->
                        <div>
                            <textarea name="message" placeholder="Your Message" rows="3" required
                                class="w-full resize-none rounded-lg border border-gray-300 bg-white px-3.5 py-2 font-hanken text-xs transition focus:border-[#D21502] focus:outline-none">{{ old('message') }}</textarea>
                            @error('message') <p class="mt-0.5 text-[10px] text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit"
                                class="w-full rounded-lg bg-[#D21502] px-5 py-2.5 font-poppins text-xs font-semibold text-white shadow-sm transition hover:bg-[#b01101] sm:w-auto">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- ========================================= -->
<!-- 3. CALL TO ACTION (CTA) SECTION -->
<!-- ========================================= -->
{{-- CTA and wave are rendered once by components.footer in layouts.app. --}}
@endsection