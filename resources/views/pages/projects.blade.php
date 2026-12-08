@extends('layouts.app')

@section('title', 'MREC - Projects')

@section('content')
<!-- Hero Section -->
<section class="relative w-full overflow-hidden bg-[#FBFBFC] pb-6 pt-16 sm:pt-20">

    <!-- Wrapper Foto LatarBelakang.png -->
    <div class="relative mx-auto flex min-h-[220px] w-full max-w-[1280px] items-center overflow-hidden px-5 py-10 sm:min-h-[250px] sm:px-8 lg:h-[274px] lg:px-[68px]">

        <!-- Gambar Latar Belakang -->
        <img src="{{ asset('asset/images/LatarBelakang.png') }}"
             alt="Latar Belakang Hero"
             class="pointer-events-none absolute inset-0 z-0 h-full w-full object-cover object-bottom">

        <!-- Sisi Kiri: Teks & Judul -->
        <div class="relative z-20 max-w-[480px] text-left">
            <p class="mb-1 font-poppins text-xs font-bold uppercase tracking-[0.28em] text-[#D21502]">
                MREC portfolio
            </p>
            <h1 class="mb-2 font-sora text-4xl font-bold leading-none text-[#D21502] sm:text-[52px] lg:text-[64px]">
                Our Projects
            </h1>
            <p class="font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-[16px]">
                Take a closer look at the ideas and solutions we've brought to life through our projects.
            </p>
        </div>

        <!-- Sisi Kanan: Foto ProjectHero.png -->
        <div class="pointer-events-none absolute bottom-0 right-[55px] z-30 hidden lg:block">
            <img src="{{ asset('asset/images/projects/ProjectHero.png') }}"
                 alt="Project Hero (HP & Laptop)"
                 class="block h-[204.63px] w-[495px] object-contain object-bottom drop-shadow-xl">
        </div>

    </div>

    <!-- Category Filters & Add Project Button -->
    <div class="relative mx-auto mt-8 flex w-full max-w-[1280px] flex-col items-center justify-center px-5 sm:mt-11 sm:px-8 md:flex-row lg:px-12">

        <!-- Kategori di Tengah -->
        <div class="flex w-full max-w-[470px] flex-wrap items-center justify-center gap-1 rounded-2xl bg-[#384354] p-1.5 sm:flex-nowrap sm:justify-between sm:rounded-full">
            <a href="{{ route('projects.index') }}"
                class="flex items-center justify-center whitespace-nowrap rounded-full px-3 py-1 font-poppins text-xs font-semibold tracking-wide transition-all duration-200 sm:text-[13px] {{ $selectedCategory === null ? 'bg-white text-[#384354] shadow-sm' : 'text-white hover:bg-white hover:text-[#384354]' }}">
                ALL
            </a>
            @foreach ($categories as $category)
                <a href="{{ route('projects.index', ['category' => $category]) }}"
                    class="flex items-center justify-center whitespace-nowrap rounded-full px-3 py-1 font-poppins text-xs font-semibold uppercase tracking-wide transition-all duration-200 sm:text-[13px] {{ $selectedCategory === $category ? 'bg-white text-[#384354] shadow-sm' : 'text-white hover:bg-white hover:text-[#384354]' }}">
                    {{ $category }}
                </a>
            @endforeach
        </div>

        <!-- Add Project (Hanya tampil untuk Admin) -->
        @auth
            <div class="mt-4 md:absolute md:right-12 md:mt-0">
                <a href="{{ route('projects.create') }}" class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-[#D21502] px-3 py-1.5 text-[11px] font-semibold text-white shadow-sm shadow-[#D21502]/30 transition hover:bg-[#b71102]">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    Add project
                </a>
            </div>
        @endauth
    </div>
</section>

<!-- Projects Grid -->
<section class="bg-[#F7F9FB] pb-16 pt-6">
    <div class="mx-auto w-full max-w-[1280px] px-5 sm:px-8 lg:px-12">

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 lg:gap-[30px]">

            @forelse ($projects as $project)

                @auth
                    <!-- ================= TAMPILAN CARD ADMIN (TANPA OVERLAY) ================= -->
                    <article class="relative mx-auto flex h-[354px] w-full max-w-[374px] flex-col overflow-hidden rounded-3xl border-2 border-gray-300 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.12),0_4px_12px_rgba(0,0,0,0.08)]">

                        <!-- Foto Utama -->
                        <div class="h-[242px] w-full shrink-0 overflow-hidden bg-gray-100">
                            <img src="{{ asset('storage/' . $project->url_image_project) }}" alt="{{ $project->project_name }}" class="h-full w-full object-cover">
                        </div>

                        <!-- Kotak Teks Bawah & Tombol Edit/Delete -->
                        <div class="flex h-[110px] w-full shrink-0 flex-col justify-between bg-white px-4 pb-3 pt-3">
                            <div>
                                <span class="mb-2 block font-poppins text-[13px] font-semibold uppercase tracking-wider text-[#D21502] sm:text-[14px]">
                                    {{ $project->category_project }}
                                </span>
                                <h2 class="line-clamp-1 font-poppins text-[18px] font-semibold leading-snug text-gray-900 sm:text-[20px]">
                                    {{ $project->project_name }}
                                </h2>
                            </div>

                            <div class="flex items-center justify-end gap-2 border-t border-gray-100 pt-2">
                                <!-- Tombol Edit -->
                                <a href="{{ route('projects.edit', $project->id) }}" class="inline-flex items-center gap-1 rounded-md bg-amber-500 px-2.5 py-1 text-[11px] font-semibold text-white transition hover:bg-amber-600">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </a>

                                <!-- Tombol Delete -->
                                <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus project ini?');">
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
                    <!-- ================= TAMPILAN CARD USER/GUEST (DENGAN HOVER OVERLAY) ================= -->
                    <article class="group relative mx-auto flex h-[354px] w-full max-w-[374px] flex-col justify-end overflow-hidden rounded-3xl border-2 border-gray-300 bg-white shadow-[0_20px_50px_rgba(0,0,0,0.12),0_4px_12px_rgba(0,0,0,0.08)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_25px_60px_rgba(0,0,0,0.18),0_6px_16px_rgba(0,0,0,0.1)]">

                        <!-- 1. FOTO UTAMA -->
                        <div class="absolute inset-0 z-10 h-full w-full overflow-hidden bg-gray-100">
                            <img src="{{ asset('storage/' . $project->url_image_project) }}" alt="{{ $project->project_name }}" class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-110">
                        </div>

                        <!-- 2. KOTAK TEKS PUTIH BAWAH -->
                        <div class="relative z-20 flex h-[110px] w-full shrink-0 flex-col justify-between bg-white px-4 pb-3 pt-3 transition-transform duration-500 ease-out group-hover:translate-y-[110px]">
                            <div>
                                <span class="mb-2 block font-poppins text-[13px] font-semibold uppercase tracking-wider text-[#D21502] sm:text-[14px]">
                                    {{ $project->category_project }}
                                </span>
                                <h2 class="line-clamp-1 font-poppins text-[18px] font-semibold leading-snug text-gray-900 sm:text-[20px]">
                                    {{ $project->project_name }}
                                </h2>
                            </div>
                        </div>

                        <!-- 3. SLIDE TRANSPARAN OVERLAY -->
                        <div class="absolute inset-0 z-30 flex translate-y-full flex-col justify-between bg-[#384354]/75 p-6 transition-transform duration-300 ease-in-out group-focus-within:translate-y-0 group-hover:translate-y-0">

                            <div class="-translate-y-4 transform transition-transform duration-300 ease-in-out group-focus-within:translate-y-0 group-hover:translate-y-0">
                                <span class="mb-1 block font-poppins text-[12px] font-semibold uppercase tracking-wider text-[#D21502]">
                                    {{ $project->category_project }}
                                </span>
                                <h3 class="mb-3 line-clamp-2 font-poppins text-[20px] font-bold leading-snug text-white sm:text-[22px]">
                                    {{ $project->project_name }}
                                </h3>
                                <p class="line-clamp-4 font-hanken text-[14px] leading-relaxed text-gray-200">
                                    {{ $project->description ?? 'Discover innovative solutions and creative design brought to life through this project.' }}
                                </p>
                            </div>

                            <!-- Tombol Read More -->
                            <div class="flex justify-center">
                                <a href="{{ route('projects.show', $project->id) }}" class="inline-flex h-[46px] w-full max-w-[324px] items-center justify-center gap-2 rounded-full border-2 border-white font-poppins text-[14px] font-semibold text-white transition-all duration-200 hover:bg-white hover:text-[#384354]">
                                    Read more <i class="fa-solid fa-arrow-right text-[12px]"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                @endauth

            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center shadow-sm">
                    <i class="fa-solid fa-cube text-2xl text-gray-300"></i>
                    <h2 class="mt-4 text-lg font-bold text-[#2D3748]">No projects yet</h2>
                    <p class="mt-2 text-sm text-gray-500">Project yang ditambahkan akan muncul di sini.</p>
                </div>
            @endforelse

        </div>

        <!-- Pagination -->
        @if ($projects->hasPages())
            <nav class="mt-12 flex items-center justify-center gap-2" aria-label="Projects pagination">
                @if ($projects->onFirstPage())
                    <span class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-400">Previous</span>
                @else
                    <a href="{{ $projects->previousPageUrl() }}" class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-200">Previous</a>
                @endif

                @for ($page = 1; $page <= $projects->lastPage(); $page++)
                    @if ($page === $projects->currentPage())
                        <span class="h-8 min-w-8 rounded-md bg-[#2D3748] px-2 py-2 text-center text-xs font-bold text-white" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $projects->url($page) }}" class="h-8 min-w-8 rounded-md bg-gray-100 px-2 py-2 text-center text-xs font-bold text-gray-600 transition hover:bg-gray-200">{{ $page }}</a>
                    @endif
                @endfor

                @if ($projects->hasMorePages())
                    <a href="{{ $projects->nextPageUrl() }}" class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-200">Next</a>
                @else
                    <span class="rounded-md bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-400">Next</span>
                @endif
            </nav>
        @endif

    </div>
</section>
@endsection