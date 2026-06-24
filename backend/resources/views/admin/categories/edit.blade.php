@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
    <div class="card">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @method('PUT')
            @include('admin.categories._form', ['buttonText' => 'Update Category'])
        </form>
    </div>
@endsection
