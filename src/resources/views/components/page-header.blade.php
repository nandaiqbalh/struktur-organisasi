<div {{ $attributes->merge(['class' => 'flex justify-between items-center mb-6']) }}>
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ $title }}
    </h2>
    @if($actionUrl && $actionText)
        <a href="{{ $actionUrl }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            {{ $actionText }}
        </a>
    @endif
</div>