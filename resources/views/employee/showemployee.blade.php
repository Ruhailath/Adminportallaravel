@extends('layouts.app')

@section('title','Home')


@section('content')

     <div class="continer">
       
         <div class="row justify-content-center">
        <div class="col-md-10"> 
             <h1>welocome {{auth()->user()->name}}</h1>
            {{-- @if(session()->has('message')) <p>{{session()->get('message')}}</p> @endif --}}
            
            <!-- Button aligned to the top-right within the table container -->
            <div class="mb-3 text-end">
                <a href="{{ route('create.employee') }}" class="btn btn-sm btn-primary">Create New User</a>
            </div> 
      <div class="card">
       <div class="card-header">Employee List</div>
           <div class="card-body">

             <div style="max-height: 400px; overflow-y: auto;">

        <table class="table table-bordered table-striped table-hover mt-3">
          <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>DOB</th>
            <th>Email</th>
            <th>Status</th>
             <th>Orders</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($employees as $employee)
          @if(Auth::check() && Auth::user()->id == $employee->user_id)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{ $employee->name }}</td>
            <td>{{ $employee->dob }}</td>
            <td>{{ $employee->email }}</td>
           
            <td>
                @if ($employee->status == 1 && !$employee->trashed())
                    <span class="badge bg-success">Active</span>
                @else
                    <span class="badge bg-secondary">Inactive</span>
                @endif
            </td>
             <td>{{$employee->orders_count}}</td>
            <td>
               {{-- <a href="#" class="btn btn-sm btn-primary">Edit</a> --}}
               {{-- <a href="#" class="btn btn-sm btn-primary">DELETE</a> --}}
              <a href="{{ route('edit.employee',encrypt($employee->empid)) }}" class="btn btn-sm btn-primary">Edit</a> 
              @if($employee->trashed()) <a href="{{ route('activate.employee',encrypt($employee->empid)) }}" class="btn btn-sm btn-warning">Activate</a> @endif
               <form action="{{ route('delete.employee', encrypt($employee->empid)) }}" method="get" style="display:inline-block;">
                    @csrf
                    {{-- @method('DELETE') --}}
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form> 

              <a href="{{ route('force.delete.employee',encrypt($employee->empid)) }}" class="btn btn-sm btn-info">Force delete</a>
              <a href="{{ route('view.employee',encrypt($employee->empid)) }}" class="btn btn-sm btn-primary">View</a> 
            </td>
        </tr>
        @endif
        @endforeach
    </tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>

@endsection