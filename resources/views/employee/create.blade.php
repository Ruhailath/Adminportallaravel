@extends('layouts.app')

@section('title','CreateEmployee')


@section('content')
   <div class="container">
        <form action="{{route('save.employee')}}" method="POST">
            @csrf
            <div class="d-fex justify-content-between align-items-center mb-3">
               <div>
                <h3>{{ session()->get('operationname') }}</h3>
                 {{-- <p>{{ session()->get('employee_id') }}<p> --}}
               </div>
                <a href="{{ route('show.employee') }}" class="btn btn-sm btn-secondary">Back to Employee List</a>
               
            </div>      
             <div class="form-group">
                   <label for="name">Name</label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror"  name="name" id="name" placeholder=" name">
                  @error('name')
                      <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
             </div>  
             <div class="form-group">
                    <label for="Email">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="Enter email">
                    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
                    @error('email')
                      <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
              </div>
              <div class="form-group">
                   <label for="dob">Dob</label>
                   <input type="date" class="form-control" id="dob" name="dob" placeholder="dob">
                   @error('dob')
                      <div class="alert alert-danger">{{ $message }}</div>
                  @enderror
             </div>
             <div class="form-group  col-md-4">
                 <label for="status">Status</label>
                <select class="form-control" name="status">
                     <option value="1">Active</option>
                     <option value="0">Inactive</option>
                </select> 
                @error('status')
                      <div class="alert alert-danger">{{ $message }}</div>
                  @enderror 
             </div>  
        
               <button type="submit" class="btn btn-primary">Submit</button>
        </form> 

   </div>


@endsection