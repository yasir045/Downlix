@include('admin.header')
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Subcategories</h5>
        <a href="{{ route('admin.subcategories.create') }}" class="btn btn-info mb-3">Add New Subcategory</a>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Image</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Category</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
  @foreach($subcategories as $sub)
  <tr>
    <td>{{ $loop->iteration }}</td> <!-- Simple number -->
    <td>
      @if($sub->image)
        <img src="{{ asset($sub->image) }}" width="60" height="60" style="object-fit:cover; border-radius:5px;">
      @else
        N/A
      @endif
    </td>
    <td>{{ $sub->name }}</td>
    <td>{{ $sub->slug }}</td>
    <td>{{ $sub->category->name ?? 'N/A' }}</td>
    <td>
      <a href="{{ route('admin.subcategories.edit', $sub->id) }}" class="btn btn-sm btn-primary">Edit</a>
      <form action="{{ route('admin.subcategories.destroy', $sub->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this subcategory?');">
        @csrf @method('DELETE')
        <button class="btn btn-sm btn-danger">Delete</button>
      </form>
    </td>
  </tr>
  @endforeach
</tbody>

          </table>
        </div>

        {{ $subcategories->links() }}
      </div>
    </div>
  </div>
</div>
@include('admin.footer')
