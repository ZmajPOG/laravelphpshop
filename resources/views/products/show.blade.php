@extends('layouts.app')
@section('content')
<article>
  <img src="{{ $product->image_url }}" alt="" style="width:100%;max-width:800px;object-fit:cover">
  <h2>{{ $product->name }}</h2>
  <p>{{ $product->description }}</p>
  <strong>{{ $product->price }} €</strong>
</article>
@endsection
