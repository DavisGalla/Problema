<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-4 sm:mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded flex justify-between items-center gap-4">
                    <span class="text-sm sm:text-base">{{ session('success') }}</span>
                    <button @click="show = false" class="text-green-700 hover:text-green-900 font-bold flex-shrink-0">&times;</button>
                </div>
            @endif

            @if(session('warning'))
                <div x-data="{ show: true }" x-show="show" class="mb-4 sm:mb-6 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded flex justify-between items-center gap-4">
                    <span class="text-sm sm:text-base">{{ session('warning') }}</span>
                    <button @click="show = false" class="text-yellow-700 hover:text-yellow-900 font-bold flex-shrink-0">&times;</button>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <a href="{{ route('competition.index') }}" class="text-cyan-500 hover:underline mb-4 inline-block">&larr; Back to Competitions</a>
                    <h2 class="text-3xl font-bold mb-4">{{ $competition->name }}</h2>
                    @if($competition->photo)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $competition->photo) }}" alt="Competition Photo" class="object-cover rounded-md border border-gray-300 dark:border-gray-700">
                        </div>
                    @endif
                    <p class="mb-2"><strong>Sport:</strong> {{ $competition->sport->name }}</p>
                    <p class="mb-2"><strong>Address:</strong> {{ $competition->adress }}</p>
                    <p class="mb-2"><strong>Date & Time:</strong> {{ $competition->date }}</p>
                    <p class="mb-4"><strong>About:</strong> {{ $competition->about }}</p>
                    <p class="mb-4"><strong>Signed up:</strong> {{ $competition->users()->count() }} people</p>
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1>Competitor list:</h1>
                    @if ($competition->users->isNotEmpty())
                        @foreach ($competition->users as $user)
                            <p>{{ $user->name }}</p>
                            <hr>
                        @endforeach
                        
                                        
                    @else
                        <p>No competitors are yet to sign up </p>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
