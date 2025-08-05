@extends('layouts.app')

@section('title','aboutus')

   @section('content')

      <div class="jumbotron text-center">
            
                <h1 class="text-body-emphasis">About the app</h1>
                 <p class="col-lg-8 mx-auto fs-5 text-muted">
                     This is a admin portal,that admin can login Create,read,update,deleteand force delete their users.also they can show all other user add by other admin.
                </p> 
                <div class="d-inline-flex gap-2 mb-5">

                   <a class="d-inline-flex align-items-center btn btn-primary btn-lg px-4 rounded-pill" href="{{ route('welcome') }}">HOME</a>
                    
                             
                </div> 
            </div> 

    @endsection
