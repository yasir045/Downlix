<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>404 - Page Not Found</title>
   {{-- Logo favicon --}}
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    body {
      background-color: #1a1a2e;
      color: #ffffff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      text-align: center;
      overflow: hidden;
    }

    .icon-bounce {
      font-size: 6rem;
      color: #e91e63;
      animation: bounce 1.2s infinite;
      text-shadow: 0 0 20px #e91e63;
    }

    @keyframes bounce {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-20px);
      }
    }

    h1 {
      font-size: 6rem;
      color: #00bcd4;
      text-shadow: 0 0 20px #00bcd4;
      margin: 10px 0;
    }

    h2 {
      font-size: 1.8rem;
      color: #e91e63;
      margin-bottom: 30px;
      text-shadow: 0 0 10px #e91e63;
    }

    a {
      padding: 12px 25px;
      background-color: transparent;
      border: 2px solid #00bcd4;
      color: #00bcd4;
      text-decoration: none;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    a:hover {
      background-color: #00bcd4;
      color: #1a1a2e;
      box-shadow: 0 0 10px #00bcd4;
    }
  </style>
</head>
<body>
  <div class="icon-bounce">
    <i class="fas fa-exclamation-triangle"></i>
  </div>
  <h1>404</h1>
  <h2>Oops! Page Not Found</h2>
  <a href="{{ url('/') }}"><i class="fas fa-home"></i> Go to Homepage</a>
</body>
</html>
