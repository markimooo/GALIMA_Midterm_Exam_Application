<!DOCTYPE html>
<html>
<head>
    <title>Gadget Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-10">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Latest Gadgets</h1>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($products as $product)
            <div class="p-5 bg-white shadow rounded-lg border-l-4 border-blue-500">
                <h2 class="text-xl font-semibold">{{ $product['name'] }}</h2>
                <p class="text-gray-500">{{ $product['brand'] }}</p>
                <div class="flex justify-between mt-4">
                    <span class="font-bold text-green-600">${{ $product['price'] }}</span>
                    <span class="text-sm px-2 py-1 bg-gray-100 rounded">{{ $product['stock'] }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>