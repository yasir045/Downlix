@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Customers</h5>

        <form class="form-inline mb-3" method="GET">
          <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control mr-2" placeholder="Search name/email">
          <button class="btn btn-info">Search</button>
        </form>

        @if(session('success')) 
          <div class="alert alert-success">{{ session('success') }}</div> 
        @endif

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th><th>Name</th><th>Email</th><th>Join Date</th><th>Status</th>
                <th>Total Downloads</th><th>Total Spent</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($customers as $index => $cust)
                <tr>
                  <td>{{ $index + 1 }}</td> <!-- Auto-number -->
                  <td>{{ $cust->name }}</td>
                  <td>{{ $cust->email }}</td>
                  <td>{{ $cust->created_at->format('Y-m-d') }}</td>
                  <td>
                    <span class="badge badge-{{ $cust->status === 'active' ? 'success' : ($cust->status === 'pending' ? 'warning' : 'danger') }}">
                      {{ ucfirst($cust->status) }}
                    </span>
                  </td>
                  <td>{{ $cust->downloads()->count() }}</td>
                  <td>
                    @php
                      $spent = \App\Models\Purchase::where('user_id',$cust->id)->sum('price');
                    @endphp
                    ${{ number_format($spent,2) }}
                  </td>
                  <td>
                    <a href="{{ route('admin.customers.show', $cust->id) }}" class="btn btn-sm btn-primary">View</a>

                    <form action="{{ route('admin.customers.status', $cust->id) }}" method="POST" style="display:inline-block;">
                      @csrf
                      <input type="hidden" name="action" value="{{ $cust->status !== 'active' ? 'activate' : 'suspend' }}">
                      <button class="btn btn-sm btn-{{ $cust->status !== 'active' ? 'success' : 'warning' }}">
                        {{ $cust->status !== 'active' ? 'Activate' : 'Suspend' }}
                      </button>
                    </form>

                    <form action="{{ route('admin.customers.destroy', $cust->id) }}" method="POST" onsubmit="return confirm('Delete customer?');" style="display:inline-block;">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{ $customers->links() }}
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
