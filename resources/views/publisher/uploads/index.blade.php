@include('publisher.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">My Uploads</h5>

        <a href="{{ route('publisher.uploads.create') }}" class="btn btn-info mb-3">Add New Upload</a>

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Thumbnail</th>
                <th>Title</th>
                <th>Description</th>
                <th>Category</th>
                <th>Sub Category</th>
                <th>Type</th>
                <th>Price</th>
                <th>Commission</th>
                <th>Sample Images</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($uploads as $index => $upload)
                <tr>
                  <td>{{ $index + 1 }}</td>
                  
                  <!-- Thumbnail -->
                  <td>
                    @if($upload->thumbnail)
                      <img src="{{ asset($upload->thumbnail) }}" width="60" height="60" style="object-fit:cover;" alt="thumb">
                    @else
                      <span class="text-muted">No Thumbnail</span>
                    @endif
                  </td>

                  <td>{{ $upload->title }}</td>

                  <!-- Description -->
                  <td>{{ Str::limit($upload->description, 15, '...') ?? 'No Description' }}</td>

                  <!-- Category & Subcategory -->
                  <td>{{ $upload->category->name ?? 'N/A' }}</td>
                  <td>{{ $upload->subcategory->name ?? 'N/A' }}</td>

                  <td>{{ $upload->type }}</td>
                  <td>${{ number_format($upload->price,2) }}</td>

                  <!-- Admin Commission -->
                  <td>
                    @php
                      $commission = $upload->price * ($upload->admin_commission_percent ?? 0) / 100;
                    @endphp
                    ${{ number_format($commission, 2) }} ({{ $upload->admin_commission_percent ?? 0 }}%)
                  </td>

                  <!-- Sample Images -->
                  <td>
                    @if($upload->sample_images)
                      @foreach(json_decode($upload->sample_images, true) as $sample)
                        <img src="{{ asset($sample) }}" width="40" height="40" style="object-fit:cover; margin-right:3px;" alt="sample">
                      @endforeach
                    @else
                      <span class="text-muted">No Samples</span>
                    @endif
                  </td>

                  <td>
                    <span class="badge badge-{{ $upload->status === 'approved' ? 'success' : ($upload->status === 'pending' ? 'warning' : 'danger') }}">
                      {{ ucfirst($upload->status) }}
                    </span>
                  </td>

                  <td>
                    <a href="{{ route('publisher.uploads.edit', $upload->id) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('publisher.uploads.destroy', $upload->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this upload?');">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>

          <!-- Pagination -->
          {{ $uploads->links() }}
        </div>

      </div>
    </div>
  </div>
</div>

@include('publisher.footer')
