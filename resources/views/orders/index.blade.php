@extends('layouts.layout')

@section('content')
<div class="container mt-5">
    <h2>order List</h2>
    <a href="{{ route('orders.create') }}" class="btn btn-primary mb-3">Add order</a>
    @if ($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                
                <th>Ordername</th>
                <th>customerNo</th>
                <th>quantity</th>
                <th>amount</th>
                <th>status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order as $order)
                <tr>
                    <td>{{ $order->name }}</td>
                  
                    <td>{{ $order->price }}</td>
                    <td>{{ $order->category }}</td>
                    
                    
                    <td>
                        <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline;">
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