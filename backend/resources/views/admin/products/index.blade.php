@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')
    <div class="page-header">
        <h2>Product Management</h2>
        <a class="btn btn-primary" href="{{ route('admin.products.create') }}">Create Product</a>
    </div>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                @if ($product->image)
                                    @php
                                        $isUrl = str_starts_with($product->image, 'http');
                                        $imageSrc = $isUrl ? $product->image : asset('storage/'.$product->image);
                                    @endphp
                                    <img class="thumb" src="{{ $imageSrc }}" alt="{{ $product->name }}">
                                @else
                                    <span class="muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-outline" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination-wrap">{{ $products->links() }}</div>
    </div>
@endsection
