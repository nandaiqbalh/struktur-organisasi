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
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-gray-200">Admin Panel</h2>
                </div>
                <nav class="mt-6">
                    <a href="{{ route('admin.dashboard') }}" class="block py-2 px-6 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="block py-2 px-6 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('admin.users*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
                        Users
                    </a>
                    <a href="{{ route('admin.roles.index') }}" class="block py-2 px-6 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('admin.roles*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
                        Roles
                    </a>
                    <a href="{{ route('admin.organizations.index') }}" class="block py-2 px-6 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('admin.organizations*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
                        Organization
                    </a>
                    <a href="{{ route('admin.organization-units.index') }}" class="block py-2 px-6 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('admin.organization-units*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
                        Organization Unit
                    <a href="{{ route('admin.students.index') }}" class="block py-2 px-6 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('admin.students*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
                        Students
                    </a>
                    <a href="{{ route('admin.positions.index') }}" class="block py-2 px-6 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 {{ request()->routeIs('admin.positions*') ? 'bg-gray-200 dark:bg-gray-600' : '' }}">
                        Positions
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="flex-1">
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>