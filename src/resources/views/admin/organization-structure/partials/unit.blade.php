@php
    // Warna berdasarkan level
    $colors = [
        1 => [
            'bg' => 'bg-blue-50 dark:bg-blue-900/20',
            'border' => 'border-blue-200 dark:border-blue-700',
            'text' => 'text-blue-800 dark:text-blue-300',
            'accent' => 'bg-blue-500',
            'light' => 'bg-blue-300 dark:bg-blue-600'
        ],
        2 => [
            'bg' => 'bg-green-50 dark:bg-green-900/20',
            'border' => 'border-green-200 dark:border-green-700',
            'text' => 'text-green-800 dark:text-green-300',
            'accent' => 'bg-green-500',
            'light' => 'bg-green-300 dark:bg-green-600'
        ],
        3 => [
            'bg' => 'bg-amber-50 dark:bg-amber-900/20',
            'border' => 'border-amber-200 dark:border-amber-700',
            'text' => 'text-amber-800 dark:text-amber-300',
            'accent' => 'bg-amber-500',
            'light' => 'bg-amber-300 dark:bg-amber-600'
        ],
        4 => [
            'bg' => 'bg-red-50 dark:bg-red-900/20',
            'border' => 'border-red-200 dark:border-red-700',
            'text' => 'text-red-800 dark:text-red-300',
            'accent' => 'bg-red-500',
            'light' => 'bg-red-300 dark:bg-red-600'
        ],
        5 => [
            'bg' => 'bg-purple-50 dark:bg-purple-900/20',
            'border' => 'border-purple-200 dark:border-purple-700',
            'text' => 'text-purple-800 dark:text-purple-300',
            'accent' => 'bg-purple-500',
            'light' => 'bg-purple-300 dark:bg-purple-600'
        ],
        6 => [
            'bg' => 'bg-pink-50 dark:bg-pink-900/20',
            'border' => 'border-pink-200 dark:border-pink-700',
            'text' => 'text-pink-800 dark:text-pink-300',
            'accent' => 'bg-pink-500',
            'light' => 'bg-pink-300 dark:bg-pink-600'
        ],
        7 => [
            'bg' => 'bg-indigo-50 dark:bg-indigo-900/20',
            'border' => 'border-indigo-200 dark:border-indigo-700',
            'text' => 'text-indigo-800 dark:text-indigo-300',
            'accent' => 'bg-indigo-500',
            'light' => 'bg-indigo-300 dark:bg-indigo-600'
        ]
    ];

    // Ambil warna berdasarkan level
    $level = $unit->level;
    $color = $colors[$level] ?? $colors[1];
    
    // Hitung jumlah children untuk menentukan layout
    $childrenCount = $unit->childrenRecursive->count();
    
    // Tentukan lebar container berdasarkan jumlah children
    $containerWidth = $childrenCount > 3 ? 'w-full' : 'w-auto';
@endphp

<div class="flex flex-col items-center relative">
    {{-- CARD --}}
    <div class="{{ $color['bg'] }} {{ $color['border'] }} rounded-lg px-4 py-3 text-center
                w-[220px] shadow-md border hover:shadow-lg transition-shadow duration-300
                mx-2"> {{-- Margin horizontal untuk spacing --}}

        {{-- NAMA UNIT --}}
        <div class="mb-3 pb-2 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-sm font-bold {{ $color['text'] }} truncate">
                {{ $unit->name }}
            </h3>
        </div>

        {{-- DATA ANGGOTA --}}
        <div class="space-y-3">
            @if ($unit->memberships->count() > 0)
                @foreach ($unit->memberships as $member)
                    <div class="text-center">
                        {{-- NAMA MAHASISWA --}}
                        <p class="text-base font-semibold text-gray-900 dark:text-white mb-1 truncate">
                            {{ $member->student->name ?? 'Belum ada anggota' }}
                        </p>
                        
                        {{-- POSISI --}}
                        <div class="flex items-center justify-center mb-1">
                            <div class="w-2 h-2 rounded-full mr-1 {{ $color['accent'] }}"></div>
                            <p class="text-xs font-medium {{ $color['text'] }} truncate">
                                {{ $member->position->name ?? 'Posisi' }}
                            </p>
                        </div>
                        
                        {{-- NIM --}}
                        @if ($member->student->nim ?? false)
                            <p class="text-xs text-gray-600 dark:text-gray-400">
                                {{ $member->student->nim }}
                            </p>
                        @endif
                    </div>
                    
                    @if (!$loop->last)
                        <div class="h-px bg-gray-200 dark:bg-gray-700 mx-4"></div>
                    @endif
                @endforeach
            @else
                {{-- TAMPILAN KOSONG --}}
                <div class="py-4">
                    <svg class="w-8 h-8 mx-auto mb-2 {{ $color['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                              d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    <p class="text-sm {{ $color['text'] }} font-medium">
                        Belum ada anggota
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- GARIS VERTIKAL KE BAWAH --}}
    @if ($childrenCount > 0)
        <div class="w-0.5 h-6 {{ $color['light'] }} mt-2"></div>
    @endif

    {{-- CHILDREN UNITS --}}
    @if ($childrenCount > 0)
        <div class="relative flex justify-center w-full mt-2">
            {{-- GARIS HORIZONTAL UTAMA --}}
            <div class="absolute top-0 w-full h-0.5 {{ $color['light'] }}"></div>

            {{-- CONTAINER UNITS ANAK --}}
            <div class="flex flex-wrap justify-center gap-4 pt-6 relative {{ $containerWidth }}">
                @foreach ($unit->childrenRecursive as $child)
                    <div class="relative flex flex-col items-center">
                        {{-- GARIS VERTIKAL KE ATAS --}}
                        <div class="w-0.5 h-6 {{ $color['light'] }} absolute -top-6"></div>

                        {{-- RECURSIVE INCLUDE --}}
                        @include('admin.organization-structure.partials.unit', ['unit' => $child])
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>