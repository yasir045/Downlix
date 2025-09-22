@include('admin.header')
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Add Category</h5>

        <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="form-group">
    <label>Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>

  <div class="form-group">
    <label>Slug</label>
    <input type="text" name="slug" class="form-control" required>
  </div>

  <div class="form-group">
    <label>Image</label>
    <input type="file" name="image" class="form-control" accept="image/*" required>
  </div>

  <div class="form-group">
    <label>Page Link</label>
    <input type="text" name="page_link" class="form-control" placeholder="https://example.com/category-page" required>
  </div>

  <button type="submit" class="btn btn-success mt-2">Save</button>
</form>

      </div>
    </div>
  </div>
</div>
@include('admin.footer')
