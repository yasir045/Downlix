@include('admin.header')
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">All Blogs</h5>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary mb-3">Add Blog</a>

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
          <thead>
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Category</th>
              <th>Date</th>
              <th>Image</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($blogs as $blog)
            <tr>
              <td>{{ $blog->id }}</td>
              <td>{{ $blog->title }}</td>
              <td>{{ $blog->category->name ?? 'N/A' }}</td>
              <td>{{ \Carbon\Carbon::parse($blog->date)->format('Y-m-d') }}</td>
              <td>
                @if($blog->image)
                  <img src="{{ asset($blog->image) }}" width="60" alt="{{ $blog->title }}">
                @else
                  <span>No Image</span>
                @endif
              </td>
              <td>
                <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" style="display:inline-block;">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>

      </div>
    </div>
  </div>
</div>
@include('admin.footer')
