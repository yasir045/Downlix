@include('admin.header')
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Edit Category</h5>

        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" value="{{ $category->slug }}" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            @if($category->image)
              <img src="{{ asset($category->image) }}" width="100" class="mt-2">
            @endif
          </div>

          <div class="form-group">
            <label>Page Link</label>
            <input type="text" name="page_link" value="{{ $category->page_link }}" class="form-control" placeholder="https://example.com/category-page" required>
          </div>

          <button type="submit" class="btn btn-success mt-2">Update</button>
        </form>
      </div>
    </div>
  </div>
</div>
@include('admin.footer')
