@extends('admin.layouts.app')

@section('title', 'Order #'.$order->id)

@section('content')
    <div class="card">
        <div class="card-header">
            <h2>Order Details</h2>
            <a class="btn btn-outline" href="{{ route('admin.orders.index') }}">Back</a>
        </div>
        <div class="details-grid">
            <p><strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
            <p><strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}</p>
            <p><strong>Shipping Address:</strong> {{ $order->shipping_address }}</p>
            <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')
                <label class="form-label" for="status">Status</label>
                <div class="d-flex gap-2">
                    <select class="form-control status-select" id="status" name="status">
                        @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary" type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Items</h2>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderItems as $item)
                        <tr>
                            <td>{{ $item->product->name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->price, 2) }}</td>
                            <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
