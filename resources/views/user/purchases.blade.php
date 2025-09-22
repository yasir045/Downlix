@include('user.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <h3 style="color:var(--neon-cyan);">My Purchases</h3>

    <!-- Purchases Table -->
    <div class="card">
      <div class="card-body">
        <table class="table table-bordered mt-4">
          <thead>
            <tr>
              <th>#</th>
              <th>Product</th>
              <th>Type</th>
              <th>Price</th>
              <th>Status</th>
              <th>Purchased At</th>
            </tr>
          </thead>
          <tbody>
            @forelse($userOrders as $i => $order)
              <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $order->item_title }}</td>
                <td>{{ $order->item_type }}</td>
                <td>${{ number_format($order->price,2) }}</td>
                <td>{{ ucfirst($order->payment_status) }}</td>
                <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center">No purchases found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>

        {{ $userOrders->links('pagination::bootstrap-4') }}
      </div>
    </div>
  </div>
</div>

@include('user.footer')
