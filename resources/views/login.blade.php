<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
</head>

<body>

    <h2>Login</h2>

    <form method="POST" action="/auth">

        @csrf

        <input type="email" name="em" placeholder="Email">
        <br><br>

        <input type="password" name="pwd" placeholder="Password">
        <br><br>

        <button type="submit">
            Login
        </button>

    </form>

</body>

</html>