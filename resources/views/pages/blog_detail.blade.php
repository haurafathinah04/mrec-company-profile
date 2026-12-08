@extends('layouts.app')

@section('title', $blog->judul . ' - MREC Blog')

@section('content')
<!-- ========================================= -->
<!-- BLOG DETAIL SECTION -->
<!-- ========================================= -->
<section class="relative min-h-screen overflow-hidden bg-[#F8F9FA] pb-16 pt-24 sm:pb-24 sm:pt-32">
    <div class="mx-auto w-full max-w-[1000px] px-4 sm:px-10">

        <!-- Tombol Kembali -->
        <div class="mb-6 sm:mb-8">
            <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 transition hover:text-[#D21502]">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                Kembali ke Daftar Blog
            </a>
        </div>

        <!-- Card Konten Utama -->
        <article class="overflow-hidden rounded-2xl border border-gray-200/80 bg-white p-5 shadow-xl sm:rounded-3xl sm:p-10 lg:p-12">

            <!-- Metadata & Kategori -->
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 font-poppins text-xs font-semibold uppercase tracking-wider text-[#D21502] sm:text-sm">
                <span>BLOG MREC</span>
                <span class="font-normal text-gray-500">{{ $blog->created_at->format('d M Y') }}</span>
            </div>

            <!-- Judul Blog -->
            <h1 class="mb-5 font-sora text-2xl font-bold leading-tight text-gray-900 sm:mb-6 sm:text-4xl lg:text-5xl">
                {{ $blog->judul }}
            </h1>

            <!-- Highlight / Ringkasan -->
            @if($blog->highlight)
                <p class="mb-6 rounded-2xl border-l-4 border-[#D21502] bg-gray-50 p-3.5 font-hanken text-base font-medium leading-relaxed text-gray-600 sm:mb-8 sm:p-4 sm:text-xl">
                    {{ $blog->highlight }}
                </p>
            @endif

            <!-- Gambar Utama / Thumbnail -->
            @if($blog->url)
                <div class="mb-8 h-52 w-full overflow-hidden rounded-2xl bg-gray-100 shadow-md sm:mb-10 sm:h-80 lg:h-[480px]">
                    <img src="{{ asset('storage/' . $blog->url) }}" alt="{{ $blog->judul }}" class="h-full w-full object-cover">
                </div>
            @endif

            <!-- Isi / Konten Lengkap Blog -->
            <div class="prose max-w-none space-y-6 break-words font-hanken text-base leading-relaxed text-gray-700 sm:text-lg">
                {!! nl2br(e($blog->isi)) !!}
            </div>

            <!-- Tombol Aksi Eksternal (Opsional jika ada link tujuan luar) -->
            @if($blog->link)
                <div class="mt-10 flex justify-start border-t border-gray-100 pt-6 sm:mt-12 sm:pt-8">
                    <a href="{{ $blog->link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-[#D21502] px-6 py-3 font-poppins text-sm font-semibold text-white shadow-md transition hover:bg-[#b71102]">
                        <span>Kunjungi Tautan Terkait</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                    </a>
                </div>
            @endif

        </article>

    </div>
</section>
@endsection