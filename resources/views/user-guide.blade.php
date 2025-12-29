<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - Platform Guide</title>

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #111;
            color: #eee;
            font-family: 'Open Sans', sans-serif;
        }

        .guide-section {
            padding: 60px 0;
             background: 
  linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(22, 33, 62, 0.8), rgba(15, 52, 96, 0.8)),
  url('/img/1.gif');
background-size: cover;
background-position: center;
background-repeat: no-repeat;

        }

        .guide-section h2 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.8rem;
            background: linear-gradient(90deg, #ff2e63, #ff2e63);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .tab-buttons {
            display: flex;
            justify-content: center;
            margin-bottom: 40px;
            gap: 20px;
            flex-wrap: wrap;
        }

        .tab-buttons button {
            padding: 12px 30px;
            font-size: 1rem;
            border: 2px solid #00f5fc;
            border-radius: 8px;
            cursor: pointer;
            background: transparent;
            color: #00f5fc;
            font-weight: 600;
            transition: all 0.3s;
        }

        .tab-buttons button.active {
            background: #ff2e63;
            border-color: #ff2e63;
            color: #fff;
            
        }

        .step-card {
           
            border-radius: 12px;
            padding: 30px 35px;
            margin-bottom: 25px;
            background: 
  linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(69, 81, 112, 0.8), rgba(15, 52, 96, 0.8)),
  url('/img/2.gif');
background-size: cover;
background-position: center;
background-repeat: no-repeat;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .step-card:hover {
            transform: translateY(-5px);
            
        }

        .step-number {
            font-size: 2.2rem;
            font-weight: bold;
            color: #ff2e63;
            margin-right: 15px;
            
        }

        .step-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #00f5fc;
        }

        .step-desc {
            margin-top: 10px;
            font-size: 1rem;
            color: #ccc;
            line-height: 1.7;
        }

        .guide-container {
            max-width: 950px;
            margin: 0 auto;
        }

        .guide-list ul {
            padding-left: 22px;
        }

        .guide-list ul li {
            margin-bottom: 8px;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        @media(max-width:768px){
            .tab-buttons {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>

@include('include.header')

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <div class="hero-overlay"></div>
    </div>

    <div class="hero-content">
        <div class="hero-text">
            <h1 class="hero-title"><span class="title-pink">Platform Guide</span></h1>
            <h3 class="hero-subtitle">Step-by-Step Guide for Users & Publishers</h3>
        </div>
    </div>
</section>

<!-- Guide Section -->
<section class="guide-section">
    <div class="guide-container">

        <h2>How to Use DOWNLIX</h2>

        <!-- Tabs -->
        <div class="tab-buttons">
            <button class="tab-btn active" data-tab="user">User Guide</button>
            <button class="tab-btn" data-tab="publisher">Publisher Guide</button>
        </div>

        <!-- User Guide -->
        <div id="user" class="tab-content active">

            <!-- Step 1 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">1</span> Register as User</div>
                <div class="step-desc">
                    Go to <strong>/auths</strong>, select <strong>User</strong> from the dropdown, fill in your details, and submit. You will receive a verification code via email. Enter it to verify your account.
                </div>
            </div>

            <!-- Step 2 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">2</span> Choose a Product & Pay</div>
                <div class="step-desc">
                    Browse digital products. Click <strong>Add to Cart</strong> for the products you want to buy. Go to <strong>Checkout</strong>, review cart, and pay using <strong>Stripe</strong> or <strong>PayPal</strong>. Only after successful payment will you have dashboard access.
                </div>
            </div>

            <!-- Step 3 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">3</span> Login After Payment</div>
                <div class="step-desc">
                    Once payment is successful, log in to access your dashboard. Users cannot access the dashboard before paying for a product.
                </div>
            </div>

            <!-- Step 4 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">4</span> Dashboard Sections</div>
                <div class="step-desc">
                    In your dashboard, you can manage:
                    <ul class="guide-list">
                        <li><strong>Profile:</strong> Update your profile picture, name, email, and other details.</li>
                        <li><strong>My Purchases:</strong> View all purchased products.</li>
                        <li><strong>Downloads:</strong> Download your purchased products safely.</li>
                        <li><strong>My Activity:</strong> See recent activities: products added to cart, purchases, and downloads.</li>
                    </ul>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">5</span> Secure Downloads & Tips</div>
                <div class="step-desc guide-list">
                    <ul>
                        <li>All purchased files are 100% secure.</li>
                        <li>Download products only after payment confirmation.</li>
                        <li>Keep your profile and email updated for smooth notifications.</li>
                        <li>Check <strong>My Activity</strong> regularly to track your purchases and downloads.</li>
                    </ul>
                </div>
            </div>

        </div>

        <!-- Publisher Guide -->
        <div id="publisher" class="tab-content">

            <!-- Step 1 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">1</span> Register as Publisher</div>
                <div class="step-desc">
                    Go to <strong>/auths</strong> page and select <strong>Publisher</strong>. Fill in your details and submit. Verify your email using the code sent to you.
                </div>
            </div>

            <!-- Step 2 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">2</span> Admin Approval</div>
                <div class="step-desc">
                    Admin will review your request. You may be approved or rejected. If approved, log in to access the Publisher Dashboard.
                </div>
            </div>

            <!-- Step 3 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">3</span> Upload Products</div>
                <div class="step-desc">
                    In <strong>Uploads</strong> section, select allowed categories and upload your digital products. Admin approval is required before product appears on the website.
                </div>
            </div>

            <!-- Step 4 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">4</span> Updates & Approval</div>
                <div class="step-desc">
                    Any updates to uploaded products require admin approval again.
                </div>
            </div>

            <!-- Step 5 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">5</span> Earnings & Wallet</div>
                <div class="step-desc">
                    When a user purchases your product, admin commission is deducted and the remaining amount is added to your wallet. Track earnings in the dashboard.
                </div>
            </div>

            <!-- Step 6 -->
            <div class="step-card">
                <div class="step-title"><span class="step-number">6</span> Profile & Security</div>
                <div class="step-desc">
                    Update your profile and bank details. All your files are 100% secure.
                </div>
            </div>

        </div>

    </div>
</section>

@include('include.footer')

<script>
    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            const tab = button.dataset.tab;

            tabButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            tabContents.forEach(content => {
                content.id === tab ? content.classList.add('active') : content.classList.remove('active');
            });
        });
    });
</script>

</body>
</html>
