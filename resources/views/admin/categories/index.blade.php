@include('admin.header')
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Categories</h5>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-info mb-3">Add New Category</a>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Page Link</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($categories as $cat)
              <tr>
                <td>{{ $cat->id }}</td>
                <td>
                  @if($cat->image)
                    <img src="{{ asset($cat->image) }}" width="60" height="60" style="object-fit:cover; border-radius:5px;">
                  @else
                    N/A
                  @endif
                </td>
                <td>{{ $cat->name }}</td>
                <td>{{ $cat->slug }}</td>
                <td>
                  @if($cat->page_link)
                    <a href="{{ $cat->page_link }}" target="_blank">{{ $cat->page_link }}</a>
                  @else
                    N/A
                  @endif
                </td>
                <td>
                  <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-sm btn-primary">Edit</a>
                  <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this category?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        {{ $categories->links() }}
      </div>
    </div>
  </div>
</div>
@include('admin.footer')
