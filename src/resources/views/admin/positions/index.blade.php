<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-page-header
                title="{{ __('Positions Management') }}"
                action-url="{{ route('admin.positions.create') }}"
                action-text="Add New Position"
            />

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <x-alert type="success" :message="session('success')" />

                    <div
                        x-data="{ positionToDelete: null }"
                        @confirmed.window="
                            if ($event.detail.id === 'delete-position') {
                                $refs.deleteForm.action = '{{ url('admin/positions') }}/' + positionToDelete;
                                $refs.deleteForm.submit();
                            }
                        "
                        class="relative"
                    >
                        <table class="min-w-full table-auto">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-gray-700">
                                    <th class="px-4 py-2 text-left">Name</th>
                                    <th class="px-4 py-2 text-left">Type</th>
                                    <th class="px-4 py-2 text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($positions as $position)
                                    <tr class="border-t">
                                        <td class="px-4 py-2">{{ $position->name }}</td>
                                        <td class="px-4 py-2">{{ $position->type }}</td>
                                        <td class="px-4 py-2 flex items-center gap-3">
                                            {{-- Edit --}}
                                            <a href="{{ route('admin.positions.edit', $position) }}"
                                               class="text-blue-600 hover:text-blue-900">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5
                                                             m-1.414-9.414a2 2 0 112.828 2.828
                                                             L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>

                                            {{-- Delete --}}
                                            <button type="button"
                                                x-on:click="positionToDelete = {{ $position->id }}; $dispatch('delete-position')"
                                                class="text-red-600 hover:text-red-900">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862
                                                             a2 2 0 01-1.995-1.858L5 7
                                                             m5 4v6m4-6v6
                                                             m1-10V4a1 1 0 00-1-1h-4
                                                             a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Hidden delete form --}}
                        <form x-ref="deleteForm" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        {{ $positions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-confirm-dialog
        id="delete-position"
        title="Delete Position"
        message="Are you sure you want to delete this position?"
        confirm-text="Delete"
        cancel-text="Cancel"
    />
</x-admin-layout>
