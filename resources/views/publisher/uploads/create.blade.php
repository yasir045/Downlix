@include('publisher.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Add New Upload</h5>

        

        <form action="{{ route('publisher.uploads.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
              <option value="">Select Category</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Type</label>
            <input type="text" name="type" class="form-control" value="{{ old('type') }}">
          </div>

          <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" class="form-control" min="0" step="0.01" value="{{ old('price') }}" required>
          </div>

          <div class="form-group">
            <label>File</label>
            <input type="file" name="file" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Thumbnail</label>
            <input type="file" name="thumbnail" class="form-control">
          </div>

          <div class="form-group">
            <label>Sample Images (multiple allowed)</label>
            <input type="file" name="sample_images[]" class="form-control" multiple>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
          </div>



          <button type="submit" class="btn btn-success">Upload</button>
        </form>
      </div>
    </div>
  </div>
</div>

@include('publisher.footer')
