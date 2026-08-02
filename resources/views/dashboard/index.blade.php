@extends('layouts.app')
@section('content')
<div class="container">
    <h2>📊 Tổng quan tồn kho</h2>
    <div class="row">
        @foreach($products as $product)
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5>{{ $product->name }}</h5>
                    <p>Kho: <b>{{ $product->current_stock }}</b></p>
                    <p>Ngưỡng: {{ $product->min_stock_threshold }}</p>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-primary">Xem dự báo</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection