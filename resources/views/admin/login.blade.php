<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="font-family: Inter, sans-serif; background:#f3ede7; display:flex; align-items:center; justify-content:center; height:100vh; margin:0;">

<form method="POST" action="/admin/login" style="background:white; padding:2rem; border-radius:12px; width:300px;">
    @csrf

    <h2 style="margin-bottom:1rem;">Admin Login</h2>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <div style="margin-bottom:1rem;">
        <label>Email</label><br>
        <input type="email" name="email" required style="width:100%; padding:0.5rem;">
    </div>

    <div style="margin-bottom:1rem;">
        <label>Password</label><br>
        <input type="password" name="password" required style="width:100%; padding:0.5rem;">
    </div>

    <button type="submit" style="width:100%; padding:0.6rem; background:#96222d; color:white; border:none; border-radius:6px;">
        Login
    </button>
</form>

</body>
</html>
