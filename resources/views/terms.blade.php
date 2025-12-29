<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DOWNLIX – Warning & Detection Policy</title>

<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body{margin:0;font-family:'Open Sans',sans-serif;background:#0f0f23;color:#fff;}
:root{
--pink:#ff2e63;
--cyan:#00bcd4;
}

/* Top Image */
.page-top{
background:url('{{ asset("img/Downlix page with border-1.jpg") }}') top center no-repeat;
background-size:100% auto;
height:300px;
}

/* Hero Dual Section */
.hero-dual{
max-width:1100px;
margin:-80px auto 60px;
display:flex;
gap:30px;
flex-wrap:wrap;
padding:40px 20px;
background:
linear-gradient(135deg,rgba(26,26,46,.85),rgba(22,33,62,.85)),
url('/img/5.png');
background-size:cover;
border-radius:16px;
}

.hero-box{
flex:1 1 480px;
display:flex;
gap:20px;
align-items:center;
background:rgba(0,0,0,.2);
padding:20px;
border-radius:14px;
}

.hero-box img{
max-width:140px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,.4);
}

.hero-box h2{
color:var(--cyan);
margin-top:0;
font-size:18px;
}

.hero-box p{
color:#ddd;
font-size:15px;
line-height:1.7;
text-align:justify;
}

/* Main Content */
.main-content{
max-width:900px;
margin:auto;
padding:40px 30px;
background:
linear-gradient(135deg,rgba(26,26,46,.85),rgba(22,33,62,.85)),
url('/img/5.png');
background-size:cover;
border-radius:14px;
border:1px solid rgba(255,255,255,.1);
}

.main-content h1{
text-align:center;
color:var(--pink);
font-size:34px;
}

.main-content h2{
color:var(--cyan);
font-size:16px;
margin-top:30px;
}

.main-content p{
color:#ccc;
font-size:15px;
line-height:1.7;
text-align:justify;
}

.go-back{
margin-top:30px;
padding:12px 25px;
background:var(--pink);
border:none;
border-radius:8px;
color:#fff;
cursor:pointer;
}
.go-back:hover{background:#e02052;}

/* Bottom Image */
.page-bottom{
background:url('{{ asset("img/Downlix page with border-2.jpg") }}') bottom center no-repeat;
background-size:100% auto;
height:300px;
margin-top:60px;
}

/* Fixed Button */
.fixed-btn{
position:fixed;
bottom:20px;
right:20px;
width:90px;
cursor:pointer;
z-index:999;
}
.fixed-btn img{width:100%;}

/* Responsive */
@media(max-width:768px){
.hero-box{flex-direction:column;text-align:center;}
.main-content h1{font-size:26px;}
}
</style>
</head>

<body>

<!-- TOP -->
<section class="page-top"></section>

<!-- HERO -->
<section class="hero-dual">

<!-- WARNING -->
<div class="hero-box">
<img src="{{ asset('img/warning.png') }}" alt="Warning">
<div>
<h2>Warning & Enforcement</h2>
<p>
DOWNLIX maintains a zero-tolerance policy against misuse, abuse,
automation, or violation of platform rules. Accounts involved in
suspicious or illegal activity may be warned, restricted, or
permanently banned without prior notice.
</p>
</div>
</div>

<!-- DETECTION -->
<div class="hero-box">
<img src="{{ asset('img/detective.png') }}" alt="Detection">
<div>
<h2>Copyright Detection & Monitoring</h2>
<p>
We actively monitor content and user behavior through automated
systems and manual review to detect copyright infringement,
unauthorized redistribution, scraping, and fraud.
</p>
</div>
</div>

</section>

<!-- MAIN CONTENT -->
<section class="main-content">
<h1>DOWNLIX – Warning, Detection & Legal Policy</h1>

<p><strong>Last Updated:</strong> December 2025</p>

<h2>1. Monitoring Systems</h2>
<p>
DOWNLIX uses advanced monitoring, logs, and reporting tools to
identify suspicious activity and policy violations.
</p>

<h2>2. Copyright Violations</h2>
<p>
Uploading, sharing, or redistributing copyrighted or illegal
content is strictly prohibited and may lead to permanent bans.
</p>

<h2>3. Enforcement Actions</h2>
<p>
Actions include warnings, content removal, account suspension,
or termination depending on severity.
</p>

<h2>4. Legal Cooperation</h2>
<p>
DOWNLIX cooperates with copyright owners and law enforcement
agencies when legally required.
</p>

<h2>5. No Liability</h2>
<p>
We are not responsible for losses caused by enforcement actions
or account termination.
</p>

<h2>6. Contact</h2>
<p>
Email: <strong>info@downlix.com</strong>
</p>

<button class="go-back" onclick="history.back()">Go Back</button>
</section>

<!-- BOTTOM -->
<section class="page-bottom"></section>

<!-- FIXED SCROLL TOP -->
<div class="fixed-btn" onclick="window.scrollTo({top:0,behavior:'smooth'})">
<img src="{{ asset('img/warning.png') }}" alt="Top">
</div>

</body>
</html>

