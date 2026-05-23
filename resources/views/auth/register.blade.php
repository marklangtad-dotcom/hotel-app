<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Register</h2>

<form method="POST" action="/register">
    @csrf

    <input type="text" name="name" class="form-control mb-2" placeholder="Name">

    <input type="email" name="email" class="form-control mb-2" placeholder="Email">

    <input type="password" name="password" class="form-control mb-2" placeholder="Password">

    <button class="btn btn-success">Register</button>
</form>

<a href="/login">Back to login</a>

</body>
</html>