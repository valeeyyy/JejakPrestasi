@extends('shared.page')

@section('title', 'Dashboard SA')

@section('header')
    <div>
        <h1 class="text-2xl font-bold">Dashboard SA</h1>
        <p class="mt-1 text-sm text-gray-500">Rekap prestasi yang sudah disetujui{{ $selectedYear ? ' tahun '.$selectedYear : '' }}.</p>
    </div>
    <form action="{{ route('admin.dashboard') }}" method="GET">
        <label for="year" class="mb-1 block text-sm font-medium text-gray-700">Filter tahun</label>
        <select id="year" name="year" class="w-40 rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none" onchange="this.form.submit()">
            <option value="">Semua tahun</option>
            @foreach ($years as $year)
                <option value="{{ $year }}" @selected($year === $selectedYear)>{{ $year }}</option>
            @endforeach
        </select>
    </form>
@endsection

@section('content')
    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <section class="rounded-lg border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-500">Total prestasi</h2>
            <p class="mt-2 text-3xl font-bold">{{ $total }}</p>
        </section>
        <section class="rounded-lg border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-500">Jumlah juara</h2>
            <p class="mt-2 text-3xl font-bold">{{ $winners }}</p>
        </section>
        <section class="rounded-lg border-l-4 border-orange-500 bg-white p-5 shadow-sm">
            <h2 class="text-sm font-semibold text-gray-500">Persentase juara 1</h2>
            <p class="mt-2 text-3xl font-bold">{{ $firstPlacePercentage }}%</p>
        </section>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        @include('admin.dashboard-chart', [
            'id' => 'chart-year',
            'title' => 'Prestasi per tahun',
            'note' => $selectedYear ? 'Tahun '.$selectedYear.' ditandai dengan warna penuh.' : null,
            'counts' => $achievementsPerYear,
            'class' => 'lg:col-span-2',
        ])
        @include('admin.dashboard-chart', [
            'id' => 'chart-level',
            'title' => 'Prestasi per tingkat',
            'note' => null,
            'counts' => $achievementsPerLevel,
            'class' => '',
        ])
        @include('admin.dashboard-chart', [
            'id' => 'chart-faculty',
            'title' => 'Prestasi per fakultas',
            'note' => 'Tim lintas fakultas dihitung di setiap fakultas anggotanya.',
            'counts' => $achievementsPerFaculty,
            'class' => '',
        ])
    </div>

    @push('scripts')
        @vite('resources/js/dashboard.js')
    @endpush
@endsection
