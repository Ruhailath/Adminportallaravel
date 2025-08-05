@extends('layouts.app')

@section('title','CreateEmployee')


@section('content')
   <div class="container mt-4">

    {{-- Employee Details --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Employee Details</h5>
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Name:</strong> {{ $employee->name }}</li>
                <li class="list-group-item"><strong>Email:</strong> {{ $employee->email }}</li>
                <li class="list-group-item"><strong>Status:</strong> {{ $employee->status }}</li>
            </ul>
        </div>
    </div>

    {{-- Address Details  --}}
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Address Details</h5>
        </div>
        <div class="card-body">
            @if($employee->address)
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Address:</strong> {{ $employee->address->address_line1 }}</li>
                    <li class="list-group-item"><strong>City:</strong> {{ $employee->address->city }}</li>
                    <li class="list-group-item"><strong>State:</strong> {{ $employee->address->state }}</li>
                    <li class="list-group-item"><strong>Country:</strong> {{ $employee->address->country }}</li>
                    <li class="list-group-item"><strong>Zip Code:</strong> {{ $employee->address->zip_code }}</li>
                    <li class="list-group-item"><strong>Phone Number:</strong> {{ $employee->address->phone_number }}</li>
                </ul>
            @else
                <p class="text-muted">No address found for this employee.</p>
            @endif
        </div>
    </div> 

     {{-- employee details from adress table Details --}}
     {{-- <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">emplyee Details</h5>
        </div>
        <div class="card-body">
            @if( $userAddress->employee)
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><strong>Address:</strong> {{  $userAddress->employee->name }}</li> --}}
                    {{-- <li class="list-group-item"><strong>City:</strong> {{ $employeeName->employee->email}}</li> --}}
{{--                  
                </ul>
            @else
                <p class="text-muted">No employee found for this address.</p>
            @endif
        </div>
    </div> --}}


     {{-- Order Details --}}
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Oddress Details</h5>
        </div>
        <div class="card-body">
          @if($employee->orders && $employee->orders->count())

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                   <th>order placed at</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employee->orders as $index => $order)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $order->product_name }}</td>
                        <td>{{ $order->price }}</td>
                        <td>{{ $order->quantity }}</td>
                        <td>{{ $order->status }}</td>
                        <td>{{ $order->created_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="text-muted">No orders found for this employee.</p>
@endif
        </div>
    </div>

</div>


@endsection