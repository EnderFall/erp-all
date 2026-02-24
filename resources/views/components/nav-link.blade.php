@props(['href', 'active' => false, 'icon' => null])
<a href="{{ $href }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition {{ $active ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-100' : 'text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-800' }}">
    @if($icon)
        <x-icon :name="$icon" class="h-4 w-4" />
    @endif
    <span>{{ $slot }}</span>
</a>
