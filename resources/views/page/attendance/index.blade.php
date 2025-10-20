@extends('layouts.master')
@section('title', 'Manajemen Absensi')

@section('content')
<div class="p-6 mx-auto mt-6 bg-white rounded-lg shadow-xl md:p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-black">Daftar Absensi</h1>
        <a href="{{ route('attendances.create') }}" class="px-5 py-2 font-bold text-white transition duration-300 bg-blue-600 rounded-lg shadow-md hover:bg-pink-700 transform hover:-translate-y-1">
            + Catat Absensi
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
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Jam Masuk</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Jam Pulang</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-left uppercase">Status</th>
                    <th class="px-6 py-3 text-sm font-semibold tracking-wider text-center uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($attendances as $attendance)
                    <tr class="hover:bg-teal-50">
                        <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->employee->nama_lengkap ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($attendance->date)->format('d M Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->check_in_time }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $attendance->check_out_time ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                             @if($attendance->status == 'Hadir')
                                <span class="px-2 py-1 text-xs font-semibold text-green-800 bg-green-200 rounded-full">{{ $attendance->status }}</span>
                            @elseif($attendance->status == 'Sakit')
                                <span class="px-2 py-1 text-xs font-semibold text-yellow-800 bg-yellow-200 rounded-full">{{ $attendance->status }}</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold text-gray-800 bg-gray-200 rounded-full">{{ $attendance->status }}</span>
                            @endif
                        </td>
                        <td class="flex items-center justify-center px-6 py-4 space-x-4 text-sm font-medium whitespace-nowrap">
                            <a href="{{ route('attendances.edit', $attendance->id) }}" class="font-semibold text-amber-600 hover:text-amber-800">Edit</a>
                            <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" onsubmit="return confirm('Anda yakin?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-semibold text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            Belum ada data absensi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $attendances->links() }}
    </div>
</div>
@endsection

