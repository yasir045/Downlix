@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Purchases</h5>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Item</th>
                <th>Price</th>
                <th>Status</th>
                <th>Purchased At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($purchases as $index => $purchase)
                <tr>
                  <td>{{ $index + 1 }}</td> <!-- Sequential number -->
                  <td>{{ $purchase->user->name }}<br>
                      <small>{{ $purchase->user->email }}</small>
                  </td>
                  <td>
                    {{ $purchase->item_title }}
                    <small class="text-muted">({{ $purchase->item_type ?? 'N/A' }})</small>
                  </td>
                  <td>${{ number_format($purchase->price,2) }}</td>
                  <td>
                    <span class="badge badge-{{ $purchase->payment_status === 'paid' ? 'success' : 'warning' }}">
                      {{ ucfirst($purchase->payment_status) }}
                    </span>
                  </td>
                 <td>
    {{ $purchase->purchased_at 
        ? date('Y-m-d H:i', strtotime($purchase->purchased_at)) 
        : '-' 
    }}
</td>

                  <td>
                    @if($purchase->payment_status !== 'paid')
                      <form action="{{ route('admin.purchases.paid',$purchase->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button class="btn btn-sm btn-success" onclick="return confirm('Mark as Paid?')">
                          Mark Paid
                        </button>
                      </form>
                    @endif

                    <form action="{{ route('admin.purchases.destroy',$purchase->id) }}" method="POST" style="display:inline-block;">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this purchase?')">
                        Delete
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{ $purchases->links() }}
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
