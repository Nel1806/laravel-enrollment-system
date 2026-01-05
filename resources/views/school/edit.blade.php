<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Year</title>
</head>
<body>
    <h1>Edit School</h1>
    <form action="{{route('school.update', ['school'=> $school])}}" method="POST">
    @csrf
    @method('put')
<div>
    <label>School Name:</label>
    <input type="text" name="name_of_school" placeholder="name of school" value="{{$school->name_of_school}}"/>
</div>
<div>
    <label>Address:</label>
    <input type="text" name="address" placeholder="address"  value="{{$school->address}}"/>
</div>
<div>
    <label>Number of Students:</label>
    <input type="number" name="number_of_student" placeholder="number of student"  value="{{$school->number_of_student}}"/>
</div>
<div>
    <label>Number of Teachers:</label>
    <input type="number" name="number_of_teacher" placeholder="number of teacher"  value="{{$school->number_of_teacher}}"/>
</div>
<div>
    <label>Number of Classrooms:</label>
    <input type="number" name="number_of_classroom" placeholder="number of classroom" value="{{$school->number_of_classroom}}"/>
</div>
<div>
    <label>Number of Floating Teachers:</label>
    <input type="number" name="number_of_floating_teacher" placeholder="number of floating teacher" value="{{$school->number_of_floating_teacher}}"/>/>
</div>  

    <button type="submit">Update</button>
</form>

</body>
</html>
