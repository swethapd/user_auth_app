<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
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
    <h2>Signup</h2>

    @if ($errors->any())
        <div class="alert error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/signup">
        @csrf
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
        <button type="submit">Signup</button>
    </form>

    <p>Already have an account? <a href="/login">Login here</a></p>
</body>
</html>