<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit student</h1>
    <form action="/students/{{$student->id}}" method="POST">
        @csrf 
        @method('PUT')
        <input type="text" name="name" value="{{$student->name}}">
        <input type="text" name="email" value="{{$student->email}}">
        <button type="submit">EDIT</button>

    </form>
</body>
</html>