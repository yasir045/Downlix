<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no"/>
  <title>Downlix — Sign In / Register</title>

  {{-- Favicon --}}
  <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">

  <!-- Bootstrap (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet"/>

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>

  <!-- Custom Neon Styles (inline so it's complete) -->
  <style>
    :root{
      --bg:#06060a;
      --card:#0e0f14;
      --muted:#bfc4cc;
      --neon-purple:#8b5cf6;
      --neon-cyan:#06b6d4;
      --neon-pink:#ff2d95;
      --glass: rgba(255,255,255,0.03);
      --accent-glow: 0 6px 30px rgba(139,92,246,0.12);
    }

    html,body{height:100%}
    body{
      margin:0;
      font-family: "Inter", "Segoe UI", Roboto, Arial, sans-serif;
        background: 
  linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(22, 33, 62, 0.8), rgba(15, 52, 96, 0.8)),
  url('/img/1.gif');
background-size: cover;
background-position: center;


    position: relative;
      color:var(--muted);
      -webkit-font-smoothing:antialiased;
      display:flex;
      align-items:center;
      justify-content:center;
    
    
  background-size:cover;
 

    }

    .auth-card {
      width:100%;
      max-width:920px;
      border-radius:14px;
      overflow:hidden;
      display:flex;
      box-shadow: var(--accent-glow);
      border:1px solid rgba(255,255,255,0.04);
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      backdrop-filter: blur(6px);
      margin-top: 60px;
    }
/* Neon-dark focus for inputs, passwords, selects */
.form-control:focus,
select.form-control:focus {
  background: rgba(35, 35, 61, 0.85); /* keep dark */
  color: #eef2f7; /* text stays light */
  
  outline: none; /* remove default browser outline */
}

    /* Left visual panel */
    .auth-left{
      flex:0 0 44%;
      padding:36px;
      background:
        linear-gradient(135deg, rgba(139,92,246,0.06), rgba(6,182,212,0.03));
      display:flex;
      flex-direction:column;
      justify-content:center;
      gap:18px;
      position:relative;
    }
    .brand-logo{
     
      display:inline-flex;align-items:center;justify-content:center;
     
      box-shadow: 0 8px 40px rgba(6,182,212,0.08);
    }
    .brand-title{
      font-weight:700;color:#fff;font-size:20px;letter-spacing:0.6px;
    }
    .left-desc{
      color:rgba(255,255,255,0.88);
      font-size:14px;line-height:1.45;
    }
    .neon-badges { display:flex; gap:10px; margin-top:8px; flex-wrap:wrap; }
    .badge-neon{
      padding:8px 12px;border-radius:999px;font-weight:600;font-size:13px;
      background:linear-gradient(90deg, rgba(139,92,246,0.12), rgba(6,182,212,0.06));
      color:var(--neon-cyan);
      border:1px solid rgba(255,255,255,0.03);
      box-shadow: 0 8px 20px rgba(139,92,246,0.04);
    }

    /* Right form panel */
    .auth-right{ flex:1;padding:28px 32px; display:flex; align-items:center; justify-content:center;}
    .auth-inner{ width:100%; max-width:420px; }
    .tabs { margin-bottom:18px; display:flex; gap:8px; }
    .tab-btn{
      flex:1; padding:10px 14px; border-radius:10px; text-align:center; cursor:pointer;
      background:transparent; color:var(--muted); border:1px solid rgba(255,255,255,0.03);
    }
    .tab-btn.active{
      color:#fff;
      background: linear-gradient(90deg,var(--neon-cyan));
      box-shadow: 0 10px 40px rgba(6,182,212,0.08);
      border: none;
    }
    label.form-label{ color:#cfd6df; font-weight:600; font-size:13px;}
    .form-control{ background:transparent; border-radius:8px; border:1px solid rgba(255,255,255,0.06); color: #eef2f7; }
    .form-control::placeholder{ color: rgba(255,255,255,0.35); }
    .input-group-text{ background:transparent; border:none; color:var(--neon-cyan); }

    .btn-neon{
      width:100%; padding:10px 14px; border-radius:10px; font-weight:700; border:none;
      color:#071124; background: linear-gradient(90deg,var(--neon-pink));
      box-shadow: 0 12px 40px rgba(6,182,212,0.12);
    }

    .muted-link{ color:rgba(255,255,255,0.55); font-size:13px; }
    .divider { text-align:center; margin:18px 0; color:rgba(255,255,255,0.06); font-size:13px; }

    .small-note{ font-size:13px;color:rgba(255,255,255,0.6); }

    /* responsive */
    @media (max-width: 880px){
      .auth-card{ flex-direction:column; }
      .auth-left{ flex:0 0 auto; padding:22px 20px;}
      .auth-right{ padding:18px;}
    }
@media (max-width: 576px){
  .auth-card{ 
    padding:0; 
    border-radius:0; 
    min-height:100vh; 
  }
  .auth-left{ display:none; } /* left panel hata dena mobile par */
  .auth-right{ padding:20px; }
  .auth-inner{ max-width:100%; }
  .tab-btn{ font-size:14px; padding:8px; }
  .btn-neon{ font-size:15px; padding:12px; }
}
@media (min-width: 577px) and (max-width: 880px){
  .auth-left{ flex:0 0 100%; min-height:200px; }
  .auth-right{ padding:24px; }
}

    /* subtle neon focus */
    .form-control:focus{ box-shadow: 0 6px 30px rgba(139,92,246,0.06); border-color: rgba(139,92,246,0.6); outline:none; color:#fff; }
    .toggle-pw{ cursor:pointer; color:rgba(255,255,255,0.5); }

.badge-img {
  width: 220px;       /* image width */
  height: auto;      /* image height */
  border-radius: 15px; /* rounded corners */
  
  display: block;
  margin: 10px auto;  /* center horizontally */
}

  </style>
</head>
<div class="auth-card">
  <!-- left visual -->
 <div class="auth-left">
  <!-- Existing content -->
  <div style="display:flex;align-items:center;gap:14px;">
    <div class="brand-logo">
      <img src="{{ asset('img/favicon.png') }}" alt="logo" style="width:42px;height:42px">
    </div>
    <div>
      <div class="brand-title">DOWNLIX</div>
      <div style="font-size:12px;color:rgba(255,255,255,0.6)">Paid Digital Downloads Marketplace</div>
    </div>
  </div>

  <p class="left-desc">
    Hey! I’m Downlix, your hub for premium digital assets. Publishers upload once, buyers grab secure links instantly, and everyone stays safe.
  </p>

  <div class="neon-badges">
    <img src="{{ asset('img/1.jpg') }}" alt="Badge" class="badge-img">
  </div>

  <!-- Extra content for Register tab -->
  <div class="register-extra-content" style="display:none; margin-top:8px; font-size:11px; color:rgba(255,255,255,0.85);">
    <p> Welcome to the family! When you register, you’ll get access to:</p>
    <ul style="padding-left:18px;">
      <li>Instant downloads of free & premium digital assets</li>
      <li>Personalized dashboard for managing your downloads</li>
      <li>Publisher registration (pending admin approval)</li>
      <li>Exclusive offers and updates directly to your email</li>
    </ul>
    <p>Get ready to explore a world of games, apps, music, eBooks, and more!</p>
  </div>

  <div style=" font-size:13px; color:rgba(255,255,255,0.5)">
    <strong>Note:</strong> Publishers can register themselves, but login is allowed only after admin approval.
  </div>
</div>


  <!-- right form -->
  <div class="auth-right">
    <div class="auth-inner">

      <!-- Tabs -->
      <div class="tabs" role="tablist" aria-label="Authentication Tabs">
        <button id="tab-login" class="tab-btn active" role="tab" aria-selected="true" aria-controls="panel-login">Login</button>
        <button id="tab-register" class="tab-btn" role="tab" aria-selected="false" aria-controls="panel-register">Register</button>
      </div>

      <!-- Panels -->
      <div id="panel-login" role="tabpanel" aria-labelledby="tab-login">
        <h5 class="text-white mb-3">Sign In</h5>

        @if ($errors->any())
          <div class="alert alert-danger small">{{ $errors->first() }}</div>
        @endif
        @if(session('success'))
          <div class="alert alert-success small">{{ session('success') }}</div>
        @endif

        <form id="loginForm" method="POST" action="{{ route('login') }}">
          @csrf
          <div class="form-group">
            <label for="login-email" class="form-label">Email</label>
            <div class="input-group">
              <input id="login-email" name="email" type="email" class="form-control" placeholder="you@domain.com" required>
              <div class="input-group-append">
                <span class="input-group-text"><i class="fa fa-envelope"></i></span>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="login-password" class="form-label">Password</label>
            <div class="input-group">
              <input id="login-password" name="password" type="password" class="form-control" placeholder="Enter password" required>
              <div class="input-group-append">
                <span class="input-group-text toggle-pw" data-target="#login-password"><i class="fa fa-eye"></i></span>
              </div>
            </div>
          </div>

          <div class="form-row align-items-center mb-3">
            <div class="col">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label muted-link" for="remember">Remember me</label>
              </div>
            </div>
            <div class="col text-right">
              <a href="{{ route('password.request') }}" class="muted-link small-note">Forgot password?</a>
            </div>
          </div>

          <button type="submit" class="btn-neon text-light">Sign In</button>
        </form>
      </div>

      <!-- Register panel -->
      <div id="panel-register" role="tabpanel" aria-labelledby="tab-register" style="display:none;">
        <h5 class="text-white mb-3">Create Account</h5>

        <form id="registerForm" method="POST" action="{{ route('register') }}">
          @csrf

          <div class="form-group">
            <label for="reg-name" class="form-label">Full Name</label>
            <input id="reg-name" name="name" type="text" class="form-control" placeholder="Your full name" required>
          </div>

          <div class="form-group">
            <label for="reg-email" class="form-label">Email Address</label>
            <input id="reg-email" name="email" type="email" class="form-control" placeholder="you@domain.com" required>
          </div>

          <div class="form-group">
            <label for="reg-password" class="form-label">Password</label>
            <div class="input-group">
              <input id="reg-password" name="password" type="password" class="form-control" placeholder="Choose a strong password" required>
              <div class="input-group-append">
                <span class="input-group-text toggle-pw" data-target="#reg-password"><i class="fa fa-eye"></i></span>
              </div>
            </div>
            <small class="muted-link">Min 6 characters. Use letters & numbers.</small>
          </div>

          <div class="form-group">
            <label class="form-label">Register As</label>
            <select name="role" class="form-control" required>
              <option value="user" selected>User</option>
              <option value="publisher">Publisher</option>
            </select>
          </div>

          <div class="form-group">
            <div class="form-check">
              <input id="agree" type="checkbox" class="form-check-input" required>
              <label for="agree" class="form-check-label small-note">I agree to the <a href="#" class="muted-link">Terms & Conditions</a></label>
            </div>
          </div>

          <button type="submit" class="btn-neon text-light">Register</button>
        </form>

        <div class="divider">OR</div>
        <div class="text-center small-note">Already have an account? <a href="#" id="backToLogin" class="muted-link">Sign In</a></div>
      </div>

    </div>
  </div>
</div>

<script>
(function(){
  const tabLogin = document.getElementById('tab-login');
  const tabRegister = document.getElementById('tab-register');
  const panelLogin = document.getElementById('panel-login');
  const panelRegister = document.getElementById('panel-register');
  const backToLogin = document.getElementById('backToLogin');

function showPanel(panel){
  const extraContent = document.querySelector('.register-extra-content');

  if(panel === 'login'){
    tabLogin.classList.add('active'); tabLogin.setAttribute('aria-selected','true');
    tabRegister.classList.remove('active'); tabRegister.setAttribute('aria-selected','false');
    panelLogin.style.display = 'block';
    panelRegister.style.display = 'none';
    
    if(extraContent) extraContent.style.display = 'none';
  } else {
    tabLogin.classList.remove('active'); tabLogin.setAttribute('aria-selected','false');
    tabRegister.classList.add('active'); tabRegister.setAttribute('aria-selected','true');
    panelLogin.style.display = 'none';
    panelRegister.style.display = 'block';
    
    if(extraContent) extraContent.style.display = 'block';
  }
}



  tabLogin.addEventListener('click', function(){ showPanel('login'); });
  tabRegister.addEventListener('click', function(){ showPanel('register'); });
  backToLogin && backToLogin.addEventListener('click', function(e){ e.preventDefault(); showPanel('login'); });

  // Toggle password visibility
  document.querySelectorAll('.toggle-pw').forEach(function(btn){
    btn.addEventListener('click', function(){
      const target = document.querySelector(btn.getAttribute('data-target'));
      if(!target) return;
      target.type = target.type === 'password' ? 'text' : 'password';
      btn.innerHTML = target.type === 'password' ? '<i class="fa fa-eye"></i>' : '<i class="fa fa-eye-slash"></i>';
    });
  });
})();
</script>

</body>
</html>
