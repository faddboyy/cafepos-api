<!DOCTYPE html>
<html>
<head>
    <title>Holo Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background-color: #000000;
            color: #ffffff;
            font-family: 'Roboto', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            width: 90%;
            max-width: 350px;
        }
        h2 {
            color: #33b5e5; /* Holo Blue */
            font-weight: 300;
            border-bottom: 2px solid #33b5e5;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        input[type="email"], input[type="password"] {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1px solid #555;
            color: white;
            padding: 10px 0;
            font-size: 16px;
            outline: none;
        }
        input:focus {
            border-bottom: 2px solid #33b5e5;
        }
        button {
            background-color: #333;
            color: white;
            border: 1px solid #444;
            padding: 12px;
            width: 100%;
            font-size: 14px;
            text-transform: uppercase;
            margin-top: 20px;
            cursor: pointer;
        }
        button:active {
            background-color: #33b5e5;
        }
        .error { color: #ff4444; font-size: 12px; margin-top: 5px; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Sign in</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" required>
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">Sign in</button>
    </form>
</div>

</body>
</html>