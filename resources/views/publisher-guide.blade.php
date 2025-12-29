<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - How to Use</title>

    {{-- Local CSS --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        .guide-section {
            padding: 60px 0;
            background: #f9f9f9;
        }
        .guide-section h2 {
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.5rem;
            color: #333;
        }
        .step-card {
            background: #fff;
            border-radius: 10px;
            padding: 25px 30px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .step-card:hover {
            transform: translateY(-5px);
        }
        .step-number {
            font-size: 2rem;
            font-weight: bold;
            color: #ff2e63;
            margin-right: 15px;
        }
        .step-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }
        .step-desc {
            margin-top: 10px;
            font-size: 1rem;
            color: #555;
            line-height: 1.6;
        }
        .guide-container {
            max-width: 900px;
            margin: 0 auto;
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
            <h1 class="hero-title"><span class="title-pink">How to Use DOWNLIX</span></h1>
            <h3 class="hero-subtitle">Publisher & User Guide</h3>
        </div>
    </div>
</section>

<!-- Guide Section -->
<section class="guide-section">
    <div class="guide-container">

        <h2>Publisher Step-by-Step Guide</h2>

        <!-- Step 1 -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">1</span> Register as Publisher
            </div>
            <div class="step-desc">
                Go to <strong>/auths</strong> page and select the <strong>Publisher</strong> option from the dropdown. Fill your details and submit. You will receive a verification code via email.
            </div>
        </div>

        <!-- Step 2 -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">2</span> Verify Email
            </div>
            <div class="step-desc">
                Enter the verification code sent to your email. After verification, your request will be reviewed by the admin. You may be approved or rejected.
            </div>
        </div>

        <!-- Step 3 -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">3</span> Admin Approval
            </div>
            <div class="step-desc">
                If approved, you can now log in as a publisher. If rejected, you will receive a notification and instructions on what to fix.
            </div>
        </div>

        <!-- Step 4 -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">4</span> Publisher Dashboard
            </div>
            <div class="step-desc">
                After login, access your Publisher Dashboard. You will see an <strong>Uploads</strong> section where you can upload digital products. Select the allowed category and upload your file.
            </div>
        </div>

        <!-- Step 5 -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">5</span> Product Approval
            </div>
            <div class="step-desc">
                All uploaded products are reviewed by the admin or Downlix team. Once approved, your product will appear on the website with commission automatically added.
            </div>
        </div>

        <!-- Step 6 -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">6</span> Updates & Modifications
            </div>
            <div class="step-desc">
                Any updates you make to your uploaded products will require admin approval again. Keep your files up-to-date for better sales.
            </div>
        </div>

        <!-- Step 7 -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">7</span> Sales & Earnings
            </div>
            <div class="step-desc">
                When a user buys your product, the admin commission is deducted and the remaining amount is credited to your wallet. You can track your earnings directly from your dashboard.
            </div>
        </div>

        <!-- Step 8 -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">8</span> Profile & Bank Details
            </div>
            <div class="step-desc">
                Set up your profile and add your bank or payment details to ensure smooth transactions. All your files are 100% secure and safely stored.
            </div>
        </div>

        <!-- Extra Tips -->
        <div class="step-card">
            <div class="step-title">
                <span class="step-number">9</span> Tips for Publishers
            </div>
            <div class="step-desc">
                <ul>
                    <li>Use allowed categories only.</li>
                    <li>Keep your product descriptions clear and detailed.</li>
                    <li>Always upload high-quality, virus-free files.</li>
                    <li>Regularly check your wallet and transaction history.</li>
                </ul>
            </div>
        </div>

    </div>
</section>

@include('include.footer')

</body>
</html>
