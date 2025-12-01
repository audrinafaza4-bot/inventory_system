@extends('layouts.app')

@section('content')
<div class="card card-pink shadow-pink">
    <div class="card-body">

        <h2 class="mb-4 text-pink">Dashboard</h2>

        <p><strong>User:</strong> Admin</p>

        <div class="row text-center mb-4">

            {{-- Total Items --}}
            <div class="col-md-6 mb-3">
                <div class="p-3 card-pink shadow-pink rounded">
                    <h5 class="text-pink">Total Items</h5>
                    <h3 class="text-pink fw-bold">0</h3>
                </div>
            </div>

            {{-- Total Users --}}
            <div class="col-md-6 mb-3">
                <div class="p-3 card-pink shadow-pink rounded">
                    <h5 class="text-pink">Total Users</h5>
                    <h3 class="text-pink fw-bold">0</h3>
                </div>
            </div>

        </div>

        <h5 class="text-pink">Quick Actions</h5>
        <a href="#" class="btn btn-pink btn-sm">Add Item</a>
        <a href="#" class="btn btn-outline-pink btn-sm">Manage Users</a>

    </div>
</div>
@endsection
