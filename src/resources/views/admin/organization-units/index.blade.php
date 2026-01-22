<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <x-page-header
                title="{{ __('Organization Units Management') }}"
                action-url="{{ route('admin.organization-units.create') }}"
                action-text="Add Organization Unit"
            />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <x-alert type="success" :message="session('success')" />

                    @php
                        // Define 10 warna berbeda untuk level 1-10 (akan looping jika level > 10)
                        $levelColors = [
                            'bg-blue-50 dark:bg-blue-900/20',      // Level 1
                            'bg-green-50 dark:bg-green-900/20',    // Level 2
                            'bg-yellow-50 dark:bg-yellow-900/20',  // Level 3
                            'bg-red-50 dark:bg-red-900/20',        // Level 4
                            'bg-purple-50 dark:bg-purple-900/20',  // Level 5
                            'bg-pink-50 dark:bg-pink-900/20',      // Level 6
                            'bg-indigo-50 dark:bg-indigo-900/20',  // Level 7
                            'bg-teal-50 dark:bg-teal-900/20',      // Level 8
                            'bg-orange-50 dark:bg-orange-900/20',  // Level 9
                            'bg-cyan-50 dark:bg-cyan-900/20',      // Level 10
                        ];
                        
                        // Fungsi helper untuk mendapatkan warna berdasarkan level
                        function getLevelColor($level, $levelColors) {
                            $colorIndex = ($level - 1) % count($levelColors);
                            return $levelColors[$colorIndex];
                        }
                    @endphp

                    <div
                        x-data="{ unitToDelete: null }"
                        @confirmed.window="
                            if ($event.detail.id === 'delete-unit') {
                                $refs.deleteForm.action = '{{ url('admin/organization-units') }}/' + unitToDelete;
                                $refs.deleteForm.submit();
                            }
                        "
                    >

                        @foreach ($organizations as $organization)
                            <div class="mb-10">

                                <h2 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                                    {{ $organization->name }}
                                </h2>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full table-auto border border-gray-200 dark:border-gray-700">
                                        <thead>
                                            <tr class="bg-gray-100 dark:bg-gray-800">
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Unit Name</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Parent Unit</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Level</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                            @forelse ($organization->organizationUnits as $unit)
                                                @php
                                                    $bgColor = getLevelColor($unit->level, $levelColors);
                                                    $borderColor = '';
                                                    
                                                    // Add left border based on level color
                                                    switch (($unit->level - 1) % count($levelColors)) {
                                                        case 0: $borderColor = 'border-l-4 border-l-blue-400 dark:border-l-blue-600'; break;
                                                        case 1: $borderColor = 'border-l-4 border-l-green-400 dark:border-l-green-600'; break;
                                                        case 2: $borderColor = 'border-l-4 border-l-yellow-400 dark:border-l-yellow-600'; break;
                                                        case 3: $borderColor = 'border-l-4 border-l-red-400 dark:border-l-red-600'; break;
                                                        case 4: $borderColor = 'border-l-4 border-l-purple-400 dark:border-l-purple-600'; break;
                                                        case 5: $borderColor = 'border-l-4 border-l-pink-400 dark:border-l-pink-600'; break;
                                                        case 6: $borderColor = 'border-l-4 border-l-indigo-400 dark:border-l-indigo-600'; break;
                                                        case 7: $borderColor = 'border-l-4 border-l-teal-400 dark:border-l-teal-600'; break;
                                                        case 8: $borderColor = 'border-l-4 border-l-orange-400 dark:border-l-orange-600'; break;
                                                        case 9: $borderColor = 'border-l-4 border-l-cyan-400 dark:border-l-cyan-600'; break;
                                                    }
                                                @endphp
                                                
                                                @include('admin.organization-units.partials.unit-row', [
                                                    'unit' => $unit,
                                                    'levelIndent' => 0,
                                                    'bgColor' => $bgColor,
                                                    'borderColor' => $borderColor,
                                                    'levelColors' => $levelColors
                                                ])
                                            @empty
                                                <tr>
                                                    <td colspan="4"
                                                        class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                                                        No units available
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Legend untuk warna level --}}
                                <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                                    <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Level Color Legend:</h3>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($levelColors as $index => $color)
                                            @php
                                                $levelNumber = $index + 1;
                                                $borderColor = '';
                                                $textColor = 'text-gray-700 dark:text-gray-300';
                                                
                                                switch ($index) {
                                                    case 0: $borderColor = 'border-l-blue-400'; $textColor = 'text-blue-700 dark:text-blue-400'; break;
                                                    case 1: $borderColor = 'border-l-green-400'; $textColor = 'text-green-700 dark:text-green-400'; break;
                                                    case 2: $borderColor = 'border-l-yellow-400'; $textColor = 'text-yellow-700 dark:text-yellow-400'; break;
                                                    case 3: $borderColor = 'border-l-red-400'; $textColor = 'text-red-700 dark:text-red-400'; break;
                                                    case 4: $borderColor = 'border-l-purple-400'; $textColor = 'text-purple-700 dark:text-purple-400'; break;
                                                    case 5: $borderColor = 'border-l-pink-400'; $textColor = 'text-pink-700 dark:text-pink-400'; break;
                                                    case 6: $borderColor = 'border-l-indigo-400'; $textColor = 'text-indigo-700 dark:text-indigo-400'; break;
                                                    case 7: $borderColor = 'border-l-teal-400'; $textColor = 'text-teal-700 dark:text-teal-400'; break;
                                                    case 8: $borderColor = 'border-l-orange-400'; $textColor = 'text-orange-700 dark:text-orange-400'; break;
                                                    case 9: $borderColor = 'border-l-cyan-400'; $textColor = 'text-cyan-700 dark:text-cyan-400'; break;
                                                }
                                            @endphp
                                            <div class="flex items-center">
                                                <div class="w-4 h-4 mr-1 rounded {{ $color }} {{ $borderColor }} border-l-4"></div>
                                                <span class="text-xs {{ $textColor }} font-medium">
                                                    Level {{ $levelNumber }}
                                                    @if($levelNumber == 10)
                                                        +
                                                    @endif
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                        Note: Colors loop every 10 levels (Level 11 = Level 1 color, Level 12 = Level 2 color, etc.)
                                    </p>
                                </div>

                            </div>
                        @endforeach

                        {{-- Hidden delete form --}}
                        <form x-ref="deleteForm" method="POST" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-confirm-dialog
        id="delete-unit"
        title="Delete Organization Unit"
        message="Are you sure you want to delete this organization unit?"
        confirm-text="Delete"
        cancel-text="Cancel"
    />
</x-admin-layout>