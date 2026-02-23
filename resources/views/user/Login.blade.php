
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

<div class="login-form vh-100 d-flex justify-content-center align-items-center bg-light">
    <div class="card shadow-lg border-0 rounded-4 p-4" style="width:400px">

        <h3 class="text-center fw-bold mb-4">Pro-Wave HR Login</h3>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" 
                       class="form-control rounded-3">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" 
                       class="form-control rounded-3">
            </div>

            <button class="btn btn-primary w-100 rounded-3">
                Login
            </button>
        </form>

    </div>
</div>

</body>
</html>
