<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employees;
use Illuminate\Support\Facades\DB ;

class employeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
     $employee =  Employees::paginate(15);
        return view ( 'employees.index ' , compact('employee'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $department = DB::table('department')->get();
        return view('employees.create' , compact('department'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      // dd($request->all());
        //

        //validition
         $request->validate([
            "name"=>"required|min:3|max:50|string",
            "department"=>"required|exists:department,id",
            "salary"=>"required|numeric|min:1000|max:100000",
            "image"=>"required|image|mimes:jpeg,png,jpg",
            "department_id"=>"exists:department,id"
        ]);

     //get data , define some varbels and upload image
        $image_data = $request->file("image");
        $image_name=time().'-'.$image_data->getClientOriginalName();
        $location = public_path('upload');
        $image_data->move($location , $image_name);
        $department = DB::table('department')->where('id', $request->department)->first();

     //store data in form and delrivion information [create employee]
        Employees::create([
           'name'=>$request->name,
           'salary'=>$request->salary,
           'department'=>$department->name,
           'department_id'=>$department->id,
           'image'=>$image_name
        ]);


       return redirect()->route('employees.index')->with('success', 'Done');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)

    {
          //


          $employees = Employees::with('department')->where('id' , $id)->first();


          return view('employees.show' , compact('employees'));

         return redirect()->back()->with('success', 'Done');

          #dd($employee);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
         $update_row= Employees::find($id);
         $department = DB::table('department')->get();

        return view('employees.edit' , compact('update_row' , 'department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

      // dd($request->all());
        //

        //validition
         $request->validate([
            "name"=>"min:3|max:50|string",
            "department"=>"exists:department,id",
            "salary"=>" numeric|min:1000|max:100000",
            "image"=>"image|mimes:jpeg,png,jpg",
            "department_id"=>"exists:department,id"
        ]);

     //get data , define some varbels and upload image
        $image_data = $request->file("image");
        $image_name=time().'-'.$image_data->getClientOriginalName();
        $location = public_path('upload');
        $image_data->move($location , $image_name);
        $department = DB::table('department')->where('id', $request->department)->first();

     //store data in form and delrivion information [create employee]
        Employees::create([
           'name'=>$request->name,
           'salary'=>$request->salary,
           'department'=>$department->name,
           'department_id'=>$department->id,
           'image'=>$image_name
        ]);


       return redirect()->route('employees.index')->with('success', 'Done');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $deleted_row= Employees::find($id);

        if($deleted_row->image != null){
           $imageName = trim($deleted_row->image);
             $row_image = public_path('upload/'.$imageName);
             if(file_exists($row_image)){
                  unlink($row_image);
             };

          #  dd($row_image);
        };

        $deleted_row->delete();

       return redirect()->back()->with('success', 'Done');

    }
}
