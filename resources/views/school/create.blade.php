<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Year</title>
</head>
<body>
    <h1>School Year</h1>
    <form action="{{ route('school.store') }}" method="POST">
    @csrf
<div>
    <label>School Name:</label>
    <input type="text" name="name_of_school" placeholder="name of school"/>
</div>
<div>
    <label>Address:</label>
    <input type="text" name="address" placeholder="address"/>
</div>
<div>
    <label>Number of Students:</label>
    <input type="number" name="number_of_student" placeholder="number of student"/>
</div>
<div>
    <label>Number of Teachers:</label>
    <input type="number" name="number_of_teacher" placeholder="number of teacher"/>
</div>
<div>
    <label>Number of Classrooms:</label>
    <input type="number" name="number_of_classroom" placeholder="number of classroom"/>
</div>
<div>
    <label>Number of Floating Teachers:</label>
    <input type="number" name="number_of_floating_teacher" placeholder="number of floating teacher"/>
</div>  

    <button type="submit">Save School</button>
</form>

</body>
</html>
