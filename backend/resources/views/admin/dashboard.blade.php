@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-icon blue">U</div>
            <div class="stat-info">
                <h3>Customers</h3>
                <p>{{ $stats['total_users'] }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">O</div>
            <div class="stat-info">
                <h3>Orders</h3>
                <p>{{ $stats['total_orders'] }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">$</div>
            <div class="stat-info">
                <h3>Revenue</h3>
                <p>${{ number_format($stats['total_revenue'], 2) }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">P</div>
            <div class="stat-info">
                <h3>Products</h3>
                <p>{{ $stats['total_products'] }}</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}">View all</a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recent_orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a></td>
                            <td>{{ $order->user->name }}</td>
                            <td>${{ number_format($order->total_amount, 2) }}</td>
                            <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
