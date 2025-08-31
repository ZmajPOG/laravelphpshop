@extends('layouts.app')
@section('content')
<h2>New Product</h2>
<form method="post" action="{{ route('admin.products.store') }}">
  @include('admin.products._form')
</form>
@endsection
