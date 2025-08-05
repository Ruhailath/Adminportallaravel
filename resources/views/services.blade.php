@extends('layouts.app')

@section('title','services')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 class="h1">Services provided</h1>
<div class="d-flex justify-content-center">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-4">
                <div class="flex-element">   
                   <div class="card" style="width: 18rem;">
                       <img src="https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.facebook.com%2Fcreateintfacebook%2F&psig=AOvVaw08qfKsHn9yJeqqWRKNyaL2&ust=1753596635702000&source=images&cd=vfe&opi=89978449&ved=0CBUQjRxqFwoTCICCg97u2Y4DFQAAAAAdAAAAABAE" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">CREATE EMPLOYEE</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                         <a href="#" class="btn btn-primary">Go somewhere</a>
                   </div>
                   </div>
                 </div>
            </div> 
            <div class="col-md-4">
                  <div class="flex-element">  
                       <div class="card" style="width: 18rem;">
                             <img src="..." class="card-img-top" alt="...">
                       <div class="card-body">
                             <h5 class="card-title">READ EMPLOYEE</h5>
                             <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                            <a href="#" class="btn btn-primary">Go somewhere</a>
                        </div>
                        </div>
                    </div>
            </div>
            <div class="col-md-4">
                    <div class="flex-element">  
                           <div class="card" style="width: 18rem;">
                              <img src="..." class="card-img-top" alt="...">
                           <div class="card-body">
                               <h5 class="card-title">UPDATE EMPLOYEE</h5>
                                <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                                <a href="#" class="btn btn-primary">Go somewhere</a>
                             </div>
                            </div>
                    </div>
                </div>
        </div>

       <div class="row">
            <div class="col-md-6">
                  <div class="flex-element">  
                      <div class="card" style="width: 18rem;">
                            <img src="..." class="card-img-top" alt="...">
                     <div class="card-body">
                           <h5 class="card-title">DELETE EMPLOYEE</h5>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                             <a href="#" class="btn btn-primary">Go somewhere</a>
                     </div>
                     </div>
                </div>
           </div>
           <div class="col-md-6">
                     <div class="flex-element">  
                           <div class="card" style="width: 18rem;">
                               <img src="..." class="card-img-top" alt="...">
                            <div class="card-body">
                                 <h5 class="card-title">FORCE DELETE EMPLOYEE</h5>
                                 <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
                                  <a href="#" class="btn btn-primary">Go somewhere</a>
                             </div>
                              </div>
                    </div>
           </div>
        </div>
    </div>
</div>    
   
</body>
</html>
@endsection
