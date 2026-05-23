<!DOCTYPE html>
<html>
<head>
    <title>Hotel System</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand text-white" href="/rooms">Hotel System</a>

    <div>
        <a href="/logout" class="btn btn-danger btn-sm">
            Logout
        </a>
    </div>
</nav>


<div class="container mt-4">

    @yield('content')

</div>

</body>
</html>