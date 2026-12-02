<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Нова новина</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('news.store') }}" class="bg-white p-6 shadow sm:rounded-lg space-y-4">
                @csrf
                <div>
                    <label class="block font-medium">Заголовок</label>
                    <input type="text" name="title" value="{{ old('title') }}" class="w-full border-gray-300 rounded">
                    @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block font-medium">Текст</label>
                    <textarea name="content" rows="6" class="w-full border-gray-300 rounded">{{ old('content') }}</textarea>
                    @error('content') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </div>
                <button class="px-4 py-2 bg-gray-800 text-white rounded">Зберегти</button>
            </form>
        </div>
    </div>
</x-app-layout>