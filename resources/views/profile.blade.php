@extends('layouts.app')

@section('title', 'Profile Kasir - Spud House')

@section('page_title', 'Profile Kasir')

@section('content')
    <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-6 max-w-2xl mx-auto">
        
        <div class="flex flex-col items-center">
            <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mb-4 overflow-hidden border-4 border-[#DF3128]">
                <svg class="w-24 h-24 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 mb-2">
                Kasir: {{ $username ?? 'Tamu' }}
            </h1>

            <p class="text-lg text-gray-600 mb-6">
                Staff Operasional (Shift Pagi)
            </p>

            <div class="border-t border-gray-200 w-full mt-4 pt-4">
                <dl class="divide-y divide-gray-200">
                    <div class="py-3 sm:py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">
                            Username Kasir
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $username ?? 'Tidak ada' }}
                        </dd>
                    </div>
                    <div class="py-3 sm:py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">
                            Email
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-json-2">
                            {{ strtolower(str_replace(' ', '.', $username ?? 'tamu')) }}@gmail.com
                        </dd>
                    </div>
                    <div class="py-3 sm:py-4 sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">
                            Status
                        </dt>
                        <dd class="mt-1 text-sm text-green-600 font-semibold sm:mt-0 sm:col-span-2">
                            Aktif
                        </dd>
                    </div>
                </dl>
            </div>

        </div>

    </div>
@endsection

