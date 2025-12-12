<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // <-- Add this line
use App\Models\Employee; // <-- This is the correct model import
use Illuminate\Support\Str; // <-- For the Str::slug method
class EmployeeController extends Controller
{
    public function showEmployees() {
        $employees = DB::table('employees')->paginate(1);
        return view('employee.index', compact('employees'));
    }

    public function add() {
        return view('employee.create');
    }

    public function createData(Request $request) {

        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'salary' => 'required|numeric',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required',
            'image' => 'nullable|file|mimes:jpg,png,jpeg|max:10240',
        ]);

        // FIXED: If no image uploaded, variable must exist
        $imagename = null; 

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads'), $imagename);
        }

        DB::table('employees')->insert([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'age' => $request->age,
            'email' => $request->email,
            'salary' => $request->salary,
            'address' => $request->address,
            'phone' => $request->phone,
            'image' => $imagename,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('employee.index')->with('success', 'employee Added Successfully!');
    }

    public function edit($slug) { 
       
        $employee = DB::table('employees')->where('slug', $slug)->first();
            if (!$employee) {
        abort(404, "employee Not Found");
    }

        return view('employee.edit', compact('employee'));
    }

    public function update(Request $request, $slug) {

     
        $employee = DB::table('employees')->where('slug', $slug)->first();
            if (!$employee) {
        abort(404, "employee Not Found");
    }


        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
          
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'salary' => 'required|numeric',
            'phone' => 'required',
            'image' => 'nullable|file|mimes:jpg,png,jpeg|max:10240',
        ]);

     
        $imagename = $employee->image;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imagename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('/uploads'), $imagename);
        }

        $data = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'age' => $request->age,
            'salary' => $request->salary,
            'email' => $request->email,
            'address' => $request->address,
            'phone' => $request->phone,
            'image' => $imagename,

     

            'updated_at' => now(),
        ];

        DB::table('employees')->where('slug', $slug)->update($data);

        return redirect()->route('employee.index')->with('success', 'employee Updated Successfully!');
    
    }

    public function destroy($slug) {
        DB::table('employees')->where('slug', $slug)->delete();
        return redirect()->route('employee.index')->with('success', 'employee deleted successfully');
    }
}
