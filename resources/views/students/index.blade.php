<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

<div class="container mt-5">

<h2 class="text-center mb-4">🎓 Student Management System</h2>

<div class="card p-4 bg-secondary">
<h4>Add Student</h4>

<form action="/add-student" method="POST">
@csrf

<input type="text" name="name" class="form-control mb-2" placeholder="Enter Name">
<input type="text" name="email" class="form-control mb-2" placeholder="Enter Email">
<input type="text" name="course" class="form-control mb-2" placeholder="Enter Course">

<button class="btn btn-success">Save Student</button>
</form>
</div>

<hr>

<h4>Student List</h4>

<table class="table table-dark table-bordered mt-3">
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Course</th>
<th>Action</th>
</tr>

@foreach($students as $student)
<tr>
<td>{{ $student->id }}</td>
<td>{{ $student->name }}</td>
<td>{{ $student->email }}</td>
<td>{{ $student->course }}</td>

<td>
<a href="/edit-student/{{ $student->id }}" class="btn btn-warning btn-sm">Edit</a>

<form action="/delete-student/{{ $student->id }}" method="POST" style="display:inline;">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">Delete</button>
</form>
</td>

</tr>
@endforeach

</table>

</div>
</body>
</html>