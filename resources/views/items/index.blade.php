@extends('layouts.layout')

@section('content')
<div class="container mt-5">
    <h2>Item List</h2>
    <a href="{{ route('items.create') }}" class="btn btn-primary mb-3">Add Item</a>
    @if ($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                
                <th>Name</th>
                <th>Price</th>
                <th>category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($item as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                  
                    <td>{{ $item->price }}</td>
                    <td>{{ $item->category }}</td>
                    
                    
                    <td>
                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('items.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection