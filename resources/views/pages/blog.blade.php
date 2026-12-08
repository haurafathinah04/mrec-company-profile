@extends('layouts.app')

@section('title', 'MREC - Blog')

@section('content')
<!-- ========================================= -->
<!-- 1. HERO SECTION BLOG -->
<!-- ========================================= -->
<section class="mrec-blog-hero">
    <div class="mrec-blog-banner">
        <img src="{{ asset('asset/images/blog/blog-background.jpg') }}" alt="" aria-hidden="true" class="mrec-blog-background">
        <div class="mrec-blog-copy">
            <p class="mrec-blog-eyebrow">MREC BLOG</p>
            <h1>BLOG</h1>
            <p class="mrec-blog-description">Read latest news, articles, and stories from MREC.</p>
        </div>
        <div class="mrec-blog-photo" role="group" aria-label="MREC blog and activities">
            <div class="mrec-blog-frame mrec-blog-frame--laptop">
                <img src="{{ asset('asset/images/blog/blog-laptop.png') }}" alt="Laptop displaying a blog with someone typing" width="478" height="266" decoding="async">
            </div>
            <div class="mrec-blog-frame mrec-blog-frame--bicycle">
                <img src="{{ asset('asset/images/blog/blog-bicycle-replacement.png') }}" alt="Tampilan pilihan agama dalam lingkungan virtual MREC" width="314" height="329" decoding="async">
            </div>
            <div class="mrec-blog-frame mrec-blog-frame--group">
                <img src="{{ asset('asset/images/blog/blog-group.png') }}" alt="Telkom University team at an MREC event" width="446" height="252" fetchpriority="high" decoding="async">
            </div>
        </div>
    </div>
</section>

<!-- ========================================= -->
<!-- 2. LATEST STORIES (GRID BLOG) -->
<!-- ========================================= -->
<section class="bg-[#F7F9FB] pb-16 pt-4">
    <div class="mx-auto w-full max-w-[1280px] px-5 sm:px-8 lg:px-12">

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Judul & Tombol Tambah Blog (Admin) - Diberi jarak ke bawah (mt-4 / mt-6) -->
        <div class="relative mb-8 mt-4 flex flex-col items-center justify-center sm:mb-[44px] sm:mt-6 sm:flex-row">
            @auth
                <div class="mt-2 sm:absolute sm:right-0 sm:mt-0">
                    <a href="{{ route('blogs.create') }}"
                       class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-[#D21502] px-3.5 py-2 text-[12px] font-semibold text-white shadow-sm shadow-[#D21502]/30 transition hover:bg-[#b71102]">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                        Tambah blog
                    </a>
                </div>
            @endauth
        </div>

        <!-- Grid Blog -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-[30px]">

            @forelse($blogs as $blog)

            @auth
                <!-- TAMPILAN ADMIN -->
                <article class="relative mx-auto flex h-[354px] w-full max-w-[374px] flex-col overflow-hidden rounded-3xl border-2 border-gray-300 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.12),0_4px_12px_rgba(0,0,0,0.08)]">
                    <div class="mb-[17px] h-[225px] w-full shrink-0 overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/' . $blog->url) }}" alt="{{ $blog->judul }}" class="h-full w-full object-cover">
                    </div>
                    <div class="flex w-full flex-1 flex-col justify-between bg-white px-4 pb-3">
                        <div>
                            <div class="mb-1 flex items-center justify-between font-poppins text-[12px] font-semibold uppercase tracking-wider text-[#D21502]">
                                <span>BLOG</span>
                                <span>{{ $blog->created_at->format('d M Y') }}</span>
                            </div>
                            <h2 class="line-clamp-1 font-poppins text-[18px] font-semibold leading-snug text-gray-900">
                                {{ $blog->judul }}
                            </h2>
                        </div>
                        <div class="mt-2 flex items-center justify-end gap-2 border-t border-gray-100 pt-2">
                            <a href="{{ route('blogs.edit', $blog) }}" class="inline-flex items-center gap-1 rounded-md bg-amber-500 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-amber-600">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            <form action="{{ route('blogs.destroy', $blog) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus blog ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1 rounded-md bg-red-600 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-red-700">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @else
                <!-- TAMPILAN USER / GUEST -->
                <article class="group relative mx-auto flex h-[354px] w-full max-w-[374px] flex-col justify-end overflow-hidden rounded-3xl border-2 border-gray-300 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.12),0_4px_12px_rgba(0,0,0,0.08)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_25px_60px_rgba(0,0,0,0.18),0_6px_16px_rgba(0,0,0,0.1)]">
                    <div class="absolute inset-0 z-10 h-full w-full overflow-hidden bg-gray-100">
                        <img src="{{ asset('storage/' . $blog->url) }}" alt="{{ $blog->judul }}" class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                    </div>
                    <div class="relative z-20 flex h-[112px] w-full shrink-0 flex-col justify-between bg-white px-4 pb-3 pt-3 transition-transform duration-500 ease-out group-hover:translate-y-[112px]">
                        <div>
                            <div class="mb-1 flex items-center justify-between font-poppins text-[12px] font-semibold uppercase tracking-wider text-[#D21502]">
                                <span>BLOG</span>
                                <span>{{ $blog->created_at->format('d M Y') }}</span>
                            </div>
                            <h2 class="line-clamp-1 font-poppins text-[18px] font-semibold leading-snug text-gray-900">
                                {{ $blog->judul }}
                            </h2>
                        </div>
                    </div>
                    <div class="absolute inset-0 z-30 flex translate-y-full flex-col justify-between bg-[#384354]/75 p-6 transition-transform duration-300 ease-in-out group-focus-within:translate-y-0 group-hover:translate-y-0">
                        <div class="-translate-y-4 transform transition-transform duration-300 ease-in-out group-focus-within:translate-y-0 group-hover:translate-y-0">
                            <span class="mb-1 block font-poppins text-[12px] font-semibold uppercase tracking-wider text-[#D21502]">
                                BLOG • {{ $blog->created_at->format('d M Y') }}
                            </span>
                            <h3 class="mb-2 line-clamp-2 font-poppins text-[18px] font-bold leading-snug text-white sm:text-[20px]">
                                {{ $blog->judul }}
                            </h3>
                            <p class="line-clamp-3 font-hanken text-[13px] leading-relaxed text-gray-200">
                                {{ $blog->highlight ?? $blog->deskripsi }}
                            </p>
                        </div>
                        <div class="flex justify-center">
                            <a href="{{ route('blogs.show', $blog->id) }}" class="inline-flex h-[46px] w-full max-w-[324px] items-center justify-center gap-2 rounded-full border-2 border-white font-poppins text-[14px] font-semibold text-white transition-all duration-200 hover:bg-white hover:text-[#384354]">
                                Read more <i class="fa-solid fa-arrow-right text-[12px]"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endauth

            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center shadow-sm">
                    <i class="fa-solid fa-newspaper text-2xl text-gray-300"></i>
                    <h2 class="mt-4 text-lg font-bold text-[#2D3748]">Belum ada blog</h2>
                    <p class="mt-2 text-sm text-gray-500">Artikel dan berita yang ditambahkan akan muncul di sini.</p>
                </div>
            @endforelse

        </div>

        <!-- Pagination -->
        @if ($blogs->hasPages())
            <nav class="mt-12 flex items-center justify-center gap-2" aria-label="Blogs pagination">
                @if ($blogs->onFirstPage())
                    <span class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-400">Previous</span>
                @else
                    <a href="{{ $blogs->previousPageUrl() }}" class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-200">Previous</a>
                @endif

                @for ($page = 1; $page <= $blogs->lastPage(); $page++)
                    @if ($page === $blogs->currentPage())
                        <span class="h-8 min-w-8 rounded-md bg-[#2D3748] px-2 py-2 text-center text-xs font-bold text-white" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $blogs->url($page) }}" class="h-8 min-w-8 rounded-md bg-gray-100 px-2 py-2 text-center text-xs font-bold text-gray-600 transition hover:bg-gray-200">{{ $page }}</a>
                    @endif
                @endfor

                @if ($blogs->hasMorePages())
                    <a href="{{ $blogs->nextPageUrl() }}" class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-200">Next</a>
                @else
                    <span class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-400">Next</span>
                @endif
            </nav>
        @endif

    </div>
</section>
@endsection