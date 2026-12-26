@extends('shared.page')

@section('title', $title)

@section('header')
    <div>
        <h1 class="text-2xl font-bold">{{ $title }}</h1>
        <p class="mt-1 text-sm text-gray-500">Data master dipakai sebagai pilihan di form prestasi, filter, dan grafik.</p>
    </div>
    <a href="{{ route($route.'.create') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700">+ Tambah {{ strtolower($title) }}</a>
@endsection

@section('content')
    @include('admin.master.tabs')

    <section class="rounded-lg bg-white p-5 shadow-sm">
        <h2 class="mb-4 font-bold text-orange-600">{{ 'Daftar '.strtolower($title) }}</h2>
        <form action="{{ route($route.'.index') }}" method="GET" class="mb-4 flex max-w-md gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama..." class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
            <button class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50" type="submit">Cari</button>
        </form>

        @include('admin.master.table')
    </section>
@endsection
