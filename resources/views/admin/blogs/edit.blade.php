@include('admin.header')
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Edit Blog</h5>

        <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
          </div>

          <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $blog->slug) }}" required>
          </div>

          <div class="form-group">
            <label>Excerpt</label>
            <textarea name="excerpt" class="form-control" required>{{ old('excerpt', $blog->excerpt) }}</textarea>
          </div>

          <div class="form-group">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="6" required>{{ old('content', $blog->content) }}</textarea>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
              <option value="">Select Category</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" 
                  {{ (old('category_id', $blog->category_id) == $category->id) ? 'selected' : '' }}>
                  {{ $category->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Current Image</label><br>
            @if($blog->image)
              <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" width="120">
            @else
              <span>No Image</span>
            @endif
          </div>

          <div class="form-group">
            <label>Change Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
          </div>

          <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ old('date', date('Y-m-d', strtotime($blog->date))) }}" required>
          </div>

          <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $blog->price) }}">
          </div>

          <button type="submit" class="btn btn-primary mt-2">Update</button>
        </form>

      </div>
    </div>
  </div>
</div>
@include('admin.footer')
