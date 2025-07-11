@props(['schools'])
<section class="w-full lg:w-2/3">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">Schools</h1>

    <!-- Schools Grid -->
    <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($schools as $school)
            <li class="user-card bg-white dark:bg-gray-700 rounded-2xl shadow-md hover:shadow-xl transition-shadow duration-300 p-5"
                data-user-token="{{ Crypt::encryptString($school->id) }}">
                <div class="mt-2 text-sm text-gray-600 dark:text-gray-400 relative">
                    <div class="w-full h-full flex items-center justify-center flex-col">
                        <div class="h-full mb-4 mt-6">
                            <div class="w-28 h-28 bg-tonal-a40 rounded-full flex items-center justify-center">
                                    <span
                                        class="text-light-a0 text-lg font-semibold">{{ strtoupper(substr($school->name, 0, 1)) }}</span>
                            </div>
                        </div>
                        <h2 class="text-xl font-semibold text-center text-dark-a0 dark:text-light-a0 mt-7 mb-10 px-5 text-pretty">{{ $school->name }}</h2>
                    </div>
                </div>
            </li>
        @endforeach
        @if( $schools->isEmpty() )
            <h2 class="text-xl text-gray-800 dark:text-gray-300 mb-6">No users found</h2>
        @endif
    </ul>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $schools->links('pagination::tailwind') }}
    </div>
</section>
