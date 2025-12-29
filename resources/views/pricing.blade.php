<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DOWNLIX - Pricing</title>

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/categories.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

     <style>
        /* ---------- PRICING PAGE STYLES ---------- */
        .hero { position: relative; padding: 100px 0; text-align: center; color: #fff; }
        .hero-bg { position: absolute; inset: 0; z-index: -1; }
        .hero-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.6); }
        .hero-content { position: relative; }
        .hero-title { font-size: 50px; font-weight: 700; }
        .title-pink { color: #ff2e63; }

        .pricing-section {
            padding: 100px 0;
            background: linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(22, 33, 62, 0.8), rgba(15, 52, 96, 0.8)), url('/img/1.gif');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .pricing-header { text-align: center; color: #fff; margin-bottom: 50px; }
        .pricing-header h1 { font-size: 50px; font-weight: 700; letter-spacing: 2px; }
        .pricing-header p { color: #bbb; font-size: 18px; }

        .billing-toggle { display: flex; justify-content: center; margin-bottom: 50px; }
        .billing-toggle button {
            padding: 12px 30px; border: none; margin: 0 10px; background: #222;
            color: #fff; border-radius: 30px; cursor: pointer; transition: 0.3s;
            font-size: 16px; font-weight: 600;
        }
        .billing-toggle button.active { background: #ff2e63; cursor: default; }

        .pricing-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
            margin-bottom: 20px;
        }

        .card {
            background: rgba(20, 20, 25, 0.8);
            border-radius: 12px;
            overflow: hidden;
            position: relative;
            transition: transform 0.3s ease, box-shadow 0.3s ease, opacity 0.6s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0;
        }
        .card.show { opacity: 1; animation: slideInUp 0.6s forwards; }

        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 40px rgba(10, 28, 131, 0.5); }

        .card-header { position: relative; height: 120px; overflow: hidden; }
        .card-bg { width: 100%; height: 100%; position: relative; }
        .svg-bg { width: 100%; height: 100%; }
        .save-badge {
            position: absolute; top: 10px; right: 10px;
            background: rgba(255, 0, 150, 0.9); color: white;
            padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: 600;
        }

        .card-content { padding: 30px; }
        .plan-name { font-size: 22px; font-weight: 700; color: #fff; margin-bottom: 10px; }
        .plan-description { font-size: 14px; color: #999; margin-bottom: 25px; line-height: 1.5; }

        .pricing { display: flex; align-items: baseline; gap: 8px; margin-bottom: 20px; }
        .price { font-size: 32px; font-weight: 700; color: #fff; }
        .period { font-size: 14px; color: #666; }

        .cta-button {
            width: 100%; padding: 12px 20px; border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(100, 100, 120, 0.3); color: #fff; border-radius: 6px;
            font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; margin-bottom: 25px;
        }
        .cta-button:hover { background: rgba(100, 100, 120, 0.5); border-color: rgba(255, 255, 255, 0.4); }
        .cta-button.featured { background: linear-gradient(135deg, #a855f7, #ec4899); border-color: transparent; }
        .cta-button.featured:hover { opacity: 0.9; }

        .plan-section { margin-bottom: 25px; }
        .section-title { font-size: 13px; font-weight: 600; color: #ccc; text-transform: uppercase; margin-bottom: 12px; }
        .feature-list { list-style: none; }
        .feature-item { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #aaa; margin-bottom: 8px; }
        .checkmark {
            width: 16px; height: 16px; border-radius: 3px; background: rgba(168, 85, 247, 0.3);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .checkmark::after { content: '✓'; color: #a855f7; font-size: 12px; font-weight: 700; }

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pricing-cards .card:nth-child(1) { animation-delay: 0.1s; }
        .pricing-cards .card:nth-child(2) { animation-delay: 0.3s; }
        .pricing-cards .card:nth-child(3) { animation-delay: 0.5s; }

        @media (max-width: 768px) { .pricing-cards { grid-template-columns: 1fr; } }
        @media (max-width: 480px) {
            .billing-toggle { flex-direction: column; gap: 15px; }
            .billing-toggle button { width: 100%; max-width: 220px; }
        }

        /* Hide yearly plans by default */
        .card[data-plan="yearly"] { display: none; }
    </style>
</head>
<body>

@include('include.header')

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="hero-particles"></div>
    </div>
    <div class="hero-content">
        <div class="hero-text">
            <h1 class="hero-title">
                <span class="title-pink">PRICING</span>
                <h3>DOWNLIX &gt; PRICING</h3>
            </h1>
        </div>
    </div>
</section>

<!-- PRICING SECTION -->
<section class="pricing-section">
    <div class="container">

        <div class="pricing-header">
            <h1>Choose Your Plan</h1>
            <p>Simple, affordable pricing. No hidden fees.</p>
        </div>

        <!-- Toggle -->
        <div class="billing-toggle">
            <button id="monthlyBtn" class="active">Monthly Plans</button>
            <button id="yearlyBtn">Yearly Plans (Save 30%)</button>
        </div>

        <div class="pricing-cards">
            <!-- Starter Plan -->
            <div class="card" data-plan="monthly">
                <div class="card-header">
                    <div class="card-bg">
                        <svg class="svg-bg" viewBox="0 0 400 120" preserveAspectRatio="none">
                            <defs><filter id="blur1"><feGaussianBlur in="SourceGraphic" stdDeviation="2" /></filter></defs>
                            <path d="M0,40 Q100,10 200,40 T400,40 L400,120 L0,120 Z" fill="#0a4a8f" filter="url(#blur1)"/>
                            <path d="M0,50 Q100,30 200,50 T400,50 L400,120 L0,120 Z" fill="#1e5ba8"/>
                            <path d="M0,60 Q100,50 200,60 T400,60 L400,120 L0,120 Z" fill="#2d7bc4"/>
                        </svg>
                    </div>
                </div>
                <div class="card-content">
                    <div class="plan-name">Starter Plan</div>
                    <div class="plan-description">Business idea perfect to release without any commitment</div>
                    <div class="pricing"><span class="price">$18.00</span><span class="period">/monthly</span></div>
                    <button class="cta-button featured">Upgrade</button>
                    <div class="plan-section">
                        <div class="section-title">Plan Limits</div>
                        <ul class="feature-list">
                            <li class="feature-item"><span class="checkmark"></span>1 editor, 3 guest commenters</li>
                            <li class="feature-item"><span class="checkmark"></span>120 video minutes per year</li>
                        </ul>
                    </div>
                    <div class="plan-section">
                        <div class="section-title">Features</div>
                        <ul class="feature-list">
                            <li class="feature-item"><span class="checkmark"></span>25+ Avatars</li>
                            <li class="feature-item"><span class="checkmark"></span>3 personal avatars</li>
                            <li class="feature-item"><span class="checkmark"></span>AI assistant</li>
                            <li class="feature-item"><span class="checkmark"></span>Design and commenting</li>
                            <li class="feature-item"><span class="checkmark"></span>Studio avatars (paid add-on)</li>
                            <li class="feature-item"><span class="checkmark"></span>Downloaded videos</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Creator Plan -->
            <div class="card" data-plan="monthly">
                <div class="card-header">
                    <div class="card-bg">
                        <svg class="svg-bg" viewBox="0 0 400 120" preserveAspectRatio="none">
                            <defs><filter id="blur2"><feGaussianBlur in="SourceGraphic" stdDeviation="2" /></filter></defs>
                            <path d="M0,40 Q100,10 200,40 T400,40 L400,120 L0,120 Z" fill="#5a1a5a" filter="url(#blur2)"/>
                            <path d="M0,50 Q100,30 200,50 T400,50 L400,120 L0,120 Z" fill="#8b3a7a"/>
                            <path d="M0,60 Q100,50 200,60 T400,60 L400,120 L0,120 Z" fill="#c04090"/>
                        </svg>
                    </div>
                    <div class="save-badge">Save 25%</div>
                </div>
                <div class="card-content">
                    <div class="plan-name">Creator Plan</div>
                    <div class="plan-description">Unlimited small teams that need more flexibility and downloadable content</div>
                    <div class="pricing"><span class="price">$64.00</span><span class="period">/monthly</span></div>
                    <button class="cta-button featured">Upgrade</button>
                    <div class="plan-section">
                        <div class="section-title">Plan Limits</div>
                        <ul class="feature-list">
                            <li class="feature-item"><span class="checkmark"></span>1 editor, 5 guest commenters</li>
                            <li class="feature-item"><span class="checkmark"></span>360 video minutes per year</li>
                        </ul>
                    </div>
                    <div class="plan-section">
                        <div class="section-title">Everything in Starter Plus...</div>
                        <ul class="feature-list">
                            <li class="feature-item"><span class="checkmark"></span>Selected industry avatars</li>
                            <li class="feature-item"><span class="checkmark"></span>5 personal avatars</li>
                            <li class="feature-item"><span class="checkmark"></span>Premium voices</li>
                            <li class="feature-item"><span class="checkmark"></span>Custom fonts</li>
                            <li class="feature-item"><span class="checkmark"></span>Branded share page</li>
                            <li class="feature-item"><span class="checkmark"></span>Synthesis API</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Enterprise Plan -->
            <div class="card" data-plan="monthly">
                <div class="card-header">
                    <div class="card-bg">
                        <svg class="svg-bg" viewBox="0 0 400 120" preserveAspectRatio="none">
                            <defs><filter id="blur3"><feGaussianBlur in="SourceGraphic" stdDeviation="2" /></filter></defs>
                            <path d="M0,40 Q100,10 200,40 T400,40 L400,120 L0,120 Z" fill="#1a4a3a" filter="url(#blur3)"/>
                            <path d="M0,50 Q100,30 200,50 T400,50 L400,120 L0,120 Z" fill="#2d6b5a"/>
                            <path d="M0,60 Q100,50 200,60 T400,60 L400,120 L0,120 Z" fill="#4a8a7a"/>
                        </svg>
                    </div>
                </div>
                <div class="card-content">
                    <div class="plan-name">Enterprise Plan</div>
                    <div class="plan-description">Content creators, marketers, and most professional businesses producing video content regularly</div>
                    <div class="pricing"><span class="price">$112.00</span><span class="period">/monthly</span></div>
                    <button class="cta-button featured">Book Demo</button>
                    <div class="plan-section">
                        <div class="section-title">Plan Limits</div>
                        <ul class="feature-list">
                            <li class="feature-item"><span class="checkmark"></span>Custom no. of editors and guests</li>
                            <li class="feature-item"><span class="checkmark"></span>Unlimited video minutes</li>
                        </ul>
                    </div>
                    <div class="plan-section">
                        <div class="section-title">Everything in Creator Plus...</div>
                        <ul class="feature-list">
                            <li class="feature-item"><span class="checkmark"></span>All industry avatars</li>
                            <li class="feature-item"><span class="checkmark"></span>Unlimited personal avatars</li>
                            <li class="feature-item"><span class="checkmark"></span>Branded avatars (paid add-on)</li>
                            <li class="feature-item"><span class="checkmark"></span>White labeling</li>
                            <li class="feature-item"><span class="checkmark"></span>Shared workspace</li>
                            <li class="feature-item"><span class="checkmark"></span>SAML SSO</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="pricing-cards">
    <!-- Starter Plan Yearly -->
    <div class="card" data-plan="yearly">
        <div class="card-header">
            <div class="card-bg">
                <svg class="svg-bg" viewBox="0 0 400 120" preserveAspectRatio="none">
                    <defs><filter id="blur1y"><feGaussianBlur in="SourceGraphic" stdDeviation="2" /></filter></defs>
                    <path d="M0,40 Q100,10 200,40 T400,40 L400,120 L0,120 Z" fill="#0a4a8f" filter="url(#blur1y)"/>
                    <path d="M0,50 Q100,30 200,50 T400,50 L400,120 L0,120 Z" fill="#1e5ba8"/>
                    <path d="M0,60 Q100,50 200,60 T400,60 L400,120 L0,120 Z" fill="#2d7bc4"/>
                </svg>
            </div>
            <div class="save-badge">Save 30%</div>
        </div>
        <div class="card-content">
            <div class="plan-name">Starter Plan</div>
            <div class="plan-description">Business idea perfect to release without any commitment</div>
            <div class="pricing"><span class="price">$150.00</span><span class="period">/year</span></div>
            <button class="cta-button featured">Upgrade</button>
            <div class="plan-section">
                <div class="section-title">Plan Limits</div>
                <ul class="feature-list">
                    <li class="feature-item"><span class="checkmark"></span>1 editor, 3 guest commenters</li>
                    <li class="feature-item"><span class="checkmark"></span>120 video minutes per year</li>
                </ul>
            </div>
            <div class="plan-section">
                <div class="section-title">Features</div>
                <ul class="feature-list">
                    <li class="feature-item"><span class="checkmark"></span>25+ Avatars</li>
                    <li class="feature-item"><span class="checkmark"></span>3 personal avatars</li>
                    <li class="feature-item"><span class="checkmark"></span>AI assistant</li>
                    <li class="feature-item"><span class="checkmark"></span>Design and commenting</li>
                    <li class="feature-item"><span class="checkmark"></span>Studio avatars (paid add-on)</li>
                    <li class="feature-item"><span class="checkmark"></span>Downloaded videos</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Creator Plan Yearly -->
    <div class="card" data-plan="yearly">
        <div class="card-header">
            <div class="card-bg">
                <svg class="svg-bg" viewBox="0 0 400 120" preserveAspectRatio="none">
                    <defs><filter id="blur2y"><feGaussianBlur in="SourceGraphic" stdDeviation="2" /></filter></defs>
                    <path d="M0,40 Q100,10 200,40 T400,40 L400,120 L0,120 Z" fill="#5a1a5a" filter="url(#blur2y)"/>
                    <path d="M0,50 Q100,30 200,50 T400,50 L400,120 L0,120 Z" fill="#8b3a7a"/>
                    <path d="M0,60 Q100,50 200,60 T400,60 L400,120 L0,120 Z" fill="#c04090"/>
                </svg>
            </div>
            <div class="save-badge">Save 30%</div>
        </div>
        <div class="card-content">
            <div class="plan-name">Creator Plan</div>
            <div class="plan-description">Unlimited small teams that need more flexibility and downloadable content</div>
            <div class="pricing"><span class="price">$550.00</span><span class="period">/year</span></div>
            <button class="cta-button featured">Upgrade</button>
            <div class="plan-section">
                <div class="section-title">Plan Limits</div>
                <ul class="feature-list">
                    <li class="feature-item"><span class="checkmark"></span>1 editor, 5 guest commenters</li>
                    <li class="feature-item"><span class="checkmark"></span>360 video minutes per year</li>
                </ul>
            </div>
            <div class="plan-section">
                <div class="section-title">Everything in Starter Plus...</div>
                <ul class="feature-list">
                    <li class="feature-item"><span class="checkmark"></span>Selected industry avatars</li>
                    <li class="feature-item"><span class="checkmark"></span>5 personal avatars</li>
                    <li class="feature-item"><span class="checkmark"></span>Premium voices</li>
                    <li class="feature-item"><span class="checkmark"></span>Custom fonts</li>
                    <li class="feature-item"><span class="checkmark"></span>Branded share page</li>
                    <li class="feature-item"><span class="checkmark"></span>Synthesis API</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Enterprise Plan Yearly -->
    <div class="card" data-plan="yearly">
        <div class="card-header">
            <div class="card-bg">
                <svg class="svg-bg" viewBox="0 0 400 120" preserveAspectRatio="none">
                    <defs><filter id="blur3y"><feGaussianBlur in="SourceGraphic" stdDeviation="2" /></filter></defs>
                    <path d="M0,40 Q100,10 200,40 T400,40 L400,120 L0,120 Z" fill="#1a4a3a" filter="url(#blur3y)"/>
                    <path d="M0,50 Q100,30 200,50 T400,50 L400,120 L0,120 Z" fill="#2d6b5a"/>
                    <path d="M0,60 Q100,50 200,60 T400,60 L400,120 L0,120 Z" fill="#4a8a7a"/>
                </svg>
            </div>
            <div class="save-badge">Save 30%</div>
        </div>
        <div class="card-content">
            <div class="plan-name">Enterprise Plan</div>
            <div class="plan-description">Content creators, marketers, and most professional businesses producing video content regularly</div>
            <div class="pricing"><span class="price">$950.00</span><span class="period">/year</span></div>
            <button class="cta-button featured">Book Demo</button>
            <div class="plan-section">
                <div class="section-title">Plan Limits</div>
                <ul class="feature-list">
                    <li class="feature-item"><span class="checkmark"></span>Custom no. of editors and guests</li>
                    <li class="feature-item"><span class="checkmark"></span>Unlimited video minutes</li>
                </ul>
            </div>
            <div class="plan-section">
                <div class="section-title">Everything in Creator Plus...</div>
                <ul class="feature-list">
                    <li class="feature-item"><span class="checkmark"></span>All industry avatars</li>
                    <li class="feature-item"><span class="checkmark"></span>Unlimited personal avatars</li>
                    <li class="feature-item"><span class="checkmark"></span>Branded avatars (paid add-on)</li>
                    <li class="feature-item"><span class="checkmark"></span>White labeling</li>
                    <li class="feature-item"><span class="checkmark"></span>Shared workspace</li>
                    <li class="feature-item"><span class="checkmark"></span>SAML SSO</li>
                </ul>
            </div>
        </div>
    </div>
</div>

    </div>
@include('include.footer')

<script>
    const monthlyBtn = document.getElementById('monthlyBtn');
    const yearlyBtn = document.getElementById('yearlyBtn');
    const cards = document.querySelectorAll('.card');

    // Show monthly by default on page load
    window.addEventListener('load', () => {
        cards.forEach(card => {
            if (card.dataset.plan === 'monthly') {
                card.style.display = 'block';
                card.classList.add('show');
            } else {
                card.style.display = 'none';
            }
        });
    });

    monthlyBtn.addEventListener('click', () => {
        monthlyBtn.classList.add('active');
        yearlyBtn.classList.remove('active');
        cards.forEach(card => {
            if (card.dataset.plan === 'monthly') {
                card.style.display = 'block';
                card.classList.add('show');
            } else {
                card.style.display = 'none';
                card.classList.remove('show');
            }
        });
    });

    yearlyBtn.addEventListener('click', () => {
        yearlyBtn.classList.add('active');
        monthlyBtn.classList.remove('active');
        cards.forEach(card => {
            if (card.dataset.plan === 'yearly') {
                card.style.display = 'block';
                card.classList.add('show');
            } else {
                card.style.display = 'none';
                card.classList.remove('show');
            }
        });
    });
</script>

</body>
</html>
