<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Student list</h1>
    <a href="/students/create">Add new student</a>
     @foreach($students as $student)
     <p>
        {{$student->name}}-{{$student->email}}
        <a href="/students/{{$student->id}}/edit">edit</a>
        <form action="/students/{{$student->id}}" method="POST">
            @csrf 
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
     </p>
     @endforeach
</body>
</html>