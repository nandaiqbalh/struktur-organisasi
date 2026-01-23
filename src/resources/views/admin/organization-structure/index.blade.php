<x-admin-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="mb-8">
                <x-page-header title="Organization Structure" />
            </div>

            {{-- Controls --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 mb-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    {{-- Organization Selector --}}
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Select Organization
                        </label>
                        <form method="GET" class="w-full">
                            <select name="organization_id"
                                    onchange="this.form.submit()"
                                    class="w-full sm:w-64 rounded-lg border-gray-300 dark:border-gray-600 
                                           dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 
                                           focus:border-blue-500 transition-colors">
                                <option value="">-- Select Organizations --</option>
                                @foreach ($organizations as $org)
                                    <option value="{{ $org->id }}"
                                        {{ $organizationId == $org->id ? 'selected' : '' }}>
                                        {{ $org->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    {{-- Stats --}}
                    @if ($units->count())
                        <div class="flex items-center space-x-4 text-sm text-gray-600 dark:text-gray-400">
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full bg-blue-500 mr-2"></div>
                                <span>Level 1</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full bg-green-500 mr-2"></div>
                                <span>Level 2</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-3 h-3 rounded-full bg-amber-500 mr-2"></div>
                                <span>Level 3+</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Main Content --}}
            @if ($units->count())
                {{-- Structure Container --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-4 overflow-x-auto">
                    <div class="relative min-w-max">
                        {{-- Structure Tree --}}
                        <div class="flex justify-center py-6 px-4">
                            @foreach ($units as $unit)
                                @include('admin.organization-structure.partials.unit', ['unit' => $unit])
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                {{-- Empty State --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-12 text-center">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" 
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                        No Organizational Structure Found
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        @if($organizationId)
                            The selected organization doesn't have any units defined yet.
                        @else
                            No organizations are available. Please create an organization first.
                        @endif
                    </p>
                    @if(!$organizationId)
                        <a href="{{ route('admin.organizations.create') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 
                                  text-white font-medium rounded-lg transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M12 4v16m8-8H4" />
                            </svg>
                            Create Organization
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>