@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
    <div class="card">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @include('admin.categories._form', ['buttonText' => 'Create Category'])
        </form>
    </div>
@endsection
