@extends('layouts.app')
@section('content')
<h2>Edit Product #{{ $product->id }}</h2>
<form method="post" action="{{ route('admin.products.update',$product) }}">
  @method('put')
  @include('admin.products._form')
</form>
@endsection
