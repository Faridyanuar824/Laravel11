@extends('layouts.master')
@section('title', 'Manajemen Gaji')

@section('content')
<div class="p-6 mx-auto mt-6 bg-white rounded-lg shadow-xl md:p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-black">Riwayat Gaji Karyawan</h1>
        <a href="{{ route('salaries.create') }}" class="px-5 py-2 font-bold text-white transition duration-300 bg-blue-600 rounded-lg shadow-md hover:bg-teal-700 transform hover:-translate-y-1">
            + Tambah Data Gaji
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 mb-4 text-green-800 bg-green-100 border-l-4 border-green-500" role="alert">
            <p class="font-bold">Sukses!</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200">
            <thead class="text-white bg-blue-600">
                <tr>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Nama Karyawan</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Gaji Pokok</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Bonus</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Potongan</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Total</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-center uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($salaries as $salary)
                    @php
                        $total = ($salary->amount + $salary->bonus) - $salary->deductions;
                    @endphp
                    <tr class="hover:bg-teal-50">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $salary->employee->nama_lengkap ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($salary->pay_date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($salary->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($salary->bonus, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($salary->deductions, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 font-bold whitespace-nowrap">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        <td class="flex items-center justify-center px-6 py-4 space-x-4 text-sm font-medium whitespace-nowrap">
                            <a href="{{ route('salaries.edit', $salary->id) }}" class="font-semibold text-amber-600 hover:text-amber-800">Edit</a>
                            <form action="{{ route('salaries.destroy', $salary->id) }}" method="POST" onsubmit="return confirm('Anda yakin?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            Belum ada data gaji.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $salaries->links() }}
    </div>
</div>
@endsection

