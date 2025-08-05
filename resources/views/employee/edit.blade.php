@extends('layouts.app')

@section('title','CreateEmployee')


@section('content')
   <div class="container">
        <form action="{{ route('update.employee') }}" method="POST">
            @csrf
            <input type="hidden"  name="empid" id="empid"  value="{{encrypt($employee->empid)}}"> 
             <div class="form-group">
                   <label for="name">Name</label>
                  <input type="text" class="form-control"  name="name" id="name" placeholder=" name" value="{{$employee->name}}">
             </div>  
             <div class="form-group">
                    <label for="Email">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" placeholder="Enter email"  value="{{$employee->email}}">
                    <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
              </div>
              <div class="form-group">
                   <label for="dob">Dob</label>
                   <input type="date" class="form-control" id="dob" name="dob" placeholder="dob"  value="{{$employee->getRawOriginal('dob')}}">
             </div>
             <div class="form-group  col-md-4">
                 <label for="status">Status</label>
                <select class="form-control" name="status" >
                     <option value="1" @if($employee->status ==1) selected="selected" @endif >Active</option>
                     <option value="0" @if($employee->status ==0) selected="selected" @endif>Inactive</option>
                </select>  
             </div>  
        
               <button type="submit" class="btn btn-primary">Submit</button>
        </form> 

   </div>


@endsection