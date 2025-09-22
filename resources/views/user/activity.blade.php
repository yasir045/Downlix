@include('user.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <h3 style="color:var(--neon-cyan);">My Activity</h3>
    <div class="card mt-3">
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
        <tr>
            <th>#</th>
            <th>Type</th>
            <th>Description</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($activities as $activity)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $activity->type }}</td>
            <td>{{ $activity->description }}</td>
            <td>{{ $activity->created_at->format('d M Y, h:i A') }}</td>
            <td>
                <form action="{{ route('user.activity.delete', $activity->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
        </table>
        {{ $activities->links('pagination::bootstrap-4') }}
      </div>
    </div>
  </div>
</div>

@include('user.footer')
