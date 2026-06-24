@extends('admin.layouts.app')

@section('title', 'Create Product')

@section('content')
    <div class="card">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.products._form', ['buttonText' => 'Create Product'])
        </form>
    </div>
@endsection
