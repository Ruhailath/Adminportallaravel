@extends('layouts.app')


@section('title','Home')


@section('content')

    <div class="continer">
        <h1 class="h1">ADMIN Portal</h1>
        
      <div class="row justify-content-center">
        <div class="col-md-10"> 
            {{-- <h1>{{session()->get('date')}}</h1> --}}
            
            {{-- @if(session()->has('message')) <p>{{session()->get('message')}}</p> @endif --}}
            
            <!-- Button aligned to the top-right within the table container -->
            {{-- <div class="mb-3 text-end">
                <a href="{{ route('create.employee') }}" class="btn btn-sm btn-primary">Create New User</a>
            </div>  --}}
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
        {{-- @foreach ($employees as $employee)
             @if(!Auth::guest())
                @if(!Auth::user()->id == $employee->user_id)
                  <th>Actions</th>
               @endif
             @endif     
        @endforeach      --}}
        </tr>
    </thead>
    <tbody>
        @foreach ($employees as $employee)
          {{-- @if(!Auth::guest())
                @if(Auth::user()->id == $employee->user_id) --}}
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
            {{-- @endif
            @endif --}}
            {{-- @if(!Auth::guest())
                @if(Auth::user()->id == $employee->user_id)
            <td> --}}
               {{-- <a href="#" class="btn btn-sm btn-primary">Edit</a> --}}
               {{-- <a href="#" class="btn btn-sm btn-primary">DELETE</a> --}}
              {{-- <a href="{{ route('edit.employee',encrypt($employee->empid)) }}" class="btn btn-sm btn-primary">Edit</a> 
              @if($employee->trashed()) <a href="{{ route('activate.employee',encrypt($employee->empid)) }}" class="btn btn-sm btn-warning">Activate</a> @endif
               <form action="{{ route('delete.employee', encrypt($employee->empid)) }}" method="get" style="display:inline-block;">
                    @csrf --}}
                    {{-- @method('DELETE') --}}
                    {{-- <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form> 

                <a href="{{ route('force.delete.employee',encrypt($employee->empid)) }}" class="btn btn-sm btn-info">Force delete</a>
            </td>
            @endif
            @endif --}}
        </tr>
        @endforeach
    </tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
   {{ $employees->links() }}
        {{-- <h3>{{ $title }}</h3> --}}
        {{-- @if($age>20)
           <h4>Your allowed</h4>
        @else
           <h4>Your not allowed</h4>
        @endif 
        
        {{-- @unless($age>20)
            <h4>Your not allowed</h4>
        @endunless --}}

        {{-- @isset($color)
           <h4>color is getting</h4>     
        @endisset

        @empty($color)
            <h4>color empty</h4>
        @endempty --}}

        {{-- @switch($status)
            @case(1)
                <h4>status is 1</h4>
                @break
            @case(2)
                <h4>status is 2</h4>
                @break
            @default
               <h4>Status is none</h4>
                
        @endswitch --}} 

        {{-- @for ($i = 0; $i < 10; $i++)
            <h4>the value {{ $i }}</h4>
            
        @endfor --}}
        {{-- @foreach ($colors as $color)
           <h3 @if($loop->first) class="first" @endif> {{ $loop->iteration}} {{strtoupper($color)}} </h3>   
        @endforeach --}}
    </div>

@endsection
