@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Breadcrumb & Header --}}
    <x-common.page-breadcrumb
        pageTitle="Tambah Aspirasi"
        subtitle="Laporkan kendala fasilitas yang kamu temukan di lingkungan sekolah."
        :breadcrumbs="[
            ['label' => 'Aspirasi', 'url' => route('student.aspirations.index')],
            ['label' => 'Tambah Aspirasi', 'url' => route('student.aspirations.create')],
        ]"
    />

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 order-2 lg:order-1">
            <x-common.component-card>
                <form action="{{ route('student.aspirations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <x-form.form-elements.input
                        label="Judul"
                        name="title"
                        placeholder="Contoh: Lampu Kelas XI PPLG 1 Mati"
                    />

                    <x-form.form-elements.text-area-inputs
                        label="Deskripsi Lengkap"
                        name="description"
                        placeholder="Jelaskan detail kendala, lokasi spesifik, dan dampaknya..."
                    />

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-form.form-elements.select-inputs
                            label="Kategori Fasilitas"
                            name="category_id"
                            :options="$categories"
                            id_field="id"
                            label_field="name"
                        />

                        {{-- Kamu bisa tambah input lokasi jika ada --}}
                        <x-form.form-elements.input
                            label="Lokasi Spesifik"
                            name="location"
                            placeholder="Contoh: Lab Komputer 2"
                        />
                    </div>

                    <x-form.form-elements.image-inputs
                        label="Bukti Foto"
                        name="proof"
                    />

                    <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                            Kirim Aspirasi
                        </button>
                    </div>
                </form>
            </x-common.component-card>
        </div>

        {{-- KOLOM KANAN: TIPS & PANDUAN (1/3) --}}
        <div class="lg:col-span-1 order-1 lg:order-2">
            <div class="sticky top-8 space-y-6">

                {{-- Card Utama Tips --}}
                <div class="relative overflow-hidden p-6 rounded-2xl bg-brand-500 text-white shadow-xl border border-brand-400">
                    {{-- Dekorasi Background --}}
                    <div class="absolute -right-4 -top-4 opacity-10">
                        <svg width="120" height="120" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L1 21h22L12 2zm0 3.45l8.15 14.1H3.85L12 5.45zM11 16h2v2h-2v-2zm0-7h2v5h-2V9z"/></svg>
                    </div>

                    <div class="relative">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="p-2 bg-white/20 rounded-lg backdrop-blur-sm">
                                <svg class="size-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                            <h3 class="text-lg font-bold tracking-tight">Tips Melapor</h3>
                        </div>

                        <div class="space-y-5">
                            {{-- Step 1 --}}
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 size-8 flex items-center justify-center rounded-full bg-brand-400 font-bold text-sm border border-brand-300/50">1</div>
                                <div>
                                    <h4 class="font-semibold text-sm">Gunakan Judul Jelas</h4>
                                    <p class="text-sm text-brand-50 mt-1 leading-relaxed opacity-90">Sebutkan objek dan lokasinya secara singkat agar mudah diidentifikasi.</p>
                                </div>
                            </div>

                            {{-- Step 2 --}}
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 size-8 flex items-center justify-center rounded-full bg-brand-400 font-bold text-sm border border-brand-300/50">2</div>
                                <div>
                                    <h4 class="font-semibold text-sm">Deskripsi Mendetail</h4>
                                    <p class="text-sm text-brand-50 mt-1 leading-relaxed opacity-90">Ceritakan kronologi atau detail kerusakan agar teknisi paham alat apa yang harus dibawa.</p>
                                </div>
                            </div>

                            {{-- Step 3 --}}
                            <div class="flex gap-4">
                                <div class="flex-shrink-0 size-8 flex items-center justify-center rounded-full bg-brand-400 font-bold text-sm border border-brand-300/50">3</div>
                                <div>
                                    <h4 class="font-semibold text-sm">Lampirkan Foto Nyata</h4>
                                    <p class="text-sm text-brand-50 mt-1 leading-relaxed opacity-90">Satu foto kerusakan lebih berharga daripada seribu kata penjelasan.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-5 border-t border-white/10">
                            <p class="text-xs text-brand-100 italic">*Laporanmu akan ditinjau oleh tim Sarpras dalam waktu maksimal 24 jam.</p>
                        </div>
                    </div>
                </div>

                <x-common.component-card>
                    <h4 class="text-sm font-semibold text-gray-900 dark:text-white mb-2">Butuh bantuan mendesak?</h4>
                    <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                        Jika temuan membahayakan (seperti korsleting listrik), segera hubungi petugas keamanan sekolah secara langsung.
                    </p>
                </x-common.component-card>
            </div>
        </div>
    </div>
</div>
@endsection
