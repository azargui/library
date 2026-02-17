@extends('layouts.app')

@section('title', 'books')
@section('content')
    <!-- Main Content -->
    <main class="py-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-extrabold text-gray-900">Rechercher un Livre</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

                <!-- Left content (Filters) -->
                <aside class="col-span-1">
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md space-y-8">

                        <h4 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-4">Filtrer les livres</h4>
                        <div>
                            <h5 class="font-semibold text-gray-800 mb-3">Categories</h5>
                            <select name="category" onchange="handleChange('category', this.value)" class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
                                <option value="all">Tout</option>
                                @foreach ($categories as $category)
                                    <option value="{{$category->name}}" {{ request('category') == $category->name ? 'selected' : ''}}>{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <h5 class="font-semibold text-gray-800 mb-3">Type</h5>
                            <div class="space-y-2">
                               @foreach ($types as $type)
                                    <label class="flex items-center text-gray-600">
                                        <input name="tag" onchange="handleChange('tag', this.value)" value="{{ $type->name }}" {{ request('tag') == $type->name ? 'checked' : '' }} type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2">{{ $type->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <h5 class="font-semibold text-gray-800 mb-3">Tags</h5>
                            <div class="space-y-2">
                                @foreach ($tags as $tag)
                                    <label class="flex items-center text-gray-600">
                                        <input name="tag" onchange="handleChange('tag', this.value)" value="{{ $tag->name }}" {{ request('tag') == $type->name ? 'checked' : '' }} type="checkbox" class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-2">{{ $tag->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Right content (Book List) -->
                <div class="col-span-1 lg:col-span-3">
                    <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                        <span class="text-gray-600">{{$books->total()}} Livres trouvé</span>
                        <div class="flex items-center">
                            <span class="text-gray-600 mr-2">Trier par:</span>
                            <select name="sort_by" onchange="handleChange('sort_by', this.value)" class="bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2">
                                <option value="all">None</option>
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date</option>
                                <option value="prix" {{ request('sort_by') == 'prix' ? 'selected' : '' }}>Prix</option>
                                <option value="designation" {{ request('sort_by') == 'designation' ? 'selected' : '' }}>designation</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-6">
                        @foreach($books as $book)
                            <!-- Single Book Item -->
                            <div class="bg-white rounded-lg p-4 flex items-center justify-between border border-gray-200 shadow-sm hover:shadow-lg transition">
                                <div class="flex items-center">
                                    <img src='{{  asset('storage/covers/' . $book->cover) }}' alt="Book Cover" class="w-20 h-auto object-cover rounded-md mr-4">
                                    <div>
                                        <a href="{{ route('book.show',$book->id) }}" class="text-lg font-semibold text-gray-900 hover:text-blue-600">{{$book->designation}}</a>
                                        <ul class="flex flex-wrap gap-x-4 text-sm text-gray-500 mt-1">
                                            <li>Tech</li>
                                            <li>CSS, HTML</li>
                                            <li>{{$book->auteur}}</li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <a href="{{route('book.show', $book->id)}}" class="text-blue-600 hover:underline">Détails</a>
                                    <span class="block text-lg font-semibold text-gray-900 mt-1">{{$book->prix}}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12 flex justify-center">
                        <div class="mt-12">
                            {{ $books->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        function handleChange($key, $value=''){
            const params = new URLSearchParams(window.location.search)
            if($key && $key!==''){
                params.set($key,$value)
            }
            window.location.search = params.toString()
        }
    </script>
@endsection

