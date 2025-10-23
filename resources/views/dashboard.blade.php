@extends('layouts.app')

@section('title', 'Dashboard - Spud House')

@section('page_title')
    Dashboard: <span class="text-[#DF3128]">{{ $username ?? 'Tamu' }}</span>
@endsection


@section('content')
    <div class="rounded-lg p-6">
        
        <h2 class="text-2xl font-bold text-gray-100 mb-4">
            Selamat datang, Kak {{ $username ?? 'Tamu' }}!
        </h2>
        
        <p class="text-gray-100 mb-6">
            Gunakan navigasi di atas untuk mengelola menu, melihat profil, dan melakukan tugas operasional lainnya.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                <h3 class="font-semibold text-[#DF3128]">Pesanan Hari Ini</h3>
                <p class="text-2xl font-bold text-gray-900">82</p>
                <p class="text-sm text-gray-500">(Data Statis)</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                <h3 class="font-semibold text-[#DF3128]"">Menu Tersedia</h3>
                <p class="text-2xl font-bold text-gray-900">5</p>
                <p class="text-sm text-gray-500">(Dari Manajemen Menu)</p>
            </div>
            <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                <h3 class="font-semibold text-[#DF3128]">Status Operasional</h3>
                <p class="text-2xl font-bold text-gray-900">BUKA</p>
                <p class="text-sm text-gray-500">(Semua Sistem Aman)</p>
            </div>
        </div>

    </div>
@endsection

