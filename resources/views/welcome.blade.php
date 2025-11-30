<x-main-layout title="Welcome">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Welcome to {{ config('app.name') }}
        </h2>
    </x-slot>

    <p class="mt-6 text-gray-700">
        This page is visible to everyone — logged in or not.
    </p>
    
</x-main-layout>
        