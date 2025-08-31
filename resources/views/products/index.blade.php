@extends('layouts.app')
@section('content')
<h2>Products</h2>
<div class="grid">
@foreach($products as $p)
  <article>
    <a href="{{ route('products.show',$p) }}">
      <img src="{{ $p->image_url }}" alt="" style="width:100%;height:160px;object-fit:cover">
    </a>
    <h3><a href="{{ route('products.show',$p) }}">{{ $p->name }}</a></h3>
    <p>{{ \Illuminate\Support\Str::limit($p->description, 100) }}</p>
    <strong>{{ $p->price }} €</strong>
  </article>
@endforeach
</div>
{{ $products->withQueryString()->links() }}
@endsection
