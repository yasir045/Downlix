<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify OTP</title>
    <style>
        body {
            background-color: #0a0f2c;
            color: #fff;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .otp-box {
            background: linear-gradient(145deg, #00ffff44, #ff00ff44);
            border: 2px solid cyan;
            border-radius: 15px;
            padding: 30px;
            width: 400px;
            text-align: center;
            box-shadow: 0 0 25px #0ff, 0 0 35px #f0f;
        }
        input {
            width: 80%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: none;
            outline: none;
            text-align: center;
            font-size: 18px;
        }
        button {
            background: linear-gradient(90deg, cyan, magenta);
            border: none;
            padding: 12px 25px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            color: #0a0f2c;
            font-weight: bold;
            box-shadow: 0 0 15px cyan, 0 0 25px magenta;
        }
        button:hover {
            opacity: 0.85;
        }
    </style>
</head>
<body>
    <div class="otp-box">
        <h2>Email Verification</h2>
        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf
            <input type="hidden" name="email" value="{{ request('email') }}">
            <input type="text" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
            <br>
            <button type="submit">Verify</button>
        </form>
        <br>
        <a href="{{ route('otp.resend', ['email' => request('email')]) }}" style="color:cyan;">Resend OTP</a>
    </div>
</body>
</html>
