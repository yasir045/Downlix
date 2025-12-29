@include('admin.header')
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Add Blog</h5>

        <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
          </div>

          <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required>
          </div>

          <div class="form-group">
            <label>Excerpt</label>
            <textarea name="excerpt" class="form-control" required>{{ old('excerpt') }}</textarea>
          </div>

          <div class="form-group">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="6" required>{{ old('content') }}</textarea>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
              <option value="">Select Category</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                  {{ $category->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
          </div>

          <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
          </div>

          <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}">
          </div>

          <button type="submit" class="btn btn-success mt-2">Save</button>
        </form>

      </div>
    </div>
  </div>
</div>
@include('admin.footer')
