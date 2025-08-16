<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="container py-5">
    <h2 class="text-center text-success">Reset Your Password</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('forgot.password.reset') }}" method="POST">
        @csrf
        <input type="password" name="password" class="form-control mb-3" placeholder="New Password">
        <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirm Password">
        @error('password') <span class="text-danger">{{ $message }}</span> @enderror
        <button type="submit" class="btn btn-success w-100">Reset Password</button>
    </form>
</body>
</html>
