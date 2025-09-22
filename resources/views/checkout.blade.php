<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DOWNLIX - CHECKOUT</title>

  <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

  <!-- Stripe JS -->
  <script src="https://js.stripe.com/v3/"></script>
  <!-- PayPal SDK -->
  <script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID') }}&currency=USD"></script>

  <style>
    :root{
      --bg:#06060a;
      --card:#0e0f14;
      --muted:#bfc4cc;
      --neon-purple:#8b5cf6;
      --neon-cyan:#06b6d4;
      --neon-pink:#ff2d95;
      --glass: rgba(255,255,255,0.03);
    }
    body {
      background:linear-gradient(135deg, rgba(26,26,46,0.8), rgba(22,33,62,0.8), rgba(15,52,96,0.8)),
      url('/img/5.png') center/cover no-repeat;
      color: var(--muted); margin:0;
    }
    .checkout-card {
      max-width: 1100px;
      margin: 40px auto;
      display: flex;
      flex-wrap: wrap;
      border-radius: 16px;
      background: linear-gradient(135deg, rgba(26,26,46,0.8), rgba(22,33,62,0.8), rgba(15,52,96,0.8));
      border: 1px solid var(--glass);
      box-shadow: 0 8px 30px rgba(0,0,0,0.5);
      overflow: hidden;
    }
    .checkout-left, .checkout-right { padding: 30px; flex: 1; }
    .checkout-left { border-right: 1px solid var(--glass); }
    h2.section-title { color: var(--neon-cyan); margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    table th, table td { padding: 12px; text-align: left; }
    table th { color: var(--neon-pink); border-bottom: 1px solid var(--glass); }
    table td { color: #fff; border-bottom: 1px solid var(--glass); }
    .order-summary {
      padding: 20px;
      background: var(--glass);
      border-radius: 10px;
      color: #fff;
    }
    .form-label { display:block; margin-bottom:6px; color: var(--neon-cyan); font-size:14px; }
    .form-input {
      width: 100%; padding: 10px; border-radius: 8px;
      border: 1px solid var(--glass); background: transparent; color: #fff;
      margin-bottom: 15px;
    }
    .form-input:focus {
      border-color: var(--neon-cyan); outline: none; box-shadow: 0 0 12px var(--neon-purple);
    }
    .btn-neon {
      width: 100%; padding: 14px; border-radius: 10px; font-weight: bold;
      border: none; background: linear-gradient(90deg,var(--neon-pink),var(--neon-purple));
      color: #fff; cursor: pointer; transition: 0.3s;
    }
    .btn-neon:hover { opacity: 0.9; transform: translateY(-2px); }
    @media(max-width: 900px) {
      .checkout-card { flex-direction: column; }
      .checkout-left { border-right: none; border-bottom: 1px solid var(--glass); }
    }
    .btn-remove {
      display: inline-block;
      padding: 8px 16px;
      background: linear-gradient(90deg, var(--neon-pink), var(--neon-purple));
      color: #fff;
      font-size: 14px;
      font-weight: 600;
      text-align: center;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s ease;
    }
    .btn-remove:hover {
      background: linear-gradient(90deg, var(--neon-purple), var(--neon-cyan));
      transform: translateY(-2px) scale(1.05);
      box-shadow: 0 0 12px var(--neon-pink);
    }
    #paypal-button-container { margin-top: 20px; }
    .paypal-heading {
      color: #06b6d4;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
      border-bottom: 2px solid #f97316;
      padding-bottom: 0.5rem;
      margin-top: 2rem;
      margin-bottom: 1rem;
      text-align: center;
    }
    #card-element {
      padding: 12px;
      border: 1px solid var(--glass);
      border-radius: 8px;
      background: transparent;
      color: #fff;
      margin-bottom: 15px;
    }
    #card-element:focus {
      border-color: var(--neon-cyan);
      outline: none;
      box-shadow: 0 0 12px var(--neon-purple);
    }

    /* Stripe Loader */
    #stripe-loader {
      display:none;
      position:fixed;
      top:0;
      left:0;
      width:100%;
      height:100%;
      background:rgba(0,0,0,0.85);
      color:#fff;
      font-size:28px;
      font-weight:bold;
      z-index:9999;
      display:flex;
      justify-content:center;
      align-items:center;
      flex-direction:column;
    }
    #stripe-loader i {
      font-size:48px;
      margin-bottom:15px;
      color:#06b6d4;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg);}
      100% { transform: rotate(360deg);}
    }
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
                <span class="title-pink">CHECKOUT</span>
                <h3 class="">DOWNLIX &gt; CHECKOUT</h3>
            </h1>
        </div>
    </div>
  </section>

  <!-- Checkout Card -->
  <div class="checkout-card">
    <!-- Left Cart -->
    <div class="checkout-left">
      <h2 class="section-title"><i class="fas fa-shopping-cart"></i> Your Cart</h2>
      <table>
        <thead>
          <tr>
            <th>Title</th>
            <th>Type</th>
            <th>Price</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="cart-body">
          @forelse($cart as $id => $item)
            <tr>
              <td>{{ $item['title'] }}</td>
              <td>{{ $item['type'] }}</td>
              <td class="price">{{ $item['price'] }}</td>
              <td>
                <form action="{{ route('cart.remove',$id) }}" method="POST" style="display:inline;">
                  @csrf
                  <button type="submit" class="btn-remove">Remove</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4">Your cart is empty.</td></tr>
          @endforelse
        </tbody>
      </table>

      <div class="order-summary">
        <p>Subtotal: <span id="subtotal">0</span> USD</p>
        <h4>Total: <span id="total">0</span> USD</h4>
      </div>

      <h2 class="paypal-heading mt-8 mb-4 text-2xl sm:text-3xl font-bold text-neon-cyan border-b-2 border-orange-500 pb-2">
        Or Pay with PayPal
      </h2>

      <div id="paypal-button-container"></div>
    </div>

    <!-- Right Payment -->
    
    <div class="checkout-right">
      <h2 class="section-title">Payment Details</h2>
      <div class="stripe-info" style="margin-bottom:20px; padding:15px; background: rgba(255,255,255,0.05); border-radius:8px; border:1px solid var(--glass); color:#fff;">
  <h4 style="color: var(--neon-cyan); margin-bottom:8px;">Pay securely via Stripe</h4>
  
</div>

      <!-- Stripe Card Form -->
      <form action="{{ route('checkout.pay') }}" method="POST" id="card-payment-form">
        @csrf
        <label class="form-label">Name</label>
        <input type="text" class="form-input" name="name" value="{{ Auth::check() ? Auth::user()->name : '' }}" required>

        <label class="form-label">Email</label>
        <input type="email" class="form-input" name="email" value="{{ Auth::check() ? Auth::user()->email : '' }}" required>

        <label class="form-label">Card Details</label>
        <div id="card-element"></div>
        <div id="card-errors" role="alert" style="color:#ff2d95; margin-top:5px;"></div>

        <form action="{{ route('stripePayment') }}" method="POST">
    @csrf
    <button type="submit" class="btn-neon mt-2">Pay with Stripe</button>
</form>

      </form>
    </div>
  </div>

  @include('include.footer')

  <script>
    // Update cart totals
    function updateCart() {
      let rows = document.querySelectorAll("#cart-body tr");
      let subtotal = 0;
      rows.forEach(row => {
        let priceCell = row.querySelector(".price");
        if(priceCell){
          let price = parseFloat(priceCell.textContent);
          subtotal += price;
        }
      });
      document.getElementById("subtotal").textContent = subtotal.toFixed(2);
      document.getElementById("total").textContent = subtotal.toFixed(2);
    }
    updateCart();

    // PayPal Integration
    document.addEventListener("DOMContentLoaded", function() {
      let totalAmount = parseFloat(document.getElementById('total').textContent) || 0;

      paypal.Buttons({
          style: { shape: 'rect', color: 'gold', layout: 'vertical', label: 'paypal' },
          createOrder: function(data, actions) {
              return actions.order.create({
                  purchase_units: [{
                      amount: { value: totalAmount.toFixed(2) }
                  }]
              });
          },
          onApprove: function(data, actions) {
              return actions.order.capture().then(function(details) {
                  alert(`Payment successful! Thank you, ${details.payer.name.given_name}.`);
                  window.location.href = "/checkout/success";
              });
          },
          onError: function(err) {
              console.error("PayPal error:", err);
              alert("Something went wrong with PayPal payment.");
          }
      }).render('#paypal-button-container');
    });

    // Stripe Integration with Loader
    document.addEventListener("DOMContentLoaded", function() {
      var stripe = Stripe('{{ env("STRIPE_PUBLIC_KEY") }}');
      var elements = stripe.elements();
      var style = {
        base: {
          color: '#fff',
          fontSize: '16px',
          '::placeholder': { color: '#bfc4cc' }
        },
        invalid: { color: '#ff2d95', iconColor: '#ff2d95' }
      };
      var card = elements.create('card', {style: style});
      card.mount('#card-element');

      var form = document.getElementById('card-payment-form');
      form.addEventListener('submit', function(event){
        event.preventDefault();

        

        stripe.createToken(card, { name: document.querySelector('input[name="name"]').value }).then(function(result){
          if(result.error){
            document.getElementById('card-errors').textContent = result.error.message;
            
          } else {
            var hiddenInput = document.createElement('input');
            hiddenInput.setAttribute('type','hidden');
            hiddenInput.setAttribute('name','stripeToken');
            hiddenInput.setAttribute('value',result.token.id);
            form.appendChild(hiddenInput);
            form.submit(); // submit form to your Laravel route
          }
        });
      });
    });
  </script>

</body>
</html>
