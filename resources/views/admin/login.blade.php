{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <meta name="description" content=""/>
  <meta name="author" content=""/>
  <title>Downlix - Login</title>

  {{-- Logo favicon --}}
  <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

  <!-- Bootstrap core CSS-->
  <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet"/>
  <!-- animate CSS-->
  <link href="{{ asset('assets/css/animate.css') }}" rel="stylesheet" type="text/css"/>
  <!-- Icons CSS-->
  <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet" type="text/css"/>
  <!-- Custom Style-->
  <link href="{{ asset('assets/css/app-style.css') }}" rel="stylesheet"/>
  
</head>

<body class="bg-theme" style="background: linear-gradient(135deg, #000428, #004e92);">

  <!-- start loader -->
  <div id="pageloader-overlay" class="visible incoming">
    <div class="loader-wrapper-outer">
      <div class="loader-wrapper-inner">
        <div class="loader"></div>
      </div>
    </div>
  </div>
  <!-- end loader -->

  <!-- Start wrapper-->
  <div id="wrapper">

    <div class="loader-wrapper">
      <div class="lds-ring"><div></div><div></div><div></div><div></div></div>
    </div>

    <div class="card card-authentication1 mx-auto my-5">
      <div class="card-body">
        <div class="card-content p-2">
          <div class="text-center">
            <img src="{{ asset('img/favicon.png') }}" alt="logo icon">
          </div>
          <div class="card-title text-uppercase text-center text-info py-3">Sign In</div>

          {{-- Laravel Login Form --}}
          <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            {{-- Email --}}
            <div class="form-group">
              <label for="email" class="sr-only">Email ID</label>
              <div class="position-relative has-icon-right">
                <input type="email" id="email" name="email" class="form-control input-shadow"
                  placeholder="Enter Your Email ID" required autofocus>
                <div class="form-control-position">
                  <i class="icon-envelope-open"></i>
                </div>
              </div>
              @error('email')
                <span class="text-danger small">{{ $message }}</span>
              @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
              <label for="password" class="sr-only">Password</label>
              <div class="position-relative has-icon-right">
                <input type="password" id="password" name="password" class="form-control input-shadow"
                  placeholder="Enter Password" required>
                <div class="form-control-position">
                  <i class="icon-lock"></i>
                </div>
              </div>
              @error('password')
                <span class="text-danger small">{{ $message }}</span>
              @enderror
            </div>

            {{-- Remember Me --}}
            <div class="form-group">
              <div class="icheck-material-white">
                <input type="checkbox" id="remember" name="remember" />
                <label for="remember">Remember Me</label>
              </div>
            </div>

            <button type="submit" class="btn btn-light btn-block waves-effect waves-light">Sign In</button>
          </form>
        </div>
      </div>

      <div class="card-footer text-center py-3">
        
      </div>
    </div>
    
    <!--Start Back To Top Button-->
    <a href="javascript:void(0);" class="back-to-top"><i class="fa fa-angle-double-up"></i></a>
    <!--End Back To Top Button-->

  </div><!--wrapper-->

  <!-- Bootstrap core JavaScript-->
  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>

  <!-- sidebar-menu js -->
  <script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>

  <!-- Custom scripts -->
  <script src="{{ asset('assets/js/app-script.js') }}"></script>

</body>
</html>
