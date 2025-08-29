
@extends('layouts.layout')

@section('content')
<div class="container mt-5">
    <h2>Add order</h2>
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
       
        <div class="form-group">
            <label for="Ordername">Ordername</label>
            <input type="text" name="Ordername" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="customerNo">customerNo</label>
            <input type="text" name="customerNo" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="quantity">quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="amount">amount</label>
            <input type="text" name="amount" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="status">status</label>
            <input type="text" name="status" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success mt-3">Save</button>
    </form>
</div>
@endsection
