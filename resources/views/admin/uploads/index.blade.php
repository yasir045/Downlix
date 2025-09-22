@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">All Uploads</h5>

        <form class="form-inline mb-3" method="GET">
          <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control mr-2" placeholder="Search title/publisher">
          <button class="btn btn-info">Search</button>
        </form>

        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

        <div class="table-responsive">
        <table class="table table-hover">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Publisher</th>
            <th>Category</th>
            <th>Type</th>
            <th>Price</th>
            <th>Status</th>
            <th>Commission (%)</th> <!-- New column -->
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($uploads as $index => $upload)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $upload->title }}</td>
                <td>{{ $upload->publisher->user->name ?? 'N/A' }}</td>
                <td>{{ $upload->category->name ?? 'N/A' }}</td>
                <td>{{ $upload->type }}</td>
                <td>${{ number_format($upload->price,2) }}</td>
                <td>
                    <span class="badge badge-{{ $upload->status === 'approved' ? 'success' : ($upload->status === 'pending' ? 'warning' : 'danger') }}">
                        {{ ucfirst($upload->status) }}
                    </span>
                </td>

                <!-- Commission Column -->
                <td>
                    @if($upload->status === 'approved')
                        <form action="{{ route('admin.uploads.updateCommission', $upload->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="admin_commission_percent" 
       value="{{ $upload->admin_commission_percent ?? 0 }}" 
       min="0" max="100" step="0.01" 
       style="
           width: 70px;
           padding: 5px 10px;
           border-radius: 12px;
           border: 1px solid #555;
           background-color: #19214db2;
           color: #fff;
           font-weight: 500;
           text-align: center;
           transition: all 0.3s ease;
       "
       onfocus="this.style.borderColor='#9d00ff'; this.style.boxShadow='0 0 8px #9d00ff';" 
       onblur="this.style.borderColor='#555'; this.style.boxShadow='none';"
/>

                            <button class="btn btn-sm btn-primary">Update</button>
                        </form>
                    @else
                        {{ $upload->admin_commission_percent ?? 0 }}%
                    @endif
                </td>

                <!-- Actions Column -->
                <td>
                    @if($upload->status === 'pending')
                        <form action="{{ route('admin.uploads.status', $upload->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <input type="hidden" name="action" value="approve">
                            <input type="number" name="admin_commission_percent" value="0" min="0" max="100" step="0.01" style="width:70px;" />
                            <button class="btn btn-sm btn-success">Approve</button>
                        </form>

                        <form action="{{ route('admin.uploads.status', $upload->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            <input type="hidden" name="action" value="reject">
                            <button class="btn btn-sm btn-danger">Reject</button>
                        </form>
                    @endif

                    <form action="{{ route('admin.uploads.destroy', $upload->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>

            </tr>
        @endforeach
    </tbody>
</table>

        </div>

        {{ $uploads->links() }}
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
