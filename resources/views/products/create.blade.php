@extends('adminlte::page')

@section('title', 'Add Product')

@section('content_header')
    <h1>Add Product</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Create New Product</h3>
        </div>

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="card-body">
                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" name="name" id="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Enter product name">
                </div>

                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" step="0.01" name="price" id="price"
                           class="form-control"
                           value="{{ old('price') }}"
                           placeholder="Enter product price">
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" name="quantity" id="quantity"
                           class="form-control"
                           value="{{ old('quantity') }}"
                           placeholder="Enter quantity">
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Save
                </button>

                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
@stop