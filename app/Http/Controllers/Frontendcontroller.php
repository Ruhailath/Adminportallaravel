<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Employee;
use App\models\Orders;
use App\models\User_Adresses; // Assuming you have a user_address model
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;


class Frontendcontroller extends Controller
{

    

    public function homePage()
    {
        // Check if the user is authenticated
        // if(auth()->check()){
        if(Cache()->has('employees'))
        {
             $employees = Cache()->get('employees'); // Retrieve the cached employees
        }
        else{
           $employees=Employee::withCount('orders')->withTrashed()->active()->latest()->get(); //has('orders') used to employee orders only//doesnthave('orders')-> used to get employees who not have orders.
            Cache()->put('employees', $employees); // Cache the employees 
        }
        

        // Log::info("Query executed successfully"); 
       session()->put('operationname','Create Employee');
       //session()->put('employee_id',45);
      // session()->flash('date', date('Y-m-d H:i:s'));
         return view('employee.showemployee')->with('employees',$employees);
    // }else{
        //return redirect()->route('login')->with('error','You must be logged in to access this page.');
        
    // }
    }
    public function about_us()
    {
        return view('about_us');
    }
    public function services()
    {
        return view('services');
    }
    public function userdata()
    {
        $employees=Employee::withTrashed()->active()->latest()->paginate(6);   
        return view('welcome')->with('employees',$employees);
    }

    public function create()
    {
        //Artisan::call('delete:inactive-users');// This will execute the command when you access this method
        //session()->increment('employee_id');
        //session()->decrement('employee_id');
        return view('employee.create');
    }
    public function save(Request $request)
    {
        $request->validate([
        'name' => 'required',
        'dob' => 'required|date',
        'email' => 'required|email|unique:employees,email',
        'status' => 'required|in:0,1',
       ], [
          'email.unique' => 'This email is already taken.',
        ]);
        
    
        $employee=new Employee;
        $employee->name=$request->input('name');
        $employee->dob=$request->input('dob');
        $employee->email=$request->input('email');
        $employee->status=$request->input('status');
        $employee->user_id=auth()->user()->id;
        $employee->save();

        Cache()->forget('employees'); // Clear the cache after inserting a new employee
        // return $employee;
       return redirect('/')->with('success','employee inserted successfully');
        //  return redirect('/')->with('message','employee inserted successfully');
        //return redirect()->route('welcome');
    }
    // public function show($id)
    // {
    //     $employee=Employee::find($id);
    //     if(auth()->user()->id !== $post->user_id){//setting only the post that created by a user can view only that posts
    //         return redirect('/post')->with('error','unautherized page');
    //     }
    //     return view('welcome')->with('employee',$employee);
    // }
     public function view($empid){
     
       // dd(decrypt($empid));
        $employee=Employee::find(decrypt($empid));
        return view('employee.view')->with('employee',$employee);

            // Fetch the user address based on the decrypted emp_id
        //  $userAddress=User_Adresses::where('emp_id',decrypt($empid))->first();
         //dd($userAddress);

        //   return view('employee.view', compact('userAddress'));
        

       
    }
    public function edit($empid){
     
        $employee=Employee::find(decrypt($empid));
        // return $employee;
      
        return view('employee.edit')->with('employee',$employee);
    }
    public function update()
    {

            $empId=decrypt(request('empid'));
            Employee::find($empId)->update([
                    'name' => request('name'),
                    'dob' => request('dob'),
                    'email' => request('email'),
                    'status' => request('status'),
            ]);
            //session()->forget('employee_id');
            return redirect()->route('welcome')->with('success', 'Updated successfully!');
    }
    public function delete($empid)
    {
        //    $employee=Employee::where('status',0)->delete();//Delete all the status with 0
         // $employee=Employee::destroy(decrypt($empid));
           //Employee::truncate();//empty table
           $employee=Employee::find(decrypt($empid));
           $employee->delete();
            return redirect()->route('welcome')->with('success', 'Deleted successfully!');
    }
    public function forceDelete($empid)
    {
         Employee::find(decrypt($empid))->forceDelete();
         return redirect()->route('welcome')->with('success', 'Force Delete successfully!');
    }
    public function activate($empid)
    {
       $employee=Employee::withTrashed()->find(decrypt($empid)); //find(decrypt($empid)) --select * from employee deleted_at IS NULL and empid=$empid,we have to provide with tarshed also then only check trashed,
         $employee->restore();
          return redirect()->route('welcome')->with('success', 'Activated successfully!');
      
    }
    

}
