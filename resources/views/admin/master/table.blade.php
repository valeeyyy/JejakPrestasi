<div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead>
            <tr class="border-b border-gray-200 text-xs tracking-wide text-gray-500 uppercase">
                @foreach ($columns as $label)
                    <th class="px-3 py-3 font-semibold">{{ $label }}</th>
                @endforeach
                @if ($route)<th class="px-3 py-3 text-right font-semibold">Aksi</th>@endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($items as $item)
                <tr class="hover:bg-orange-50/50">
                    @foreach (array_keys($columns) as $key)
                        @php($value = data_get($item, $key))
                        <td class="px-3 py-3">
                            @if (is_bool($value))
                                <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $value ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $value ? 'Ya' : 'Tidak' }}</span>
                            @else
                                {{ $value ?? '-' }}
                            @endif
                        </td>
                    @endforeach
                    @if ($route)
                        <td class="px-3 py-3 text-right whitespace-nowrap">
                            <a href="{{ route($route.'.edit', $item) }}" class="font-semibold text-orange-600 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route($route.'.destroy', $item) }}" class="ml-3 inline" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="font-semibold text-red-600 hover:underline" type="submit">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="{{ count($columns) + 1 }}" class="px-3 py-10 text-center text-gray-500">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $items->links() }}</div>
