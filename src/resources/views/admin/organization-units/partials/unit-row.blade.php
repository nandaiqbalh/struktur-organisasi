@php
    // Gunakan warna yang diteruskan dari parent, atau hitung jika tidak ada
    $bgColor = $bgColor ?? getLevelColor($unit->level, $levelColors ?? []);
    $borderColor = $borderColor ?? '';
    $indent = str_repeat('&nbsp;&nbsp;&nbsp;&nbsp;', $levelIndent);
@endphp

<tr class="{{ $bgColor }} {{ $borderColor }} hover:bg-opacity-80 transition-colors duration-200">
    <td class="px-4 py-3 whitespace-nowrap">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                {{-- Indentation untuk hierarki --}}
                <span class="text-gray-400">{!! $indent !!}</span>
                
                {{-- Icon berdasarkan level --}}
                @if($unit->level == 1)
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                @else
                    <svg class="w-4 h-4 text-gray-400 dark:text-gray-500 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                @endif
            </div>
            <div class="ml-1">
                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ $unit->name }}
                </div>
            </div>
        </div>
    </td>
    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
        {{ $unit->parent ? $unit->parent->name : '—' }}
    </td>
    <td class="px-4 py-3 whitespace-nowrap">
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
            @php
                // Warna badge berdasarkan level (sama dengan warna background)
                $colorIndex = ($unit->level - 1) % count($levelColors ?? []);
                switch($colorIndex) {
                    case 0: echo 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300'; break;
                    case 1: echo 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300'; break;
                    case 2: echo 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300'; break;
                    case 3: echo 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300'; break;
                    case 4: echo 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300'; break;
                    case 5: echo 'bg-pink-100 text-pink-800 dark:bg-pink-900 dark:text-pink-300'; break;
                    case 6: echo 'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-300'; break;
                    case 7: echo 'bg-teal-100 text-teal-800 dark:bg-teal-900 dark:text-teal-300'; break;
                    case 8: echo 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-300'; break;
                    case 9: echo 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900 dark:text-cyan-300'; break;
                    default: echo 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300';
                }
            @endphp">
            Level {{ $unit->level }}
        </span>
    </td>
    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium">
        <div class="flex space-x-2">
            <a href="{{ route('admin.organization-units.edit', $unit) }}"
               class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </a>
            <button x-on:click="unitToDelete = '{{ $unit->id }}'; $dispatch('open-modal', {id: 'delete-unit'})"
                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
            </button>
        </div>
    </td>
</tr>

{{-- Recursively include children --}}
@foreach ($unit->children as $child)
    @include('admin.organization-units.partials.unit-row', [
        'unit' => $child,
        'levelIndent' => $levelIndent + 1,
        'bgColor' => getLevelColor($child->level, $levelColors ?? []),
        'borderColor' => '',
        'levelColors' => $levelColors ?? []
    ])
@endforeach