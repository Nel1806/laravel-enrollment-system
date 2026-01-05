<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\School;

class SchoolController extends Controller
{
    public function index()
{
    $schools = School::all();
    return view('school.index', ['schools' => $schools]); 

    }

    public function create()
    {
        return view('school.create');
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'name_of_school' => 'required',
        'address' => 'required',
        'number_of_student' => 'required|numeric',
        'number_of_teacher' =>'required|numeric',
        'number_of_classroom' => 'required|numeric',
        'number_of_floating_teacher' => 'required|numeric',
    ]);

    $newSchool = School::create($data);
    return redirect(route('school.index'));

}

 public function edit(school $school){
    return view('school.edit',['school'=> $school]);

 }

 public function update(school $school, Request $request){
    $data = $request->validate([
        'name_of_school' => 'required',
        'address' => 'required',
        'number_of_student' => 'required|numeric',
        'number_of_teacher' =>'required|numeric',
        'number_of_classroom' => 'required|numeric',
        'number_of_floating_teacher' => 'required|numeric',
    ]);

    $school->update($data);

    return redirect(route('school.index'))->with('success','School Updated');

 }

 public function destroy(school $school){
 $school->delete();
 return redirect(route('school.index'))->with('success','School Deleted');
 }
}