@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Your Cart</h2>

    @if($cart && $cart->items->count())
        <ul>
            @foreach($cart->items as $item)
                <li>
                    {{ $item->menu->name }} 
                    ({{ $item->quantity }}) 
                    - ₹{{ $item->menu->price * $item->quantity }}
                </li>
            @endforeach
        </ul>

        <a href="#" class="btn-primary">Proceed to Checkout</a>

    @else
        <p>Your cart is empty.</p>
    @endif
</div>
@endsection
