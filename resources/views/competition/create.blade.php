<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h2 class="text-2xl font-bold mb-6">Create Competition</h2>

                    <form method="POST" action="{{ route('competition.store') }}" enctype="multipart/form-data">
                         
                        @csrf

                        {{-- photo --}}
                         <div class="mb-6">
                             <label for="photo" class="block font-medium text-sm mb-2">Poster</label>
                             <input type="file" name="photo" id="photo" accept="image/*"
                                 class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-700">
                             @error('photo')
                                 <span class="text-red-500 text-sm">{{ $message }}</span>
                             @enderror
                         </div>

                        {{-- name --}}
                        <div class="mb-6">
                            <label for="name" class="block font-medium text-sm mb-2">Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-700"
                                required>
                            @error('name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- sport --}}
                        <div class="mb-6">
                            <label for="sport_id" class="block font-medium text-sm mb-2">Sport</label>
                            <select name="sport_id" id="sport_id"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-700"
                                required>
                                <option value="">Select a sport</option>
                                @foreach($sports as $sport)
                                    <option value="{{ $sport->id }}" {{ old('sport_id') == $sport->id ? 'selected' : '' }}>
                                        {{ $sport->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sport_id')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- adress --}}
                        <div class="mb-6">
                            <label for="adress" class="block font-medium text-sm mb-2">Address</label>
                            <input type="text" name="adress" id="adress" value="{{ old('adress') }}"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-700"
                                required>
                            @error('adress')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        {{-- date --}}
                        <div class="mb-6">
                            <label for="date" class="block font-medium text-sm mb-2">Date & Time</label>
                            <input type="datetime-local" name="date" id="date" value="{{ old('date') }}"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-700"
                                required>
                            @error('date')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                       {{-- about --}}
                        <div class="mb-6">
                            <label for="about" class="block font-medium text-sm mb-2">About</label>
                            <textarea name="about" id="about"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-700"
                                rows="4" required>{{ old('about') }}</textarea>
                            @error('about')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        
                        <div class="flex gap-4">
                            <button type="submit" class="px-6 py-2 bg-cyan-950 text-white rounded-md hover:bg-gray-700">
                                Create Competition
                            </button>
                            <a href="{{ route('competition.index') }}" class="px-6 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>