<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Show Products - SantriKoding.com</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

    <div class="max-w-5xl mx-auto mt-10 mb-10 px-4">

        <!-- Back Button -->
        <div class="mb-4">
            <a href="{{ route('products.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg shadow hover:bg-gray-300 transition-colors duration-200">
                <!-- Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="w-5 h-5 mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                Back
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- IMAGE -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden">
                <img src="{{ asset('/storage/products/'.$product->image) }}"
                     alt="{{ $product->title }}"
                     class="w-full h-80 object-cover">
            </div>

            <!-- DETAILS -->
            <div class="md:col-span-2 bg-white shadow-lg rounded-xl p-6 flex flex-col gap-4">
                <h3 class="text-2xl font-bold text-gray-800">{{ $product->title }}</h3>
                <hr class="border-gray-200">

                <p class="text-xl font-semibold text-green-600">
                    {{ "Rp " . number_format($product->price,2,',','.') }}
                </p>

                <div class="prose max-w-none text-gray-700">
                    {!! $product->description !!}
                </div>

                <hr class="border-gray-200">
                <p class="text-gray-600">
                    <span class="font-semibold">Stock:</span> {{ $product->stock }}
                </p>
            </div>
        </div>
    </div>

</body>
</html>
