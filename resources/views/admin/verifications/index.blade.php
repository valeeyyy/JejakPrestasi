@extends('shared.page')

@section('title', 'Verifikasi prestasi')

@section('header')
    <div>
        <h1 class="text-2xl font-bold">Verifikasi prestasi</h1>
        <p class="mt-1 text-sm text-gray-500">Cek bukti lalu setujui, minta revisi, atau tolak. Yang paling lama menunggu tampil paling atas.</p>
    </div>
@endsection

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach (['pending' => ['Menunggu', 'border-amber-400'], 'revision' => ['Revisi', 'border-sky-400'], 'approved' => ['Disetujui', 'border-green-500'], 'rejected' => ['Ditolak', 'border-red-400']] as $key => [$label, $color])
            <a href="{{ route('admin.verifications.index', ['status' => $key]) }}" class="rounded-lg border-l-4 bg-white p-5 shadow-sm hover:bg-gray-50 {{ $color }}">
                <p class="text-sm font-semibold text-gray-500">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold">{{ $counts[$key] ?? 0 }}</p>
            </a>
        @endforeach
    </div>

    <section class="rounded-lg bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-bold text-orange-600">Daftar prestasi</h2>
        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <select name="status" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none max-w-48" onchange="this.form.submit()">
                @foreach (['pending' => 'Menunggu', 'revision' => 'Revisi', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'all' => 'Semua status'] as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari lomba atau nama mahasiswa..." class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none max-w-sm">
            <button class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50" type="submit">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-xs tracking-wide text-gray-500 uppercase">
                        <th class="px-3 py-3">Lomba</th>
                        <th class="px-3 py-3">Tim</th>
                        <th class="px-3 py-3">Tingkat</th>
                        <th class="px-3 py-3">Diajukan</th>
                        <th class="px-3 py-3">Status</th>
                        <th class="px-3 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($achievements as $achievement)
                        <tr class="hover:bg-orange-50/50">
                            <td class="px-3 py-3">
                                <p class="font-semibold">{{ $achievement->competition->name }}</p>
                                <p class="text-xs text-gray-500">{{ $achievement->placements->pluck('name')->join(', ') }}</p>
                            </td>
                            <td class="px-3 py-3">{{ $achievement->students->pluck('user.name')->join(', ') }}</td>
                            <td class="px-3 py-3">{{ $achievement->competition->level->name }}</td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $achievement->created_at->diffForHumans() }}</td>
                            <td class="px-3 py-3">@include('shared.achievement-status', ['status' => $achievement->status])</td>
                            <td class="px-3 py-3 text-right">
                                <a href="{{ route('admin.verifications.show', $achievement) }}" class="font-semibold text-orange-600 hover:underline">{{ $achievement->status === 'pending' ? 'Periksa' : 'Lihat' }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-10 text-center text-gray-500">Tidak ada prestasi dengan status ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $achievements->links() }}</div>
    </section>
@endsection
