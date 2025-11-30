<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('public/assets/vendor/css/bootstrap/bootstrap.css') }}">
        <link rel="stylesheet" href="{{ asset('public/assets/css/admin-style.css') }}">
        <link rel="stylesheet" href="{{ asset('public/assets/css/content.css') }}">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@iconscout/unicons@4.0.8/css/line.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        @stack('styles')
        <!-- Scripts -->
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="geex-dashboard">
        
        <main class="geex-main-content">
            <div class="geex-sidebar">
                <a href="#" class="geex-sidebar__close">
                    <i class="uil uil-times"></i>
                </a>
                <div class="geex-sidebar__wrapper">
                    <div class="geex-sidebar__header">
                        <a href="index.html" class="geex-sidebar__logo">
                            <img class="logo-lite" src="{{ asset('public/assets/images/logo.png') }}" alt="logo" />
                            <img class="logo-dark" src="{{ asset('public/assets/images/logo.png') }}" alt="logo" />
                        </a>
                    </div>
                    
                    <nav class="geex-sidebar__menu-wrapper">
                    {{-- Pending Orders --}}
                    <li class="geex-sidebar__menu__item {{ request()->routeIs('orders.pendding') ? 'geex-sidebar__menu__item--active' : '' }}">
                        <a href="{{ route('admin.orders.pendding') }}" class="geex-sidebar__menu__link">
                            <i class="fa-solid fa-clock {{ request()->routeIs('orders.pendding') ? 'text-primary' : 'text-secondary' }}"></i>
                            <span>Pending Orders</span>
                        </a>
                    </li>

                    {{-- All Orders --}}
                    <li class="geex-sidebar__menu__item {{ request()->routeIs('orders.*') ? 'geex-sidebar__menu__item--active' : '' }}">
                        <a href="{{ route('admin.orders.index') }}" class="geex-sidebar__menu__link">
                            <i class="fa-solid fa-box {{ request()->routeIs('orders.*') ? 'text-primary' : 'text-secondary' }}"></i>
                            <span>Orders</span>
                        </a>
                    </li>

                    {{-- Users --}}
                    <li class="geex-sidebar__menu__item {{ request()->routeIs('users.*') ? 'geex-sidebar__menu__item--active' : '' }}">
                        <a href="{{ route('admin.users.index') }}" class="geex-sidebar__menu__link">
                            <i class="fa-solid fa-users {{ request()->routeIs('users.*') ? 'text-primary' : 'text-secondary' }}"></i>
                            <span>Users</span>
                        </a>
                    </li>

                    {{-- Delivery Rates --}}
                    <li class="geex-sidebar__menu__item {{ request()->routeIs('delivery_rates.*') ? 'geex-sidebar__menu__item--active' : '' }}">
                        <a href="{{ route('admin.delivery_rates.list') }}" class="geex-sidebar__menu__link">
                            <i class="fa-solid fa-truck-fast {{ request()->routeIs('delivery_rates.*') ? 'text-primary' : 'text-secondary' }}"></i>
                            <span>Delivery Rates</span>
                        </a>
                    </li>

                    {{-- Postal Codes --}}
                    <li class="geex-sidebar__menu__item {{ request()->routeIs('postal_codes.*') ? 'geex-sidebar__menu__item--active' : '' }}">
                        <a href="{{ route('admin.postal_codes.index') }}" class="geex-sidebar__menu__link">
                            <i class="fa-solid fa-map-location-dot {{ request()->routeIs('postal_codes.*') ? 'text-primary' : 'text-secondary' }}"></i>
                            <span>Postal Codes</span>
                        </a>
                    </li>
                </nav>

                </div>
            </div>

            <div class="geex-content">
                {{-- Dynamic Header Slot --}}
                <div class="geex-content__header">
                    @if(isset($header))
                        {{ $header }}
                    @endif

                    <div class="geex-content__header__action">
                        <div class="geex-content__header__action__wrap">
                            <ul class="geex-content__header__quickaction">

                                <li class="geex-content__header__quickaction__item">
                                    <a href="#" class="geex-content__header__quickaction__link">
                                        <img class="user-img" src="{{ asset('public/assets/images/user.webp') }}" alt="user" />
                                    </a>
                                    <div class="geex-content__header__popup geex-content__header__popup--author">
                                        <div class="geex-content__header__popup__header">
                                            <div class="geex-content__header__popup__header__content">
                                                <h3 class="geex-content__header__popup__header__title">Admin</h3>
                                            </div>
                                        </div>

                                        <div class="geex-content__header__popup__content">
                                            <ul class="geex-content__header__popup__items">
                                                <li class="geex-content__header__popup__item">
                                                    <a class="geex-content__header__popup__link" href="{{ route('profile.edit') }}">
                                                        <i class="uil uil-user"></i>
                                                        Profile
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="geex-content__header__popup__footer">
                                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-warning d-flex align-items-center gap-2 px-3 text-dark fw-semibold">
                                                    <i class="fas fa-sign-out-alt"></i>
                                                    <span>Logout</span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{ $slot }}
            </div>

        </main>
        <script src="{{ asset('public/assets/vendor/js/jquery/jquery-3.5.1.min.js') }}"></script>
        <script src="{{ asset('public/assets/vendor/js/jquery/jquery-ui.js') }}"></script>
        <script src="{{ asset('public/assets/vendor/js/bootstrap/bootstrap.min.js') }}"></script>
        <script src="{{ asset('public/assets/js/main.js') }}"></script>
        @stack('scripts')
    </body>
</html>
