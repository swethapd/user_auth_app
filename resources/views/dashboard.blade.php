<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f9;
        }

        header {
            background-color: #1e40af;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
            font-size: 24px;
        }

        header form button {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 10px 16px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
        }

        main {
            padding: 40px;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .welcome {
            font-size: 20px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

    <header>
        <h2>Dashboard</h2>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </header>

    <main>
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="welcome">
            Welcome, {{ Auth::user()->name }}!
        </div>
    </main>

</body>
</html>