<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Connexion</h2>

<form method="POST" action="/login">
    @csrf

    <input type="email" name="email" class="form-control mb-2" placeholder="Email">
    <input type="password" name="password" class="form-control mb-2" placeholder="Password">

    <button class="btn btn-primary">Login</button>
    <a href="/register">Je n'ai pas de comppte</a>

</form>

</div>

</body>
</html>