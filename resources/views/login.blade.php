<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        input { display: block; margin: 10px 0; padding: 8px; width: 300px; }
        button { padding: 10px; }
        .alert { padding: 10px; margin-bottom: 20px; color: white; }
        .success { background-color: green; }
        .error { background-color: red; }
    </style>
</head>
<body>
    <h2>Login</h2>

    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account? <a href="/signup">Signup here</a></p>
</body>
</html>