<main class="py-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-900">{{ __('books.search_title') }}</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- Filters sidebar -->
            <aside class="col-span-1">
                <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md space-y-8">

                    <h4 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-4">
                        {{ __('books.search_filter') }}
                    </h4>

                    {{-- Category --}}
                    <div>
                        <h5 class="font-semibold text-gray-800 mb-3">{{ __('books.filter_categories') }}</h5>
                        <select wire:model.live="current_categorie"
                                class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800
                                       focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
                            <option value="all">{{ __('books.filter_all_cats') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->name }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Type --}}
                    <div>
                        <h5 class="font-semibold text-gray-800 mb-3">{{ __('books.filter_type') }}</h5>
                        <div class="space-y-2">
                            <label class="flex items-center text-gray-600">
                                <input wire:model.live="current_type" value="" type="radio"
                                       class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2">{{ __('books.filter_all_types') }}</span>
                            </label>
                            @foreach ($types as $type)
                                <label class="flex items-center text-gray-600">
                                    <input wire:model.live="current_type" value="{{ $type->name }}" type="radio"
                                           class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2">{{ $type->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Tags --}}
                    <div>
                        <h5 class="font-semibold text-gray-800 mb-3">{{ __('books.filter_tags') }}</h5>
                        <div class="space-y-2">
                            @foreach ($tags as $tag)
                                <label class="flex items-center text-gray-600">
                                    <input wire:model.live="current_tags" value="{{ $tag->name }}" type="checkbox"
                                           class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2">{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                </div>
            </aside>

            <!-- Book list -->
            <div class="col-span-1 lg:col-span-3">

                {{-- Toolbar --}}
                <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                    <span class="text-gray-600">{{ $books->total() }} {{ __('books.search_found') }}</span>
                    <div class="flex items-center gap-2">
                        <span class="text-gray-600 text-sm">{{ __('books.search_sort_by') }}</span>
                        <select wire:model.live="sortBy"
                                class="bg-gray-50 border border-gray-300 rounded-md text-gray-800
                                       focus:ring-blue-500 focus:border-blue-500 text-sm p-2">
                            <option value="none">{{ __('books.sort_none') }}</option>
                            <option value="created_at">{{ __('books.sort_date') }}</option>
                            <option value="prix">{{ __('books.sort_price') }}</option>
                            <option value="designation">{{ __('books.sort_title') }}</option>
                            <option value="auteur">{{ __('books.sort_author') }}</option>
                        </select>
                    </div>
                </div>

                {{-- Book cards --}}
                <div class="space-y-6">
                    @forelse ($books as $book)
                        <div class="bg-white rounded-lg p-4 flex items-center justify-between
                                    border border-gray-200 shadow-sm hover:shadow-lg transition">
                            <div class="flex items-center">
                                <img src="{{ asset('storage/covers/' . $book->cover) }}"
                                     alt="{{ $book->designation }}"
                                     class="w-20 h-auto object-cover rounded-md mr-4">
                                <div>
                                    <a href="{{ route('book.show', $book->id) }}"
                                       class="text-lg font-semibold text-gray-900 hover:text-blue-600">
                                        {{ $book->designation }}
                                    </a>
                                    <ul class="flex flex-wrap gap-x-4 text-sm text-gray-500 mt-1">
                                        <li>{{ $book->categorie }}</li>
                                        <li>{{ $book->type }}</li>
                                        <li>{{ $book->auteur }}</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="text-right">
                                <a href="{{ route('book.show', $book->id) }}"
                                   class="text-blue-600 hover:underline text-sm">
                                    {{ __('books.details_link') }}
                                </a>
                                <span class="block text-lg font-semibold text-gray-900 mt-1">
                                    {{ number_format($book->prix, 2) }} €
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-16 text-gray-400">
                            <p class="text-lg">No books match your filters.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                <div class="mt-12 flex justify-center">
                    {{ $books->links() }}
                </div>

            </div>
        </div>
    </div>
</main>
