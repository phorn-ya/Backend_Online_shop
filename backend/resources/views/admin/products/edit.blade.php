@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="card">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.products._form', ['buttonText' => 'Update Product'])
        </form>
    </div>
@endsection
