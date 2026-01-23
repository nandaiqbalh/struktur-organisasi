<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
<div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex">

    <!-- Sidebar -->
    <div class="w-64 bg-white dark:bg-gray-800 shadow-lg">
        <div class="p-6">
            <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">
                Admin Panel
            </h2>
        </div>

       <nav class="mt-6">

    <!-- Dashboard -->
    <a href="{{ route('admin.dashboard') }}"
       class="flex items-center gap-3 py-2 px-6 text-gray-700 dark:text-gray-300
       hover:bg-gray-100 dark:hover:bg-gray-700
       {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
        </svg>
        Dashboard
    </a>

    <!-- Students -->
    <a href="{{ route('admin.students.index') }}"
       class="flex items-center gap-3 py-2 px-6 text-gray-700 dark:text-gray-300
       hover:bg-gray-100 dark:hover:bg-gray-700
       {{ request()->routeIs('admin.students*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12a5 5 0 100-10 5 5 0 000 10z"/>
            <path d="M2 22a10 10 0 0120 0H2z"/>
        </svg>
        Students
    </a>

    <!-- Positions -->
    <a href="{{ route('admin.positions.index') }}"
       class="flex items-center gap-3 py-2 px-6 text-gray-700 dark:text-gray-300
       hover:bg-gray-100 dark:hover:bg-gray-700
       {{ request()->routeIs('admin.positions*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M4 4h16v4H4z"/>
            <path d="M4 10h16v10H4z"/>
        </svg>
        Positions
    </a>

    <!-- Organization -->
    <a href="{{ route('admin.organizations.index') }}"
       class="flex items-center gap-3 py-2 px-6 text-gray-700 dark:text-gray-300
       hover:bg-gray-100 dark:hover:bg-gray-700
       {{ request()->routeIs('admin.organizations*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M3 21V3l18 9-18 9z"/>
        </svg>
        Organization
    </a>

    <!-- Organization Unit -->
    <a href="{{ route('admin.organization-units.index') }}"
       class="flex items-center gap-3 py-2 px-6 text-gray-700 dark:text-gray-300
       hover:bg-gray-100 dark:hover:bg-gray-700
       {{ request()->routeIs('admin.organization-units*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>
        </svg>
        Organization Unit
    </a>

    <!-- Membership -->
    <a href="{{ route('admin.memberships.index') }}"
       class="flex items-center gap-3 py-2 px-6 text-gray-700 dark:text-gray-300
       hover:bg-gray-100 dark:hover:bg-gray-700
       {{ request()->routeIs('admin.memberships*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M16 11a4 4 0 10-8 0 4 4 0 008 0z"/>
            <path d="M4 22a8 8 0 0116 0H4z"/>
        </svg>
        Membership
    </a>

    <a href="{{ route('admin.organization-structure.index') }}"
    class="flex items-center gap-3 py-2 px-6 text-gray-700 dark:text-gray-300
    hover:bg-gray-100 dark:hover:bg-gray-700
    {{ request()->routeIs('admin.organization-structure') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">

        <!-- Icon: Structure / Hierarchy -->
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M4 3h6v4H4V3zm10 0h6v4h-6V3zM9 10h6v4H9v-4zM4 17h6v4H4v-4zm10 0h6v4h-6v-4z"/>
        </svg>

        Struktur Organisasi
    </a>


    <!-- System -->
    <div class="mt-4 px-6 text-xs uppercase tracking-wider text-gray-500">
        System
    </div>

    <!-- Roles -->
    <a href="{{ route('admin.roles.index') }}"
       class="flex items-center gap-3 py-2 pl-10 pr-6 text-gray-700 dark:text-gray-300
       hover:bg-gray-100 dark:hover:bg-gray-700
       {{ request()->routeIs('admin.roles*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2l8 4v6c0 5-3.4 9.7-8 10-4.6-.3-8-5-8-10V6l8-4z"/>
        </svg>
        Roles
    </a>

    <!-- Users -->
    <a href="{{ route('admin.users.index') }}"
       class="flex items-center gap-3 py-2 pl-10 pr-6 text-gray-700 dark:text-gray-300
       hover:bg-gray-100 dark:hover:bg-gray-700
       {{ request()->routeIs('admin.users*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 12a5 5 0 100-10 5 5 0 000 10z"/>
            <path d="M2 22a10 10 0 0120 0H2z"/>
        </svg>
        Users
    </a>

</nav>

    </div>

    <!-- Main Content -->
    <div class="flex-1">
        @include('layouts.navigation')

        @isset($header)
            <header class="shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main>
            {{ $slot }}
        </main>
    </div>

</div>
</body>
</html>
