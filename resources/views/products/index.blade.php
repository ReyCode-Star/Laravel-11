<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Products - SantriKoding.com</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-stone-50">

    <div class="w-[100%]">
        <div class="">
            <div class="">
                <div class="text-center bg-green-400 text-white p-3 font-bold rounded-lg m-2">
                    <h1>DATA PRODUCT GADGET</h1>
                </div>
                <div class="flex justify-center">
                    <div class="my-5">
                        <a href="{{ route('products.create') }}"
                            class="h-14 flex justify-center bg-green-400 hover:bg-white my-3 p-3 rounded-lg text-white gap-2 items-center font-bold border-2 hover:border-green-400 hover:text-green-400 trasitiion-colors duration-300 ease-in-out">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            ADD NEW PRODUCT
                        </a>
                        <table
                            class="text-center border border-gray-200 shadow-lg rounded-xl w-[900px] bg-white overflow-hidden">
                            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
                                <tr>
                                    <th class="px-4 py-3">Image</th>
                                    <th class="px-4 py-3">Title</th>
                                    <th class="px-4 py-3">Price</th>
                                    <th class="px-4 py-3">Stock</th>
                                    <th class="px-4 py-3 w-[20%]">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr class="border-b hover:bg-gray-50 transition-colors duration-300">
                                        <td class="py-3">
                                            <img src="{{ asset('/storage/products/' . $product->image) }}"
                                                class="rounded-lg shadow w-24 h-24 object-cover mx-auto">
                                        </td>
                                        <td class="py-3 font-medium text-gray-800">{{ $product->title }}</td>
                                        <td class="py-3 text-green-600 font-semibold">
                                            {{ 'Rp ' . number_format($product->price, 2, ',', '.') }}</td>
                                        <td class="py-3">{{ $product->stock }}</td>
                                        <td class="py-3">
                                            <div class="flex justify-center items-center gap-3">
                                                <a href="{{ route('products.show', $product->id) }}"
                                                    class="p-2 text-blue-500 hover:text-blue-700 transition-colors duration-200">
                                                    <!-- Eye Icon -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-6 h-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51
                                                           7.36 4.5 12 4.5c4.638 0 8.573 3.007
                                                           9.963 7.178.07.207.07.431 0 .639C20.577
                                                           16.49 16.64 19.5 12 19.5c-4.638
                                                           0-8.573-3.007-9.963-7.178Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    </svg>
                                                </a>
                                                @if (Auth::user()->role == 'admin')

                                                <a href="{{ route('products.edit', $product->id) }}"
                                                    class="p-2 text-yellow-500 hover:text-yellow-700 transition-colors duration-200">
                                                    <!-- Edit Icon -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                    class="w-6 h-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875
                                                    1.875 0 1 1 2.652 2.652L10.582
                                                    16.07a4.5 4.5 0 0 1-1.897
                                                    1.13L6 18l.8-2.685a4.5
                                                    4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 14v4.75A2.25 2.25 0 0
                                                    1 15.75 21H5.25A2.25 2.25 0
                                                    1 1 3 18.75V8.25A2.25
                                                    2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                            </a>

                                            <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                            action="{{ route('products.destroy', $product->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                            class="p-2 text-red-500 hover:text-red-700 transition-colors duration-200">
                                            <!-- Delete Icon -->
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            class="w-6 h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5
                                            4.5M21 12a9 9 0 1 1-18
                                            0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                    </button>
                                </form>
                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-red-500 font-semibold">Data Products belum
                                            Tersedia.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        //message with sweetalert
        @if (session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @elseif (session('error'))
            Swal.fire({
                icon: "error",
                title: "GAGAL!",
                text: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif
    </script>

</body>

</html>
