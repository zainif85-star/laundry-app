@extends('layouts.app')

@section('title', 'Metode Pembayaran')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold">Metode Pembayaran</h1>
        <a href="{{ route('payment-methods.create') }}"
           class="bg-blue-600 text-white text-sm px-3 py-2 rounded hover:bg-blue-700">
            + Metode Baru
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left">Kode</th>
                <th class="px-4 py-2 text-left">Nama</th>
                <th class="px-4 py-2 text-left">Tipe</th>
                <th class="px-4 py-2 text-right">Urutan</th>
                <th class="px-4 py-2 text-center">Status</th>
                <th class="px-4 py-2 text-right">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($methods as $method)
                <tr class="border-t">
                    <td class="px-4 py-2 font-mono text-xs">{{ $method->code }}</td>
                    <td class="px-4 py-2 font-medium">{{ $method->name }}</td>
                    <td class="px-4 py-2">
                        <span class="text-xs px-2 py-1 rounded bg-slate-100">{{ $method->type }}</span>
                    </td>
                    <td class="px-4 py-2 text-right">{{ $method->sort_order }}</td>
                    <td class="px-4 py-2 text-center">
                        @if($method->is_active)
                            <span class="text-green-700 text-xs">Aktif</span>
                        @else
                            <span class="text-red-600 text-xs">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 text-right space-x-2">
                        <a href="{{ route('payment-methods.edit', $method) }}"
                           class="text-blue-600 text-xs hover:underline">Edit</a>
                        <form method="POST" action="{{ route('payment-methods.destroy', $method) }}"
                              class="inline" onsubmit="return confirm('Hapus metode pembayaran ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 text-xs hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $methods->links() }}</div>
</div>
@endsection