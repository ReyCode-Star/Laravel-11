<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="container mx-auto py-10 px-4">
        <div class="max-w-3xl mx-auto bg-white shadow-md rounded-2xl overflow-hidden">

            <!-- Header -->
            <div class="bg-green-500 text-white text-center py-4 text-lg font-semibold">
                Edit Product
            </div>

            <!-- Form -->
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
                class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- IMAGE -->
                <div>
                    <label class="block font-semibold text-gray-700 mb-2">Product Image</label>
                    <input type="file" name="image" id="imageInput"
                        class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4
                       file:rounded-lg file:border-0 file:text-sm file:font-semibold
                       file:bg-green-100 file:text-green-700 hover:file:bg-green-200" />

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <!-- Current -->
                        <div
                            class="border-2 border-dashed border-green-500 rounded-lg p-3 flex flex-col items-center justify-center bg-gray-50">
                            <span class="font-medium text-gray-600 mb-2">Current</span>
                            @if ($product->image)
                                <img src="{{ asset('storage/products/' . $product->image) }}" alt="Current"
                                    class="w-32 h-32 object-cover rounded-lg">
                            @else
                                <p class="text-gray-400 text-sm">No image uploaded</p>
                            @endif
                        </div>

                        <!-- Preview -->
                        <div id="preview"
                            class="border-2 border-dashed border-green-500 rounded-lg p-3 flex flex-col items-center justify-center bg-gray-50">
                            <span class="font-medium text-gray-600 mb-2">New</span>
                            <p class="text-gray-400 text-sm">No image selected</p>
                        </div>
                    </div>
                </div>

                <!-- TITLE -->
                <div>
                    <label class="block font-semibold text-gray-700 mb-2">Title</label>
                    <input type="text" name="title" value="{{ old('title', $product->title) }}"
                        placeholder="Enter Product Title"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                </div>

                <!-- DESCRIPTION -->
                <div>
                    <label class="block font-semibold text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="5" placeholder="Enter Product Description"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">{{ old('description', $product->description) }}</textarea>
                </div>

                <!-- PRICE & STOCK -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Price</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}"
                            placeholder="Enter Price"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-semibold text-gray-700 mb-2">Stock</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                            placeholder="Enter Stock"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">
                    </div>
                </div>
                <div class="flex justify-between mt-6">
                    <!-- Back Button -->
                    <a href="{{ route('products.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg shadow hover:bg-gray-300 transition-colors duration-200">
                        <!-- Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                        </svg>
                        Back
                    </a>

                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button type="reset"
                            class="px-4 py-2 bg-yellow-400 text-white rounded-lg shadow hover:bg-yellow-500">
                            Reset
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700">
                            Update Product
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById("imageInput").addEventListener("change", function(event) {
            let preview = document.getElementById("preview");
            preview.innerHTML = '<span class="font-medium text-gray-600 mb-2">New</span>';
            let file = event.target.files[0];
            if (file) {
                let img = document.createElement("img");
                img.src = URL.createObjectURL(file);
                img.classList.add("w-32", "h-32", "object-cover", "rounded-lg");
                preview.appendChild(img);
            } else {
                preview.innerHTML += '<p class="text-gray-400 text-sm">No image selected</p>';
            }
        });
    </script>

</body>

</html>
