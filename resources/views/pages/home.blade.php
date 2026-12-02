@extends('layouts.app')

@section('title', 'Basket')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Basket</h1>
        <p>Basket is an item, an aisle, a quantity, and whether it is already in the cart.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Groceries</a>
        </div>
        <ul><li><strong>Item</strong> — stored on each Grocery List record.</li><li><strong>Aisle</strong> — stored on each Grocery List record.</li><li><strong>Quantity</strong> — stored on each Grocery List record.</li><li><strong>In the cart</strong> — stored on each Grocery List record.</li></ul>
    </div>
</section>
@endsection
