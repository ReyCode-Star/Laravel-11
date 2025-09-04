<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product - SantriKoding.com</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

    <div class="max-w-4xl mx-auto mt-10 mb-10 px-4">
        <div class="bg-white shadow-lg rounded-xl p-6">

            <h2 class="text-2xl font-bold text-gray-800 mb-6">Create Product</h2>

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- IMAGE -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>
                    <input type="file" name="image"
                        class="block w-full text-sm text-gray-700
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-lg file:border-0
                          file:text-sm file:font-semibold
                          file:bg-green-600 file:text-white
                          hover:file:bg-green-700
                          cursor-pointer
                          border rounded-lg bg-gray-50
                          focus:ring focus:ring-green-200
                          @error('image') border-red-500 @enderror">
                    @error('image')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TITLE -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:ring focus:ring-blue-200 @error('title') border-red-500 @enderror">
                    @error('title')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- DESCRIPTION -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="5"
                        class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:ring focus:ring-blue-200 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PRICE & STOCK -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                        <input type="number" name="price" value="{{ old('price') }}"
                            class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:ring focus:ring-blue-200 @error('price') border-red-500 @enderror">
                        @error('price')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                        <input type="number" name="stock" value="{{ old('stock') }}"
                            class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:ring focus:ring-blue-200 @error('stock') border-red-500 @enderror">
                        @error('stock')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- BUTTONS -->
                <div class="flex gap-3">
                    <button type="submit"
                        class="px-5 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700 transition-colors">
                        Save
                    </button>
                    <a href="{{ route('products.index') }}"
                        class="px-5 py-2 bg-gray-300 text-gray-700 rounded-lg shadow hover:bg-gray-400 transition-colors">
                        Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
