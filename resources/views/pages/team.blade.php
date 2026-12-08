@extends('layouts.app')

@section('title', 'MREC - Our Members')

@section('content')
<!-- SweetAlert2 CDN untuk Pop-up Cantik -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ========================================= -->
<!-- 1. HERO SECTION (ACTIVE MEMBERS) -->
<!-- ========================================= -->
<section class="flex min-h-[55vh] flex-col items-center justify-center bg-[#FBFBFC] px-5 pb-14 pt-28 text-center sm:px-8 sm:pb-20 sm:pt-36 lg:min-h-[calc(100vh-80px)] lg:pb-32 lg:pt-52">
    <div class="mx-auto flex w-full max-w-4xl flex-col items-center">
        <!-- Judul Hero -->
        <h1 class="font-sora text-4xl font-bold leading-none tracking-tight text-[#D21502] sm:text-6xl md:text-[80px]">
            Active Members
        </h1>

        <!-- Garis Pemisah -->
        <div class="my-6 h-px w-full max-w-[600px] bg-[#D21502] sm:my-7"></div>

        <!-- Subtitle Teks 2 Baris -->
        <p class="mx-auto max-w-2xl font-hanken text-[15px] font-normal leading-relaxed text-gray-600 sm:text-[18px]">
            Meet the multidisciplinary team of visionaries, developers, and designers driving the future of spatial computing and the metaverse at MREC.
        </p>

        <!-- FITUR ADMIN -->
        @auth
        <div class="mb-6 mt-5 flex w-full flex-wrap items-center justify-center gap-3 sm:mb-10 sm:gap-5">
            <a href="{{ route('admin.members.create') }}"
               class="flex h-10 min-w-[120px] shrink-0 items-center justify-center gap-2 rounded-xl bg-[#D21502] px-5 font-poppins text-xs font-semibold text-white shadow-sm transition-all hover:bg-[#b01101] sm:min-w-[130px] sm:px-8 sm:text-sm">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Tambah</span>
            </a>

            <a href="{{ route('admin.members.index') }}"
               class="flex h-10 min-w-[120px] shrink-0 items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 font-poppins text-xs font-semibold text-white shadow-sm transition-all hover:bg-black sm:min-w-[130px] sm:px-8 sm:text-sm">
                <i class="fa-solid fa-pen-to-square text-xs"></i>
                <span>Edit</span>
            </a>
        </div>
        @endauth
    </div>
</section>

<!-- ========================================= -->
<!-- 2. MAIN MEMBERS LIST SECTION (ACCORDION) -->
<!-- ========================================= -->
<section class="bg-[#FBFBFC] pb-16">
    <div class="mx-auto max-w-[1280px] space-y-8 px-4 sm:px-6">

        <!-- A. LEADER SECTION -->
        <div class="border-b border-gray-200 pb-6">
            <button onclick="toggleAccordion('leader-content', 'leader-arrow')"
                    class="group mb-2 flex w-full items-center justify-between gap-3 text-left focus:outline-none">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-crown text-lg text-[#D21502] sm:text-xl"></i>
                    <h2 class="font-poppins text-lg font-semibold text-gray-900 transition-colors group-hover:text-[#D21502] sm:text-2xl">Leader</h2>
                </div>
                <i id="leader-arrow" class="fa-solid fa-chevron-down text-lg text-gray-500 transition-transform duration-300"></i>
            </button>
            <div class="mb-6 h-px w-full bg-gradient-to-r from-gray-300 via-gray-200 to-transparent"></div>

            <div id="leader-content">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-8">
                    @forelse($leaders ?? [] as $leader)
                        <div class="flex min-h-[220px] w-full flex-col items-center justify-center rounded-2xl border border-gray-200 bg-white p-5 text-center shadow-sm sm:min-h-[260px] sm:p-6">
                            <img src="{{ asset('storage/' . $leader->image) }}"
                                 alt="{{ $leader->name }}"
                                 class="mb-4 h-28 w-28 shrink-0 rounded-full border border-gray-100 object-cover sm:h-[150px] sm:w-[150px]">
                            <h3 class="font-poppins text-lg font-semibold leading-snug text-gray-900 sm:text-[20px]">{{ $leader->name }}</h3>
                            <p class="mt-2 font-poppins text-sm font-semibold text-[#D21502] sm:text-[16px]">{{ $leader->role }}</p>
                        </div>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-gray-200 bg-white py-8 text-center font-hanken text-sm text-gray-400">
                            Belum ada data Leader yang ditambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- B. PROJECT MANAGEMENT SECTION -->
        <div class="border-b border-gray-200 pb-6">
            <button onclick="toggleAccordion('pm-content', 'pm-arrow')"
                    class="group mb-2 flex w-full items-center justify-between gap-3 text-left focus:outline-none">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-list-check text-lg text-[#D21502] sm:text-xl"></i>
                    <h2 class="font-poppins text-lg font-semibold text-gray-900 transition-colors group-hover:text-[#D21502] sm:text-2xl">Project Management</h2>
                </div>
                <i id="pm-arrow" class="fa-solid fa-chevron-down text-lg text-gray-500 transition-transform duration-300"></i>
            </button>
            <div class="mb-6 h-px w-full bg-gradient-to-r from-gray-300 via-gray-200 to-transparent"></div>

            <div id="pm-content">
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-8">
                    @forelse($projectManagers ?? [] as $pm)
                        <div class="flex min-h-[220px] w-full flex-col items-center justify-center rounded-2xl border border-gray-200 bg-white p-5 text-center shadow-sm sm:min-h-[260px] sm:p-6">
                            <img src="{{ asset('storage/' . $pm->image) }}"
                                 alt="{{ $pm->name }}"
                                 class="mb-4 h-28 w-28 shrink-0 rounded-full border border-gray-100 object-cover sm:h-[150px] sm:w-[150px]">
                            <h3 class="font-poppins text-lg font-semibold leading-snug text-gray-900 sm:text-[20px]">{{ $pm->name }}</h3>
                            <p class="mt-2 font-poppins text-sm font-semibold text-[#D21502] sm:text-[16px]">{{ $pm->role }}</p>
                        </div>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-gray-200 bg-white py-8 text-center font-hanken text-sm text-gray-400">
                            Belum ada data Project Manager yang ditambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- C. LECTURERS SECTION -->
        <div class="border-b border-gray-200 pb-6">
            <button onclick="toggleAccordion('lecturer-content', 'lecturer-arrow')"
                    class="group mb-2 flex w-full items-center justify-between gap-3 text-left focus:outline-none">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-chalkboard-user text-lg text-[#D21502] sm:text-xl"></i>
                    <h2 class="font-poppins text-lg font-semibold text-gray-900 transition-colors group-hover:text-[#D21502] sm:text-2xl">Lecturers</h2>
                </div>
                <i id="lecturer-arrow" class="fa-solid fa-chevron-down text-lg text-gray-500 transition-transform duration-300"></i>
            </button>
            <div class="mb-6 h-px w-full bg-gradient-to-r from-gray-300 via-gray-200 to-transparent"></div>

            <div id="lecturer-content">
                <div class="grid grid-cols-1 gap-4 sm:gap-6 lg:grid-cols-2">
                    @forelse($lecturers ?? [] as $lecturer)
                        <div class="flex min-h-[80px] w-full items-center gap-4 rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-sm sm:px-5">
                            <img src="{{ asset('storage/' . $lecturer->image) }}"
                                 alt="{{ $lecturer->name }}"
                                 class="h-12 w-12 shrink-0 rounded-full border border-gray-200 object-cover">
                            <div class="min-w-0 flex-1 overflow-hidden">
                                <h3 class="truncate font-poppins text-[15px] font-semibold leading-tight text-gray-900 sm:text-[16px]">{{ $lecturer->name }}</h3>
                                <p class="mt-1 truncate font-poppins text-[13px] font-semibold text-[#D21502] sm:text-[14px]">{{ $lecturer->role ?? $lecturer->department }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-gray-200 bg-white py-8 text-center font-hanken text-sm text-gray-400">
                            Belum ada data Lecturer yang ditambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- D. DEVELOPMENT & ENGINEERING SECTION -->
        <div class="border-b border-gray-200 pb-6">
            <button onclick="toggleAccordion('dev-content', 'dev-arrow')"
                    class="group mb-2 flex w-full items-center justify-between gap-3 text-left focus:outline-none">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-code text-lg text-[#D21502] sm:text-xl"></i>
                    <h2 class="font-poppins text-lg font-semibold text-gray-900 transition-colors group-hover:text-[#D21502] sm:text-2xl">Development & Engineering</h2>
                </div>
                <i id="dev-arrow" class="fa-solid fa-chevron-down text-lg text-gray-500 transition-transform duration-300"></i>
            </button>
            <div class="mb-6 h-px w-full bg-gradient-to-r from-gray-300 via-gray-200 to-transparent"></div>

            <div id="dev-content">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    @forelse($developers ?? [] as $dev)
                        <div id="member-card-{{ $dev->id }}" class="group relative flex min-h-[104px] w-full items-center gap-4 overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-sm transition-all duration-300 ease-in-out sm:min-h-[120px] sm:px-5">
                            <img src="{{ asset('storage/' . $dev->image) }}"
                                 alt="{{ $dev->name }}"
                                 class="h-16 w-16 shrink-0 rounded-full border border-gray-100 object-cover sm:h-20 sm:w-20">
                            <div class="min-w-0 flex-1 overflow-hidden">
                                <h3 class="truncate font-poppins text-[15px] font-semibold leading-tight text-gray-900 sm:text-[16px]">{{ $dev->name }}</h3>
                                <p class="mt-1 truncate font-poppins text-[13px] font-semibold text-[#D21502] sm:text-[14px]">{{ $dev->role }}</p>
                            </div>

                            <!-- OVERLAY HOVER ADMIN (AJAX FETCH) -->
                            @auth
                            <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/60 p-2 opacity-0 backdrop-blur-[2px] transition-all duration-300 group-focus-within:opacity-100 group-hover:opacity-100">
                                <button type="button"
                                        onclick="moveToAlumniAjax({{ $dev->id }}, '{{ addslashes($dev->name) }}')"
                                        class="flex h-9 translate-y-2 transform items-center gap-2 rounded-xl bg-amber-500 px-4 font-poppins text-xs font-semibold text-white shadow-md transition-all hover:bg-amber-600 group-focus-within:translate-y-0 group-hover:translate-y-0">
                                    <i class="fa-solid fa-user-graduate"></i>
                                    <span>Move to Alumni</span>
                                </button>
                            </div>
                            @endauth
                        </div>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-gray-200 bg-white py-8 text-center font-hanken text-sm text-gray-400">
                            Belum ada data Developer yang ditambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- E. DESIGN & GENERALIST SECTION -->
        <div class="border-b border-gray-200 pb-6">
            <button onclick="toggleAccordion('design-content', 'design-arrow')"
                    class="group mb-2 flex w-full items-center justify-between gap-3 text-left focus:outline-none">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-palette text-lg text-[#D21502] sm:text-xl"></i>
                    <h2 class="font-poppins text-lg font-semibold text-gray-900 transition-colors group-hover:text-[#D21502] sm:text-2xl">Design & Generalist</h2>
                </div>
                <i id="design-arrow" class="fa-solid fa-chevron-down text-lg text-gray-500 transition-transform duration-300"></i>
            </button>
            <div class="mb-6 h-px w-full bg-gradient-to-r from-gray-300 via-gray-200 to-transparent"></div>

            <div id="design-content">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                    @forelse($designers ?? [] as $des)
                        <div id="member-card-{{ $des->id }}" class="group relative flex min-h-[104px] w-full items-center gap-4 overflow-hidden rounded-2xl border border-gray-200 bg-white px-4 py-3 shadow-sm transition-all duration-300 ease-in-out sm:min-h-[120px] sm:px-5">
                            <img src="{{ asset('storage/' . $des->image) }}"
                                 alt="{{ $des->name }}"
                                 class="h-16 w-16 shrink-0 rounded-full border border-gray-100 object-cover sm:h-20 sm:w-20">
                            <div class="min-w-0 flex-1 overflow-hidden">
                                <h3 class="truncate font-poppins text-[15px] font-semibold leading-tight text-gray-900 sm:text-[16px]">{{ $des->name }}</h3>
                                <p class="mt-1 truncate font-poppins text-[13px] font-semibold text-[#D21502] sm:text-[14px]">{{ $des->role }}</p>
                            </div>

                            <!-- OVERLAY HOVER ADMIN (AJAX FETCH) -->
                            @auth
                            <div class="absolute inset-0 z-10 flex items-center justify-center bg-black/60 p-2 opacity-0 backdrop-blur-[2px] transition-all duration-300 group-focus-within:opacity-100 group-hover:opacity-100">
                                <button type="button"
                                        onclick="moveToAlumniAjax({{ $des->id }}, '{{ addslashes($des->name) }}')"
                                        class="flex h-9 translate-y-2 transform items-center gap-2 rounded-xl bg-amber-500 px-4 font-poppins text-xs font-semibold text-white shadow-md transition-all hover:bg-amber-600 group-focus-within:translate-y-0 group-hover:translate-y-0">
                                    <i class="fa-solid fa-user-graduate"></i>
                                    <span>Move to Alumni</span>
                                </button>
                            </div>
                            @endauth
                        </div>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-gray-200 bg-white py-8 text-center font-hanken text-sm text-gray-400">
                            Belum ada data Designer yang ditambahkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- F. ALUMNI SECTION -->
        <div class="border-b border-gray-200 pb-6">
            <button onclick="toggleAccordion('alumni-content', 'alumni-arrow')"
                    class="group mb-2 flex w-full items-center justify-between gap-3 text-left focus:outline-none">
                <div class="flex items-center gap-3">
                    <i class="fa-solid fa-user-graduate text-lg text-[#D21502] sm:text-xl"></i>
                    <h2 class="font-poppins text-lg font-semibold text-gray-900 transition-colors group-hover:text-[#D21502] sm:text-2xl">Alumni</h2>
                </div>
                <i id="alumni-arrow" class="fa-solid fa-chevron-down text-lg text-gray-500 transition-transform duration-300"></i>
            </button>
            <div class="mb-6 h-px w-full bg-gradient-to-r from-gray-300 via-gray-200 to-transparent"></div>

            <div id="alumni-content">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
                    <div id="alumni-grid" class="grid grid-cols-1 gap-x-6 gap-y-3 sm:grid-cols-2 md:grid-cols-3 md:gap-x-8 md:gap-y-4">
                        @forelse($alumnis ?? [] as $alumni)
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="h-2 w-2 shrink-0 rounded-full bg-[#D21502]"></span>
                                <span class="truncate font-poppins text-base font-semibold leading-snug text-gray-800 sm:text-lg lg:text-[20px]">
                                    {{ is_object($alumni) ? $alumni->name : $alumni }}
                                </span>
                            </div>
                        @empty
                            <div id="alumni-empty-msg" class="col-span-full py-4 text-center font-hanken text-sm text-gray-400">
                                Belum ada data Alumni yang ditambahkan.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ========================================= -->
<!-- 3. MEMBER OF MREC? CARD SECTION -->
<!-- ========================================= -->
<section class="bg-[#FBFBFC] pb-16 sm:pb-20">
    <div class="mx-auto max-w-[1280px] px-4 sm:px-6">
        <div class="relative flex flex-col items-center justify-between overflow-hidden rounded-3xl border border-gray-200 bg-[#FFF5F5] shadow-sm lg:min-h-[460px] lg:flex-row">
            <div class="z-10 flex max-w-[580px] flex-col items-start px-6 py-8 sm:px-12 sm:py-10 lg:px-16">
                <h2 class="font-poppins text-2xl font-semibold leading-tight text-[#D21502] sm:text-4xl lg:text-[48px]">
                    Member of MREC?
                </h2>

                <p class="ml-1 mt-2 flex items-center gap-2 font-hanken text-[15px] font-normal text-gray-700 sm:mt-3 sm:text-[16px]">
                    <span>Scan ID Card Here</span>
                    <i class="fa-solid fa-arrow-down text-[#D21502]"></i>
                </p>

                <a href="https://wa.me/628111434331" target="_blank"
                   class="mt-4 flex h-[44px] w-full shrink-0 items-center justify-center gap-2.5 rounded-lg bg-[#D21502] px-5 font-poppins text-[14px] font-semibold text-white shadow-sm transition-all hover:bg-[#b01101] sm:mt-5 sm:w-auto">
                    <span>Go to Website</span>
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                </a>
            </div>

            <div class="z-10 flex w-full justify-center px-6 pb-8 sm:px-12 sm:pb-10 lg:w-1/2 lg:justify-end lg:py-6 lg:pl-0 lg:pr-16">
                <img src="{{ asset('asset/images/about/Kartu_Nama_Depan.png') }}" alt="Kartu kontak MREC Telkom University"
                     class="block h-auto w-full max-w-[280px] animate-float-card object-contain sm:max-w-[340px] lg:max-w-[400px]" width="340" height="215" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- ========================================= -->
<!-- 4. CALL TO ACTION (CTA) SECTION -->
<!-- ========================================= -->
{{-- CTA and wave are rendered once by components.footer in layouts.app. --}}

<!-- JAVASCRIPT LOGIC ACCORDION & AJAX MOVE TO ALUMNI -->
<script>
    function toggleAccordion(contentId, arrowId) {
        const content = document.getElementById(contentId);
        const arrow = document.getElementById(arrowId);

        content.classList.toggle('hidden');
        arrow.classList.toggle('rotate-180', !content.classList.contains('hidden'));
    }

    function moveToAlumniAjax(memberId, memberName) {
        Swal.fire({
            title: 'Pindahkan ke Alumni?',
            text: `Apakah Anda yakin ingin memindahkan ${memberName} ke daftar Alumni?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#D21502',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Pindahkan!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl font-poppins',
                confirmButton: 'rounded-xl font-semibold',
                cancelButton: 'rounded-xl font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/admin/members/${memberId}/move-to-alumni`, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Gagal memperbarui status member.');
                    }
                    return response.json();
                })
                .then(data => {
                    const cardElement = document.getElementById(`member-card-${memberId}`);
                    if (cardElement) {
                        cardElement.classList.add('opacity-0', 'scale-90');
                        setTimeout(() => {
                            cardElement.remove();
                        }, 300);
                    }

                    const alumniGrid = document.getElementById('alumni-grid');
                    const emptyMsg = document.getElementById('alumni-empty-msg');
                    if (emptyMsg) {
                        emptyMsg.remove();
                    }

                    const newAlumniItem = document.createElement('div');
                    newAlumniItem.className = 'flex min-w-0 items-center gap-3';
                    newAlumniItem.innerHTML = `
                        <span class="h-2 w-2 shrink-0 rounded-full bg-[#D21502]"></span>
                        <span class="truncate font-poppins text-base font-semibold leading-snug text-gray-800 sm:text-lg lg:text-[20px]">
                            ${memberName}
                        </span>
                    `;
                    alumniGrid.appendChild(newAlumniItem);

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil Dipindahkan!',
                        text: `${memberName} telah resmi masuk ke daftar Alumni MREC.`,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        text: error.message || 'Gagal memproses data.',
                        confirmButtonColor: '#D21502'
                    });
                });
            }
        });
    }
</script>
@endsection