@extends('layouts.app')
@section('content')
<h2>Admin / Products</h2>
<p><a href="{{ route('admin.products.create') }}">+ New Product</a></p>
<table role="grid">
  <thead><tr><th>ID</th><th>Name</th><th>Price</th><th></th></tr></thead>
  <tbody>
  @foreach($products as $p)
    <tr>
      <td>{{ $p->id }}</td>
      <td>{{ $p->name }}</td>
      <td>{{ $p->price }} €</td>
      <td>
        <a href="{{ route('admin.products.edit',$p) }}">Edit</a>
        <form action="{{ route('admin.products.destroy',$p) }}" method="post" style="display:inline">
          @csrf @method('delete')
          <button onclick="return confirm('Delete?')">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>
{{ $products->links() }}
@endsection
