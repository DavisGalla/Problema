<x-app-layout>
    <div class="py-6 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 sm:mb-8">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-4 sm:mb-6">Competitions</h1>
                
                <div class="flex flex-col gap-4 sm:gap-6">
                    <div class="flex flex-col sm:flex-row gap-4 sm:items-center">
                        <div class="flex-1">
                            <x-search/>
                        </div>
                        <a href="{{ route('competition.create') }}" class="px-4 py-2 bg-cyan-950 text-white rounded-md hover:bg-gray-700 font-semibold text-center sm:text-left whitespace-nowrap">
                            + Create
                        </a>
                    </div>
                    
                    <form method="GET" action="" class="flex flex-col sm:flex-row gap-3 sm:gap-4 sm:items-center">
                        <label for="sport_id" class="text-white font-semibold text-sm sm:text-base">Filter:</label>
                        <select id="sport_id" name="sport_id" class="rounded px-10 py-2 text-gray-900 flex-1 sm:flex-initial">
                            <option value="">All Sports</option>
                            @foreach(\App\Models\Sport::all() as $sport)
                                <option value="{{ $sport->id }}" {{ request('sport_id') == $sport->id ? 'selected' : '' }}>{{ $sport->name }}</option>
                            @endforeach
                        </select>
                        <div class="flex gap-2">
                            <button type="submit" class="flex-1 sm:flex-initial px-4 py-2 bg-cyan-700 text-white rounded hover:bg-cyan-900 font-medium text-sm sm:text-base">
                                Filter
                            </button>
                            @if(request('sport_id'))
                                <a href="{{ route('competition.index') }}" class="flex-1 sm:flex-initial px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700 font-medium text-sm sm:text-base text-center">
                                    Clear
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>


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

            @if(!empty($competitions))
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($competitions as $competition)
                        <div class="competition-item bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow"
                            data-name="{{ $competition->name }}"
                            data-sport="{{ $competition->sport->name }}"
                            data-address="{{ $competition->adress }}"
                            data-about="{{ $competition->about }}">
                            <div class="p-4 sm:p-6 text-gray-900 dark:text-gray-100 h-full flex flex-col">
                                @if($competition->photo)
                                    <div class="mb-4 -mx-4 sm:-mx-6 -mt-4 sm:-mt-6">
                                        <img src="{{ asset('storage/' . $competition->photo) }}" alt="Competition Photo" class="w-full h-40 sm:h-48 object-cover rounded-t-md sm:rounded-md border border-gray-300 dark:border-gray-700">
                                    </div>
                                @endif
                                
                                <hr class="my-3 sm:my-4">
                                
                                <h2 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 line-clamp-2">{{ $competition->name }}</h2>
                                
                                <div class="flex-1 space-y-2 text-sm sm:text-base mb-4">
                                    <p><strong>Sport:</strong> <span class="text-cyan-600 dark:text-cyan-400">{{ $competition->sport->name }}</span></p>
                                    <p><strong>Location:</strong> {{ Str::limit($competition->adress, 30) }}</p>
                                    <p><strong>Date:</strong> {{ $competition->date }}</p>
                                    <p class="pt-2"><strong class="text-green-600 dark:text-green-400">{{ $competition->users()->count() }}</strong> participants</p>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-2 pt-4 border-t">
                                    <form method="POST" action="{{ route('competition.signup', $competition->id) }}" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full px-3 py-2 bg-cyan-700 text-white text-sm sm:text-base rounded hover:bg-cyan-900 disabled:opacity-50 disabled:cursor-not-allowed transition font-medium" @if(auth()->check() && $competition->users->contains(auth()->user()->id)) disabled @endif>
                                            @if(auth()->check() && $competition->users->contains(auth()->user()->id))
                                                Signed Up
                                            @else
                                                Sign Up
                                            @endif
                                        </button>
                                    </form>
                                    <a href="{{ route('competition.show', $competition->id) }}" class="flex-1 px-3 py-2 bg-cyan-500 text-white text-sm sm:text-base rounded hover:bg-cyan-700 transition font-medium text-center">
                                        Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 sm:p-8 text-gray-900 dark:text-gray-100 text-center">
                        <p class="text-base sm:text-lg mb-4">No competitions yet.</p>
                        <a href="{{ route('competition.create') }}" class="inline-block px-4 sm:px-6 py-2 sm:py-3 bg-cyan-950 text-white rounded-md hover:bg-gray-700 font-semibold transition">
                            Create the first one!
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>