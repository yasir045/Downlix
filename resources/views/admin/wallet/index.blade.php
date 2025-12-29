@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <h3>Admin Wallet</h3>

    <!-- Wallet Stats Cards -->
    <div class="row row-group m-0 mt-3">

      <!-- Wallet Balance -->
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="text-white mb-0 text-success">
            ${{ number_format($wallet->balance ?? 0,2) }}
            <span class="float-right"><i class="fa fa-wallet text-success"></i></span>
          </h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar bg-success" style="width:100%"></div>
          </div>
          <p class="mb-0 text-white small-font text-danger">Wallet Balance</p>
        </div>
      </div>

      <!-- Total Sales -->
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="text-white mb-0 text-info">
            ${{ number_format($totalSales,2) }}
            <span class="float-right"><i class="fa fa-shopping-cart text-info"></i></span>
          </h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar bg-info" style="width:100%"></div>
          </div>
          <p class="mb-0 text-white small-font text-danger">Total Sales</p>
        </div>
      </div>

      <!-- Total Commission -->
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="text-white mb-0 text-warning">
            {{ number_format($totalCommission,2) }}%
            <span class="float-right"><i class="fa fa-percentage text-warning"></i></span>
          </h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar bg-warning" style="width:100%"></div>
          </div>
          <p class="mb-0 text-white small-font text-danger">Total Commission</p>
        </div>
      </div>

      <!-- Total Withdraws -->
      <div class="col-12 col-lg-6 col-xl-3 border-light">
        <div class="card-body">
          <h5 class="text-white mb-0 text-danger">
            ${{ number_format($totalWithdraws ?? 0,2) }}
            <span class="float-right"><i class="fa fa-arrow-down text-danger"></i></span>
          </h5>
          <div class="progress my-3" style="height:3px;">
            <div class="progress-bar bg-danger" style="width:100%"></div>
          </div>
          <p class="mb-0 text-white small-font text-danger">Total Withdraws</p>
        </div>
      </div>

    </div>

    <!-- Purchases Table -->
    <table class="table table-bordered mt-4">
      <thead>
        <tr>
          <th>#</th>
          <th>Product</th>
          <th>Publisher</th>
          <th>Price</th>
          <th>Commission</th>
          <th>Publisher Earning</th>
          <th>Purchased At</th>
        </tr>
      </thead>
      <tbody>
        @foreach($purchases as $i => $p)
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $p->item_title }}</td>
            <td>{{ $p->upload->publisher->user->name ?? ($p->upload->publisher->name ?? 'N/A') }}</td>
            <td>${{ number_format($p->price,2) }}</td>
            <td>{{ number_format($p->commission,2) }}%</td>
            <td>${{ number_format($p->publisher_earning,2) }}</td>
            <td>{{ $p->created_at->format('Y-m-d H:i') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    {{ $purchases->links() }}
  </div>
</div>

@include('admin.footer')
