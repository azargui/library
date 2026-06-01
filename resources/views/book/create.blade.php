@extends('layouts.app')

@section('title', __('books.create_title'))
@section('content')
    <!-- Main Content -->
    <main class="py-12 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div>
                <form action="{{ route('book.store')}}" method="post" enctype="multipart/form-data"
                    class="max-w-2xl mx-auto bg-white shadow-lg rounded-2xl p-6 space-y-5">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-lg bg-red-50 border border-red-300 p-4">
                            <p class="text-sm font-semibold text-red-700 mb-1">Please fix the following errors:</p>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li class="text-sm text-red-600">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_designation') }}</label>
                        <input type="text" value="{{ old('designation') }}" name="designation"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>
                    @error('designation')
                        <p class="text-red-600 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_type') }}</label>
                        <input type="text" value="{{ old('type') }}" name="type"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>
                    @error('type')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_author') }}</label>
                        <input type="text" value="{{ old('auteur') }}" name="auteur"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>
                    @error('auteur')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_publisher') }}</label>
                        <input type="text" value="{{ old('editeur') }}" name="editeur"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>
                    @error('editeur')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_category') }}</label>
                        <input type="text" value="{{ old('categorie') }}" name="categorie"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>
                    @error('categorie')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_price') }}</label>
                        <input type="text" value="{{ old('prix') }}" name="prix"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>
                    @error('prix')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_description') }}</label>
                        <input type="text" value="{{ old('description') }}" name="description"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>
                    @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <p>
                        <label for="cover" class="m-2 border rounded p-2 cursor-pointer">{{ __('books.add_cover') }}</label>
                        <img id="preview" alt="Cover Preview" class="block mb-4 mt-4 w-32 h-auto rounded-md shadow-lg hidden">
                        <input type="file" id="cover" style="display: none" name="cover">
                        <script>
                            document.getElementById('cover').addEventListener('change', e => {
                                const file = e.target.files[0];
                                const img = document.getElementById('preview');
                                img.classList.remove('hidden');
                                if (!file) return img.classList.add('hidden');
                                img.src = URL.createObjectURL(file)
                            });
                        </script>
                    </p>
                    @error('cover')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    <button type="submit"
                            class="w-full bg-blue-600 text-white font-semibold py-2
                                rounded-lg hover:bg-blue-700 transition duration-300">
                        {{ __('books.add_btn') }}
                    </button>

                </form>

            </div>
        </div>
    </main>
@endsection
