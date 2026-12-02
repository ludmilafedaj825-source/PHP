<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $news->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <p class="text-sm text-gray-500">{{ $news->user->name }}, {{ $news->created_at->format('d.m.Y H:i') }}</p>
                <p class="mt-4 whitespace-pre-line">{{ $news->content }}</p>
            </div>

            <div class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                <h3 class="font-bold text-lg">Коментарі ({{ $news->comments->count() }})</h3>

                @foreach ($news->comments as $comment)
                    <div class="border-b pb-2">
                        <p class="text-sm text-gray-500">{{ $comment->user->name }}, {{ $comment->created_at->format('d.m.Y H:i') }}</p>
                        <p>{{ $comment->body }}</p>
                    </div>
                @endforeach

                <form method="POST" action="{{ route('comments.store', $news) }}" class="space-y-2">
                    @csrf
                    <textarea name="body" rows="3" class="w-full border-gray-300 rounded" placeholder="Ваш коментар"></textarea>
                    @error('body') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    <button class="px-4 py-2 bg-gray-800 text-white rounded">Додати коментар</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>