<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>School</title>
</head>

<body>
    <h1>School List</h1>
    <div>
        @if(session()->has('success'))
        <div>
            {{session('success')}}
        </div>
        @endif
    </div>
       <div>
        <a href="{{route('school.create')}}">Add New School</a>
       </div>
    <div>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>NAME OF SCHOOL</th>
                <th>ADDRESS</th>
                <th>NUMBER OF STUDENT</th>
                <th>NUMBER OF TEACHERS</th>
                <th>NUMBER OF CLASSROOMS</th>
                <th>NUMBER OF FLOATING TEACHERS</th>
                <th>EDIT</th>
                <th>DELETE</th>
            </tr>
            @foreach($schools as $school)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$school->name_of_school}}</td>
                <td>{{$school->address}}</td>
                <td>{{$school->number_of_student}}</td>
                <td>{{$school->number_of_teacher}}</td>
                <td>{{$school->number_of_classroom}}</td>
                <td>{{$school->number_of_floating_teacher}}</td>
                <td>
                    <a href="{{ route('school.edit', ['school' => $school->id]) }}">edit</a>

                </td>   
                <td>
                    <form method="post" action="{{route('school.destroy',['school'=> $school])}}">
                        @csrf
                        @method('delete')
                        <input type="submit" value="Delete" onclick="return confirm('Are you sure?')">
                    </form>
                </td>
                
</tr>
@endforeach
</table>








    </div>
</body>
</html>
