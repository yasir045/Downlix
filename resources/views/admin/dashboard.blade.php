@include('admin.header')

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
    border: 1px solid rgba(0, 247, 255, 0.4);
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(233, 30, 99, 0.3);
    transition: all 0.3s ease-in-out;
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
    <h3 class="mb-4" style="color:var(--neon-cyan);">Super Admin Dashboard</h3>

    <!-- Top Stats -->
    <div class="row row-group m-0">

      <!-- Users -->
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="mb-0" style="color:var(--neon-cyan);">
            {{ $totalUsers ?? 0 }}
            <span class="float-right"><i class="fa fa-users"></i></span>
          </h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:{{ $maxValue > 0 ? ($totalUsers / $maxValue) * 100 : 0 }}%"></div>
          </div>
          <p class="mb-0 small-font">Total Users</p>
        </div>
      </div>

      <!-- Publishers -->
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="mb-0" style="color:var(--neon-green);">
            {{ $totalPublishers ?? 0 }}
            <span class="float-right"><i class="fa fa-user-circle"></i></span>
          </h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:{{ $maxValue > 0 ? ($totalPublishers / $maxValue) * 100 : 0 }}%"></div>
          </div>
          <p class="mb-0 small-font">Total Publishers</p>
        </div>
      </div>

      <!-- Customers -->
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="mb-0" style="color:var(--neon-pink);">
            {{ $totalCustomers ?? 0 }}
            <span class="float-right"><i class="fa fa-user"></i></span>
          </h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:{{ $maxValue > 0 ? ($totalCustomers / $maxValue) * 100 : 0 }}%"></div>
          </div>
          <p class="mb-0 small-font">Total Customers</p>
        </div>
      </div>

      <!-- Uploads -->
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="mb-0" style="color:#ff4c4c;">
            {{ $totalUploads ?? 0 }}
            <span class="float-right"><i class="fa fa-upload"></i></span>
          </h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar" style="width:{{ $maxValue > 0 ? ($totalUploads / $maxValue) * 100 : 0 }}%"></div>
          </div>
          <p class="mb-0 small-font">Total Uploads</p>
        </div>
      </div>

    </div>
    <!-- End Top Stats -->

    <!-- Charts Row -->
    <div class="row">
      <!-- Site Traffic -->
      <div class="col-md-6">
        <div class="card mt-4">
          <div class="card-header border-0" style="color:var(--neon-cyan); font-weight:bold;">
            🌍 Site Traffic
          </div>
          <div class="card-body">
            <canvas id="trafficChart"></canvas>
          </div>
        </div>
      </div>

      <!-- Weekly Sales -->
      <div class="col-md-6">
        <div class="card mt-4">
          <div class="card-header border-0" style="color:var(--neon-cyan); font-weight:bold;">
            📊 Uploads by Status
          </div>
          <div class="card-body">
            <canvas id="uploadsChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Calendar -->
    <div class="mt-3">
      <div id="calendar"></div>
    </div>

  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Traffic Chart
  new Chart(document.getElementById('trafficChart'), {
    type: 'line',
    data: {
      labels: ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"],
      datasets: [{
        label: "Visitors",
        data: [5,7,6,8,10,12,15],
        borderColor: 'var(--neon-cyan)',
        backgroundColor: 'rgba(0,247,255,0.2)',
        fill: true,
        tension: 0.4,
        pointBackgroundColor: 'var(--neon-pink)',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 5,
        pointHoverRadius: 7
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { labels: { color: '#fff' } },
      },
      scales: {
        x: { ticks: { color: '#ccc' }, grid: { color: 'rgba(255,255,255,0.1)' }},
        y: { ticks: { color: '#ccc' }, grid: { color: 'rgba(255,255,255,0.1)' }}
      }
    }
  });

new Chart(document.getElementById('uploadsChart'), {
  type: 'bubble',
  data: {
    datasets: [
      {
        label: 'Approved',
        data: [{ 
          x: 1, 
          y: {{ $uploadsByStatus['approved'] ?? 0 }}, 
          r: ({{ $uploadsByStatus['approved'] ?? 0 }}) + 5 
        }],
        backgroundColor: 'rgba(0,247,255,0.6)',
        borderColor: '#00f7ff',
        borderWidth: 2
      },
      {
        label: 'Pending',
        data: [{ 
          x: 2, 
          y: {{ $uploadsByStatus['pending'] ?? 0 }}, 
          r: ({{ $uploadsByStatus['pending'] ?? 0 }}) + 5 
        }],
        backgroundColor: 'rgba(233,30,99,0.6)',
        borderColor: '#e91e63',
        borderWidth: 2
      },
      {
        label: 'Rejected',
        data: [{ 
          x: 3, 
          y: {{ $uploadsByStatus['rejected'] ?? 0 }}, 
          r: ({{ $uploadsByStatus['rejected'] ?? 0 }}) + 5 
        }],
        backgroundColor: 'rgba(255,255,255,0.6)',
        borderColor: '#ffffff',
        borderWidth: 2
      }
    ]
  },
  options: {
    responsive: true,
    plugins: {
      legend: {
        labels: { color: '#fff' },
        position: 'bottom'
      },
      tooltip: {
        callbacks: {
          label: function(ctx) {
            return ctx.dataset.label + ": " + ctx.raw.y + " uploads";
          }
        }
      }
    },
    scales: {
      x: { 
        ticks: { color: '#fff' }, 
        grid: { color: 'rgba(255,255,255,0.1)' },
        title: { display: true, text: 'Status', color: '#fff' }
      },
      y: { 
        ticks: { color: '#fff' }, 
        grid: { color: 'rgba(255,255,255,0.1)' },
        title: { display: true, text: 'Uploads Count', color: '#fff' }
      }
    }
  }
});
</script>


<!--Start Back To Top Button-->
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
    <!--End Back To Top Button-->
	
	<!--Start footer-->
	<footer class="footer">
      <div class="container">
        <div class="text-center">
          Copyright © 2025 Downlix Admin
        </div>
      </div>
    </footer>
	<!--End footer-->
	
 
   
  </div><!--End wrapper-->

   {{-- Bootstrap core JavaScript --}}
  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
   <script src='assets/plugins/fullcalendar/js/moment.min.js'></script>
  <script src='assets/plugins/fullcalendar/js/fullcalendar.min.js'></script>
  <script src="assets/plugins/fullcalendar/js/fullcalendar-custom-script.js"></script>

  {{-- Simplebar JS --}}
  <script src="{{ asset('assets/plugins/simplebar/js/simplebar.js') }}"></script>

  {{-- Sidebar Menu JS --}}
  <script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>

  {{-- Loader Scripts --}}
  <script src="{{ asset('assets/js/jquery.loading-indicator.js') }}"></script>

  {{-- Custom Scripts --}}
  <script src="{{ asset('assets/js/app-script.js') }}"></script>


  {{-- Index JS --}}
  <script src="{{ asset('assets/js/index.js') }}"></script>
  @if(session('success'))
<script>
    window.onload = function() {
        showToast("{{ session('success') }}", "success");
    }
</script>
@endif

@if(session('error'))
<script>
    window.onload = function() {
        showToast("{{ session('error') }}", "error");
    }
</script>
@endif

<script>
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');

    // Create toast
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <span>${message}</span>
        <button class="close">&times;</button>
    `;

    // Close button event
    toast.querySelector('.close').addEventListener('click', () => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
    });

    container.appendChild(toast);

    // Auto remove
    setTimeout(() => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}
</script>

<style>
#toast-container {
    position: fixed;
    top: 1rem;
    right: 1rem;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.toast {
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-width: 250px;
    max-width: 300px;
    padding: 0.7rem 1rem;
    border-radius: 6px;
    color: #fff;
    font-family: sans-serif;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateX(120%);
    animation: slide-in 0.5s forwards;
}
.toast.success { background: #28a745; }
.toast.error { background: #dc3545; }
.toast .close {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 1rem;
    cursor: pointer;
}
.toast.hide {
    opacity: 0;
    transform: translateX(120%);
    transition: all 0.4s ease;
}
@keyframes slide-in {
    from { transform: translateX(120%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
</style>

</body>
</html>