@extends('layouts.fullscreen-layout')

@section('content')
    <div class="">
        {{--  --}}
        <div class="relative overflow-hidden w-full h-[500px]">
            <img src="{{ asset('images/wikrama-school.jpg') }}" alt="" class="absolute w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/30"></div>
            <div class="relative z-20 flex flex-col items-center justify-center h-full text-secondary space-y-4">
                <h1 class="text-5xl font-semibold">Pengaduan Sarana Sekolah</h1>
                <p class="max-w-md text-lg text-center pb-4">Laporkan kerusakan sarana sekolah dengan cepat dan pantau progres perbaikannya secara real-time.</p>
                <x-ui.button  />
            </div>
        </div>
        
        {{--  --}}
        <div class="text-primary px-6 md:px-16 md:py-20">
            <div class="text-center space-y-2 mb-12">
                <h2 class="text-4xl font-semibold">Ruang Lingkup Pengaduan</h2>
                <p class="text-lg">Fasilitas apa saja yang bisa Anda laporkan?</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <x-ui.cards.solution-card image="https://placehold.co/600x400" title="Fasilitas Kelas" description="Meja rusak, kursi patah, AC/Kipas mati, atau papan tulis rusak." />
                <x-ui.cards.solution-card image="https://placehold.co/600x400" title="Sarana IT" description="Proyektor tidak menyala, koneksi internet kelas, atau PC Laboratorium." />
                <x-ui.cards.solution-card image="https://placehold.co/600x400" title="Infrastruktur Umum" description="Toilet mampet, atap bocor, lampu selasar padam, atau fasilitas olahraga." />
            </div>
        </div>

        {{--  --}}
        <div class="bg-tertiary text-primary px-6 md:px-16 md:py-20">
            <div class="text-center space-y-2 mb-12">
                <h2 class="text-4xl font-semibold">Standar Layanan Sarpras</h2>
                <p class="text-lg">Komitmen kami dalam menjaga kenyamanan lingkungan belajar mengajar.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-ui.cards.service-card title="Laporan Mingguan" description="Rekapitulasi perbaikan yang dilakukan setiap minggu di mading digital." />
                <x-ui.cards.service-card title="Help Desk Siswa" description="Layanan bantuan jika Anda kesulitan dalam mengisi formulir laporan." />
                <x-ui.cards.service-card title="Pemeliharaan Rutin" description="Jadwal pengecekan fasilitas berkala tanpa menunggu ada kerusakan." />
                <x-ui.cards.service-card title="Verifikasi Selesai" description="Pelapor dapat melihat apakah perbaikan sudah dilakukan." />
            </div>
        </div>

        {{--  --}}
        <div class="text-primary">
            <div class="flex items-center justify-between px-6 md:px-16 md:py-20">
                <div class="max-w-md space-y-8">
                    <h2 class="text-4xl font-semibold">Cara Mudah Melaporkan Kerusakan Fasilitas</h2>
                    <x-ui.button text="Lapor Sekarang" bgClass="bg-secondary" textClass="text-secondary" iconBgClass="bg-primary" iconTextClass="text-primary" />
                </div>
                <div class="max-w-xl w-full text-lg ">
                    <ol class="list-decimal list-inside">
                        <li class="border-b border-[#ffe8d9] py-3 tracking-wider">Identifikasi kerusakan dan ambil dokumentasi foto yang jelas.</li>
                        <li class="border-b border-[#ffe8d9] py-3 tracking-wider">Isi formulir pengaduan dengan memilih lokasi ruangan yang tepat</li>
                        <li class="border-b border-[#ffe8d9] py-3 tracking-wider">Isi formulir pengaduan dengan memilih lokasi ruangan yang tepat</li>
                        <li class="py-3 tracking-wider">Pantau perkembangan laporan hingga status berubah menjadi "Selesai".</li>
                    </ol>
                </div>
            </div>
        </div>

        {{--  --}}
        <div class="bg-tertiary text-secondary px-6 md:px-16 md:py-20">
            <div class="bg-secondary md:pl-6 md:py-6 rounded-lg overflow-hidden">
                <div class="flex items-center justify-between">
                    <div class="max-w-lg space-y-8">
                        <h2 class="md:text-4xl font-semibold leading-tight">Wujudkan fasilitas sekolah yang lebih baik bersama kami</h2>
                        <x-ui.button />
                    </div>
                    <div class="flex gap-4 translate-x-12">
                        <img 
                            src="https://placehold.co/600x400"
                            alt="Placeholder"
                            class="w-44 h-56 object-cover rounded-sm"
                        />
                        <img 
                            src="https://placehold.co/600x400"
                            alt="Placeholder"
                            class="w-44 h-56 object-cover rounded-md"
                        />
                        <img 
                            src="https://placehold.co/600x400"
                            alt="Placeholder"
                            class="w-44 h-56 object-cover rounded-md"
                        />
                    </div>
                </div>
            </div>
        </div>
        <x-ui.footer />
    </div>
@endsection