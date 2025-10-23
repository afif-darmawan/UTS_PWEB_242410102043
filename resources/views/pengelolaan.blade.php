@extends('layouts.app')

@section('title', 'Manajemen Menu - Spud House')

@section('page_title', 'Manajemen Menu')

@section('content')
    <div class="rounded-lg p-6">
        <p class="text-gray-100 mb-6">
            Kelola menu Spud House di sini. Tambah, edit, atau hapus item menu sesuai kebutuhan operasional harian.
        </p>

        <div class="overflow-x-auto rounded-lg shadow border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200 bg-white">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                            ID Menu
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                            Nama Menu
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                            Kategori
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                            Harga (Rp)
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">
                            Stok Harian (pcs)
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    
                    @foreach($items as $item)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $item['id'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $item['nama_menu'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $item['kategori'] }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">
                                {{ number_format($item['harga'], 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold {{ $item['stok'] < 100 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $item['stok'] }}
                            </td>
                        </tr>
                    @endforeach
                    
                </tbody>
            </table>
        </div>

    </div>
@endsection

