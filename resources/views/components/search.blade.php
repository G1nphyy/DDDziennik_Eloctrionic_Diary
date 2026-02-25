@props(['schools' => 0])
<aside class="">
    <form action="" method="get" class="bg-white dark:bg-gray-700 rounded-2xl p-6 shadow-md space-y-4">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">Search @if($schools) Schools @else Users @endif</h2>
        <input
            type="text"
            name="search"
            placeholder=" @if($schools)Search by School name @else{{'Search by School name, name, etc.'}}@endif"
            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-white focus:ring-2 focus:ring-blue-500 focus:outline-none"
        >
        <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-200"
        >
            Search
        </button>
    </form>
</aside>
