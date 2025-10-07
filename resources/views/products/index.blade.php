@extends('layouts.app')
@section('main')

    <div class="container">
        <div class="text-right">
            <a href="/product/create" class="btn btn-dark">New Products</a>
        </div>
      <table class="table table-hover mt-2.5">
    <thead>
      <tr>
        <th>Sno.</th>
        <th>Name</th>
        <th>Image</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
        @foreach ($products as $product)
      <tr>
        <td>{{ $loop->index+1}}</td>
        <td>
            <a href="products/{{$product->id}}/show" class="text-dark">{{$product->name}}</a></td>
        <td><img src="products//{{$product->image}}" class="rounded-circle"
            width="40" height="40"/></td>
            <td><a href="/products/{{$product->id}}/edit" class="btn btn-dark">Edit</a>
                {{-- <a href="/products/{{$product->id}}/delete" class="btn btn-danger">DELETE</a> --}}
                <form method="POST" class="d-inline" action="products/{{$product->id}}/delete">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
      </tr>
      @endforeach
    </tbody>
  
      </table>
        {{$products->links()}}
    </div>
</body>
</html>

@endsection