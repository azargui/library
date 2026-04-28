@extends('layouts.app')

@section('title', __('books.edit') . ' #' . $book->id)
@section('content')
    <!-- Main Content -->
    <main class="py-12 bg-gray-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div>
                <form action="{{ route('book.update', [$book->id]) }}" method="post" enctype="multipart/form-data"
                    class="max-w-2xl mx-auto bg-white shadow-lg rounded-2xl p-6 space-y-5">

                @if($errors->any())
                    <div>
                        @foreach ($errors->all() as $error)
                            <p class="text-red-600 text-sm mt-1">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                @method('PUT')
                    @csrf()
                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_designation') }}</label>
                        <input type="text" value="{{ old('designation', $book->designation) }}" name="designation"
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
                        <input type="text" value="{{ old('type', $book->type) }}" name="type"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_author') }}</label>
                        <input type="text" value="{{ old('auteur',$book->auteur) }}" name="auteur"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_publisher') }}</label>
                        <input type="text" value="{{ old('editeur', $book->editeur) }}" name="editeur"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_category') }}</label>
                        <input type="text" value="{{ old('categorie',$book->categorie) }}" name="categorie"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_price') }}</label>
                        <input type="text" value="{{ old('prix',$book->prix) }}" name="prix"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>

                    <p class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ __('books.field_description') }}</label>
                        <input type="text" value="{{ old('description', $book->description) }}" name="description"
                            class="rounded-lg border border-gray-300 px-4 py-2
                                    focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </p>
                    <p class="text-center flex flex-col items-center w-max">
                        <label for="cover" class="border rounded p-2 cursor-pointer">{{ __('books.change_photo') }}</label>
                        <img id="preview" alt="cover" src="{{ asset('storage/covers/' . $book->cover) }}" class="block mb-4 mt-4 w-32 h-auto rounded-md shadow-lg">
                        <input type="file" id="cover" style="display: none" name="cover">
                        <script>
                            document.getElementById('cover').addEventListener('change', e => {
                                const file = e.target.files[0];
                                const img = document.getElementById('preview');
                                if (!file) return img.style.display = 'none';
                                img.src = URL.createObjectURL(file)
                            });
                        </script>
                    </p>
                    <button type="submit"
                            class="w-full bg-blue-600 text-white font-semibold py-2
                                rounded-lg hover:bg-blue-700 transition duration-300">
                        {{ __('books.update_btn') }}
                    </button>

                </form>

            </div>
        </div>
    </main>
@endsection
