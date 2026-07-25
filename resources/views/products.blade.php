@extends('layouts.master')

@section('content')

    <div class="container">

        <div class="header-text">
            <h1>Our Products</h1>
            <p style="color:#666;">
                Read our latest updates and news
            </p>
        </div>

        <div class="posts-grid">

            <div class="posts-grid">
                @foreach($products as $product)
                    <div class="card">
                        <img src="{{ $product['image'] }}" class="card-img">

                        <div class="card-body">
                            <h2 class="card-title">{{ $product['name'] }}</h2>

                            <p class="card-text">
                                {{ $product['description'] }}
                            </p>

                            <div class="card-footer">
                                <span>
                                    @if($product['is_available'])
                                        <span style="color:green">Available</span>
                                    @else
                                        <span style="color:red">Unavailable</span>
                                    @endif
                                    <span class="badge">{{ $product['price'] }} $</span>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>

@endsection