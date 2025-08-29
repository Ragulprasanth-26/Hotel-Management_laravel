<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit order</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Edit order</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                 

                    <div class="mb-3">
                        <label for="Ordername" class="form-label">Ordername:</label>
                        <input type="text" id="ordername" name="name" value="{{ $order->ordername }}" class="form-control" placeholder="Enter Ordername" required>
                    </div>

                    <div class="mb-3">
                        <label for="customerNo" class="form-label">customerNo:</label>
                        <input type="text" id="customerNo" name="customerNo" value="{{ $order->customerNo }}" class="form-control" placeholder="Enter customerNo" required>
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label">quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="{{ $order->quantity }}" class="form-control" placeholder="Enter quantity" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">amount:</label>
                        <input type="number" id="amount" name="amount" value="{{ $order->amount }}" class="form-control" placeholder="Enter amount" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">status:</label>
                        <input type="text" id="status" name="status" value="{{ $order->status }}" class="form-control" placeholder="Enter status" required>
                    </div>

                    
                    

                    <div class="text-end">
                        <button type="submit" class="btn btn-success">Update order</button>
                        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>