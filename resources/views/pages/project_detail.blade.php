@extends('layouts.app')

@section('title', $project->project_name . ' - MREC')

@section('content')
<section class="w-full bg-[#FBFBFC] pb-16 pt-24 sm:pb-20 sm:pt-32">
    <div class="mx-auto w-full max-w-[1000px] px-5 sm:px-6">

        <!-- Tombol Kembali -->
        <a href="{{ route('projects.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-gray-600 transition hover:text-[#D21502]">
            <i class="fa-solid fa-arrow-left"></i> Back to Projects
        </a>

        <!-- Kategori & Nama Project -->
        <span class="mb-2 block font-poppins text-[14px] font-semibold uppercase tracking-wider text-[#D21502]">
            {{ $project->category_project }}
        </span>
        <h1 class="mb-6 font-sora text-2xl font-bold leading-tight text-gray-900 sm:mb-8 sm:text-4xl lg:text-[44px]">
            {{ $project->project_name }}
        </h1>

        <!-- Gambar Utama Project -->
        <div class="mx-auto mb-8 aspect-[16/10] w-full max-w-[720px] overflow-hidden rounded-2xl bg-gray-200 shadow-md sm:mb-10 sm:h-[380px] sm:rounded-3xl">
            <img src="{{ asset('storage/' . $project->url_image_project) }}" alt="{{ $project->project_name }}" class="h-full w-full object-cover">
        </div>

        <!-- Grid Layout Bawah: Deskripsi (Kiri) & Info Tahun/Team (Kanan) -->
        <div class="grid grid-cols-1 items-start gap-6 sm:gap-8 lg:grid-cols-[1fr_320px]">

            <!-- Sisi Kiri: Project Overview & Deskripsi -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:rounded-3xl sm:p-8">
                <h3 class="mb-4 font-poppins text-[18px] font-semibold text-gray-900 sm:text-[22px]">
                    Project Overview
                </h3>
                <p class="break-words whitespace-pre-line font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-[16px]">
                    {{ $project->description ?? 'Tidak ada deskripsi detail untuk project ini.' }}
                </p>
            </div>

            <!-- Sisi Kanan: Tahun & Anggota Pembuat -->
            <div class="space-y-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:space-y-6 sm:rounded-3xl sm:p-6">
                <div>
                    <p class="mb-1 font-poppins text-xs font-semibold uppercase tracking-[0.2em] text-gray-400">Release Year</p>
                    <p class="font-poppins text-[18px] font-semibold text-gray-800">
                        {{ $project->year ?? 'N/A' }}
                    </p>
                </div>

                <div class="border-t border-gray-100 pt-4">
                    <p class="mb-1 font-poppins text-xs font-semibold uppercase tracking-[0.2em] text-gray-400">Team Members</p>
                    <p class="font-hanken text-[15px] font-normal leading-relaxed text-gray-700 sm:text-[16px]">
                        {{ $project->team_members ?? 'Tidak ada informasi anggota.' }}
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
@endsection