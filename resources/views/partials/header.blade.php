<!-- Header -->
<header class="bg-white border-b border-gray-200 shadow-sm">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <a href="/" class="text-gray-800 font-bold text-xl">Bibliothèque</a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <x-nav.nav-link href="{{ route('index') }}" :isPage="request()->is('/')">{{ __('nav.home') }}</x-nav.nav-link>
                        <x-nav.nav-link href="{{ route('book.index') }}" :isPage="request()->is('book')">{{ __('nav.books') }}</x-nav.nav-link>
                        <x-nav.nav-link href="{{ route('about') }}" :isPage="request()->is('about')">{{ __('nav.about') }}</x-nav.nav-link>
                        <x-nav.nav-link href="{{ route('book.search') }}" :isPage="request()->is('search')">{{ __('nav.search') }}</x-nav.nav-link>
                        <x-nav.nav-link href="{{ route('contact') }}" :isPage="request()->is('contact')">{{ __('nav.contact') }}</x-nav.nav-link>
                    </div>
                </div>
            </div>
            <div>
                <a href="{{ route('switchLanguage', 'en') }}" style="font-size:14px;font-weight:500;">{{ __('nav.english') }}</a>
                <a href="{{ route('switchLanguage', 'fr') }}" style="font-size:14px;font-weight:500;">{{ __('nav.french') }}</a>
            </div>
            <div class="hidden md:block">
                @auth
                    @include('layouts.navigation')
                @else
                <div class="ml-4 flex items-center md:ml-6">
                    <a href="{{route('login')}}" class="text-gray-600 hover:bg-gray-100 font-medium rounded-md text-sm px-3 py-2">{{ __('nav.login') }}</a>
                    <a href="{{route('register')}}" class="ml-3 text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-md text-sm px-3 py-2">{{ __('nav.register') }}</a>
                </div>
                @endauth
            </div>
        </div>
    </nav>
</header>
