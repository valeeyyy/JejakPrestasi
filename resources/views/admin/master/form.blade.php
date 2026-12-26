@extends('shared.page')

@section('title', ($item->exists ? 'Ubah ' : 'Tambah ').strtolower($title))

@section('header')
    <h1 class="text-2xl font-bold">{{ ($item->exists ? 'Ubah ' : 'Tambah ').strtolower($title) }}</h1>
    <a href="{{ route($route.'.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">&larr; Kembali</a>
@endsection

@section('content')
    <section class="rounded-lg bg-white p-5 shadow-sm max-w-2xl">
        <h2 class="mb-4 font-bold text-orange-600">{{ $title }}</h2>
        <form method="POST" action="{{ $item->exists ? route($route.'.update', $item) : route($route.'.store') }}" class="space-y-4">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif

            @foreach ($fields as $name => $field)
                @include('shared.field', ['name' => $name, 'value' => $item->{$name}] + $field)
            @endforeach

            <div class="flex gap-2 pt-2">
                <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold bg-orange-600 text-white hover:bg-orange-700">Simpan</button>
                <a href="{{ route($route.'.index') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md px-4 py-2 text-sm font-semibold border border-gray-200 bg-white text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </section>
@endsection
