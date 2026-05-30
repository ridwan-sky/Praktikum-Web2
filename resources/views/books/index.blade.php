<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('List Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div class="flex justify-end m-4">
                    <x-primary-button tag="a" href="{{ route('book.create') }}">
                        Add Book
                    </x-primary-button>

                    <x-primary-button tag="a" href="{{ route('book.print') }}" target="_blank">
                        Print Book
                    </x-primary-button>

                    <x-primary-button tag="a" href="{{ route('book.export') }}" target="_blank">
                        Export Book
                    </x-primary-button>

                    <x-primary-button
                        x-data=""
                        x-on:click.prevent="$dispatch('open-modal', 'import-book')"
                    >
                        Import Book
                    </x-primary-button>
                        </div>

                    <form method="GET" action="{{ route('book.index') }}" class="flex items-center gap-2 m-4">

                        <input 
                            type="text" 
                            name="search"
                            placeholder="Search Book..."
                            class="border rounded px-3 py-2 w-64"
                        >

                        <x-primary-button>
                            Search
                        </x-primary-button>

                    </form>
                                            

                <x-table>
                    <x-slot name="head">
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>Publisher</th>
                        <th>City</th>
                        <th>Cover</th>
                        <th>Bookshelf</th>
                        <th>Actions</th>
                    </x-slot>

                    <x-slot name="body">
                        @foreach ($books as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->year }}</td>
                                <td>{{ $book->publisher }}</td>
                                <td>{{ $book->city }}</td>

                                <td>
                                    @if($book->cover)
                                        <img src="{{ asset('storage/cover_buku/' . $book->cover) }}"
                                            alt="Cover Buku"
                                            width="100"
                                            class="rounded">
                                    @else
                                        <span>Tidak ada gambar</span>
                                    @endif
                                </td>

                                <td>{{ $book->bookshelf->name }}</td>

                                <td>
                                    <x-primary-button tag="a" href="{{ route('book.edit', $book->id) }}">
                                        Edit
                                    </x-primary-button>

                                    <form action="{{ route('book.destroy', $book->id) }}" method="post" onsubmit="return confirm('Apakah yakin?');">
                                        @csrf
                                        @method('delete')

                                        <x-danger-button type="submit">
                                            Delete
                                        </x-danger-button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </x-slot>
                </x-table>

            </div>
        </div>

        <x-modal name="import-book" focusable maxWidth="xl">
            <form method="post" action="{{ route('book.import') }}" class="p-6" enctype="multipart/form-data">
                @csrf

                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ __('Import Data Buku') }}
                </h2>

                <div class="max-w-xl">
                    <x-input-label for="cover" class="sr-only" value="File Import"/>
                    <x-file-input id="cover" name="file" class="mt-1 block w-full" required/>
                </div>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-primary-button class="ml-3">
                        {{ __('Upload') }}
                    </x-primary-button>
                </div>

            </form>
        </x-modal>

    </div>
</x-app-layout>