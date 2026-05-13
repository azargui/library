@extends('layouts.app')

@section('title', $book->designation)
@section('content')
    <!-- Main Content -->
    <main class="py-12 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            @if(session('success') || session('error'))
                <x-alerts.alert class="m-b-2" status="{{ session('success') ? 'success' : 'error' }}">
                    {{ session('success') ? session('success') : session('error')}}
                </x-alerts.alert>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Left Content (Book Details) -->
                <div class="lg:col-span-2">

                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md">
                        <div class="md:flex items-start">
                            <div class="flex-shrink-0 mr-6 mb-4 md:mb-0">
                                <img class="w-48 h-auto object-cover rounded-md shadow-lg mx-auto" src={{asset('storage/covers/'.$book->cover )}} alt="Book Cover" onerror="this.src='{{ asset('storage/covers/no_cover.jpg') }}'">
                            </div>
                            <div class="flex-grow">
                                <h3 class="text-3xl font-bold text-gray-900">{{$book->designation}}</h3>
                                <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-2 text-gray-500">
                                    <li>{{$book->auteur}}</li>
                                    <li class="list-disc list-inside">{{ $book->type }}</li>
                                </ul>
                                <div class="mt-6 border-t border-gray-200 pt-6">
                                    <h4 class="text-xl font-semibold text-gray-800">{{ __('books.overview_description') }}</h4>
                                    <p class="mt-4 text-gray-600 leading-relaxed">
                                        {{ $book->description }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Content (Book Overview) -->
                <aside class="col-span-1">
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md">
                        <h4 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-4">{{ __('books.overview_title') }}</h4>
                        <ul class="mt-4 space-y-3 text-gray-600">
                            <li class="flex justify-between"><span>{{ __('books.overview_created') }}</span> <span class="font-medium text-gray-900">{{ explode(" ", $book->created_at)[0] }}</span></li>
                            <li class="flex justify-between"><span>{{ __('books.overview_author') }}</span> <span class="font-medium text-gray-900">{{$book->auteur}}</span></li>
                            <li class="flex justify-between"><span>{{ __('books.overview_publisher') }}</span> <span class="font-medium text-gray-900">{{$book->editeur}}</span></li>
                            <li class="flex justify-between"><span>{{ __('books.overview_category') }}</span> <span class="font-medium text-gray-900">{{$book->categorie}}</span></li>
                            <li class="flex justify-between"><span>{{ __('books.overview_price') }}</span> <span class="font-medium text-gray-900">{{$book->prix}}$</span></li>
                        </ul>
                        <div class="mt-6">
                            <a href="#" class="w-full flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                {{ __('books.buy_btn') }}
                            </a>
                        </div>
                        @auth
                            <div class="mt-2">
                                <form action="{{ route('book.sendBookViaEmail', [$book->id]) }}" method="post">
                                    @csrf
                                    <button class="w-full flex items-center justify-center px-6 py-3 border text-base font-medium rounded-md text-blue">
                                        {{ __('books.send_via_email_btn') }}
                                    </button>
                                </form>
                            </div>
                        @endauth
                    </div>
                </aside>

            </div>
        </div>
    </main>
@endsection
