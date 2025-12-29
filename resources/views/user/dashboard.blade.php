@include('user.header') {{-- User navbar/header --}}

<style>
  :root {
    --neon-cyan: #00f7ff;
    --neon-pink: #e91e63;
    --neon-green: #39ff14;
    --dark-bg: #0b0c2a;
  }

  body {
    background: var(--dark-bg);
    color: #fff;
  }

  .card {
    background: transparent !important;
   
    box-shadow: 0 0 15px rgba(233, 30, 99, 0.3);
    transition: all 0.3s ease-in-out;
    padding: 15px;
  }

  .card:hover {
    box-shadow: 0 0 25px rgba(0, 247, 255, 0.7),
                0 0 35px rgba(233, 30, 99, 0.7);
    transform: translateY(-3px);
  }

  .progress-bar {
    background: linear-gradient(90deg, var(--neon-cyan), var(--neon-pink));
  }

  .fa {
    text-shadow: 0 0 8px rgba(0, 247, 255, 0.8);
  }
</style>

<div class="content-wrapper">
  <div class="container-fluid">
    <h3 class="mb-4" style="color:var(--neon-cyan);">User Dashboard</h3>

    <div class="row row-group m-0">

  <!-- Total Purchases -->
  <div class="col-12 col-lg-4 ">
    <div class="card">
      <h5 class="mb-0" style="color:var(--neon-cyan);">
        {{ $totalOrders ?? 0 }}
        <span class="float-right"><i class="fa fa-shopping-cart"></i></span>
      </h5>
      <div class="progress my-3" style="height:3px;">
        <div class="progress-bar" style="width:100%"></div>
      </div>
      <p class="mb-0 small-font">Total Purchases</p>
    </div>
  </div>

  <!-- Total Spent -->
  <div class="col-12 col-lg-4 ">
    <div class="card">
      <h5 class="mb-0" style="color:var(--neon-green);">
        ${{ number_format($totalSpent ?? 0, 2) }}
        <span class="float-right"><i class="fa fa-dollar-sign"></i></span>
      </h5>
      <div class="progress my-3" style="height:3px;">
        <div class="progress-bar" style="width:100%"></div>
      </div>
      <p class="mb-0 small-font">Total Spent</p>
    </div>
  </div>

  <!-- Total Downloads -->
  <div class="col-12 col-lg-4 ">
    <div class="card">
      <h5 class="mb-0" style="color:var(--neon-pink);">
        {{ $totalDownloads ?? 0 }}
        <span class="float-right"><i class="fa fa-download"></i></span>
      </h5>
      <div class="progress my-3" style="height:3px;">
        <div class="progress-bar" style="width:100%"></div>
      </div>
      <p class="mb-0 small-font">Total Downloads</p>
    </div>
  </div>

</div>


    <!-- Charts -->
    <div class="row mt-4">
      <!-- Chart 1: Orders Last 7 Days -->
      <div class="col-12 col-md-6">
        <div class="card">
          <div class="card-header" style="color:var(--neon-cyan); font-weight:bold;">
            📈 Orders Last 7 Days
          </div>
          <div class="card-body">
            <canvas id="ordersChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Chart 2: Spending Last 7 Days -->
      <div class="col-12 col-md-6">
        <div class="card">
          <div class="card-header" style="color:var(--neon-green); font-weight:bold;">
            💰 Spending Last 7 Days
          </div>
          <div class="card-body">
            <canvas id="spendingChart"></canvas>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Orders Chart
  const ordersCtx = document.getElementById('ordersChart').getContext('2d');
  new Chart(ordersCtx, {
    type: 'line',
    data: {
      labels: {!! json_encode($labels) !!},
      datasets: [{
        label: 'Orders',
        data: {!! json_encode($ordersData) !!},
        borderColor: 'var(--neon-cyan)',
        backgroundColor: 'rgba(0,247,255,0.2)',
        tension: 0.4,
        fill: true,
        pointBackgroundColor: 'var(--neon-pink)',
        pointBorderColor: '#fff',
        pointRadius: 5,
        pointHoverRadius: 7
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { labels: { color: '#fff' } } },
      scales: {
        x: { ticks: { color: '#ccc' }, grid: { color: 'rgba(255,255,255,0.1)' } },
        y: { ticks: { color: '#ccc' }, grid: { color: 'rgba(255,255,255,0.1)' } }
      }
    }
  });

  // Spending Chart
  const spendingCtx = document.getElementById('spendingChart').getContext('2d');
  new Chart(spendingCtx, {
    type: 'line',
    data: {
      labels: {!! json_encode($labels) !!},
      datasets: [{
        label: 'Spent ($)',
        data: {!! json_encode($spendingData) !!},
        borderColor: 'var(--neon-green)',
        backgroundColor: 'rgba(57,255,20,0.2)',
        tension: 0.4,
        fill: true,
        pointBackgroundColor: 'var(--neon-pink)',
        pointBorderColor: '#fff',
        pointRadius: 5,
        pointHoverRadius: 7
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { labels: { color: '#fff' } } },
      scales: {
        x: { ticks: { color: '#ccc' }, grid: { color: 'rgba(255,255,255,0.1)' } },
        y: { ticks: { color: '#ccc' }, grid: { color: 'rgba(255,255,255,0.1)' } }
      }
    }
  });
</script>
@include('user.footer')