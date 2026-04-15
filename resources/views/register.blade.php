<!DOCTYPE html>
<html>
<head>
<title>Register Student</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-header bg-primary text-white">
<h4>Register Student</h4>
</div>

<div class="card-body">

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<form method="POST" action="/register">

@csrf

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control" value="{{ old('name') }}">

@error('name')
<div class="text-danger">
{{ $message }}
</div>
@enderror

</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" value="{{ old('email') }}">

@error('email')
<div class="text-danger">
{{ $message }}
</div>
@enderror

</div>

<div class="mb-3">
<label class="form-label">Age</label>
<input type="number" name="age" class="form-control" value="{{ old('age') }}">

@error('age')
<div class="text-danger">
{{ $message }}
</div>
@enderror

</div>

<button class="btn btn-primary w-100">Register</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>