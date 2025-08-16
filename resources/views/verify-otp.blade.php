<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6dd5ed, #2193b0);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }
        .card {
            width: 400px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            background: #fff;
        }
        .card-header {
            background: #2193b0;
            color: white;
            border-radius: 15px 15px 0 0;
            text-align: center;
            padding: 15px;
            font-size: 20px;
            font-weight: bold;
        }
        .btn-custom {
            background: #2193b0;
            border: none;
        }
        .btn-custom:hover {
            background: #17657a;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            Verify OTP
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('forgot.password.otp') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="otp" class="form-label">Enter OTP</label>
                    <input type="number" name="otp" class="form-control" placeholder="6-digit OTP" required>
                    @error('otp') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-custom w-100">Verify OTP</button>
            </form>
        </div>
    </div>
</body>
</html>
