@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="mb-12">
        <h1 class="text-4xl font-bold mb-2">Our Products</h1>
        <p class="text-gray-600">Browse our collection of premium products</p>
    </div>

    <!-- Search Bar -->
    <div class="mb-8">
        <form action="{{ route('products.search') }}" method="GET" class="flex gap-4">
            <input
                type="text"
                name="q"
                placeholder="Search products..."
                value="{{ request('q') }}"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Search
            </button>
        </form>
    </div>

    <!-- Products Grid -->
    @if($products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <!-- Product Image -->
                    <div class="bg-gray-200 h-48 flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-gray-400">
                                <i class="fas fa-image text-4xl"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Product Info -->
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description }}</p>

                        <!-- Price -->
                        <div class="flex items-center gap-2 mb-4">
                            <span class="text-xl font-bold text-blue-600">₹{{ number_format($product->display_price, 2) }}</span>
                            @if($product->discount_price)
                                <span class="text-sm text-gray-500 line-through">₹{{ number_format($product->price, 2) }}</span>
                                <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded">-{{ $product->discount_percentage }}%</span>
                            @endif
                        </div>

                        <!-- Stock Status -->
                        @if($product->isInStock())
                            <span class="text-xs text-green-600 mb-4 inline-block">✓ In Stock</span>
                        @else
                            <span class="text-xs text-red-600 mb-4 inline-block">Out of Stock</span>
                        @endif

                        <!-- Buttons -->
                        <div class="flex gap-2">
                            <a href="{{ route('products.show', $product) }}" class="flex-1 px-3 py-2 bg-gray-200 text-gray-800 rounded text-center hover:bg-gray-300 transition text-sm">
                                View
                            </a>
                            @if($product->isInStock())
                                <button onclick="addToCart({{ $product->id }})" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition text-sm">
                                    Add to Cart
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mb-12">
            {{ $products->links() }}
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">No products found</p>
            <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline mt-4 inline-block">
                View all products
            </a>
        </div>
    @endif
</div>

<script>
function addToCart(productId) {
    const quantity = 1;
    
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: quantity,
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✓ Item added to cart');
            updateCartCount(data.cart_count);
        } else {
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                alert('Error: ' + data.message);
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

function updateCartCount(count) {
    const cartCount = document.getElementById('cart-count');
    if (cartCount) {
        cartCount.textContent = count;
    }
}
</script>
@endsection
