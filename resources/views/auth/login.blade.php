<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh">

<div class="card p-4" style="width:350px">

<h4 class="text-center">Login</h4>

@if($errors->any())
<div class="alert alert-danger">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('login.post') }}">
@csrf

<input type="email" name="email" class="form-control mb-2" placeholder="Email">
<input type="password" name="password" class="form-control mb-2" placeholder="Password">

<button class="btn btn-success w-100">Login</button>

</form>

</div>
</div>

</body>
</html>