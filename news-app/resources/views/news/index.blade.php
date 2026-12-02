<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Новини</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <a href="{{ route('news.create') }}" class="inline-block px-4 py-2 bg-gray-800 text-white rounded">Додати новину</a>

            @foreach ($news as $item)
                <div class="bg-white p-6 shadow sm:rounded-lg">
                    <a href="{{ route('news.show', $item) }}" class="text-xl font-bold">{{ $item->title }}</a>
                    <p class="text-sm text-gray-500">{{ $item->user->name }}, {{ $item->created_at->format('d.m.Y H:i') }}</p>
                    <p class="mt-2">{{ \Illuminate\Support\Str::limit($item->content, 200) }}</p>
                </div>
            @endforeach

            {{ $news->links() }}
        </div>
    </div>
</x-app-layout>