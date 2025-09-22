@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Publishers</h5>

        <form class="form-inline mb-3" method="GET">
          <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control mr-2" placeholder="Search name/email">
          <button class="btn btn-info">Search</button>
        </form>

        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th><th>Name</th><th>Email</th><th>Join Date</th><th>Status</th>
                <th>Total Uploads</th><th>Total Earnings</th><th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($publishers as $index => $pub)
                <tr>
                  <td>{{ $index + 1 }}</td> <!-- Auto-number -->
                  <td>{{ $pub->user->name }}</td>
                  <td>{{ $pub->user->email }}</td>
                  <td>{{ $pub->user->created_at->format('Y-m-d') }}</td>
                  <td>
                    <span class="badge badge-{{ $pub->status === 'active' ? 'success' : ($pub->status === 'pending' ? 'warning' : 'danger') }}">
                      {{ ucfirst($pub->status) }}
                    </span>
                  </td>
                  <td>{{ $pub->uploads()->count() }}</td>
                  <td>
                    @php
                      $earn = \App\Models\Purchase::whereHas('upload', function($q) use($pub){ $q->where('publisher_id',$pub->id); })->sum('price');
                    @endphp
                    ${{ number_format($earn,2) }}
                  </td>
                  <td>
                    <a href="{{ route('admin.publishers.show', $pub->id) }}" class="btn btn-sm btn-primary">View</a>

                    <form action="{{ route('admin.publishers.status', $pub->id) }}" method="POST" style="display:inline-block;">
                      @csrf
                      <input type="hidden" name="action" value="{{ $pub->status !== 'active' ? 'activate' : 'suspend' }}">
                      <button class="btn btn-sm btn-{{ $pub->status !== 'active' ? 'success' : 'warning' }}">
                        {{ $pub->status !== 'active' ? 'Activate' : 'Suspend' }}
                      </button>
                    </form>

                    <form action="{{ route('admin.publishers.destroy', $pub->id) }}" method="POST" onsubmit="return confirm('Delete publisher?');" style="display:inline-block;">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{ $publishers->links() }}
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
