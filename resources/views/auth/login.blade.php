<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Login</h2>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="/login">
    @csrf

    <input type="email" name="email" class="form-control mb-2" placeholder="Email">

    <input type="password" name="password" class="form-control mb-2" placeholder="Password">

    <button class="btn btn-primary">Login</button>
</form>

<a href="/register">Create account</a>

</body>
</html>