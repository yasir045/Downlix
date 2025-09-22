@include('publisher.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Edit Upload</h5>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
          </div>
        @endif

        <form action="{{ route('publisher.uploads.update', $upload->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title',$upload->title) }}" required>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
              <option value="">Select Category</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (old('category_id',$upload->category_id)==$cat->id)?'selected':'' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Type</label>
            <input type="text" name="type" class="form-control" value="{{ old('type',$upload->type) }}">
          </div>

          <div class="form-group">
            <label>Price ($)</label>
            <input type="number" name="price" class="form-control" min="0" step="0.01" value="{{ old('price',$upload->price) }}" required>
          </div>

          <div class="form-group">
            <label>File (Leave blank to keep existing)</label>
            <input type="file" name="file" class="form-control">
          </div>

          <div class="form-group">
  <label>Thumbnail (Leave blank to keep existing)</label>
  <input type="file" name="thumbnail" class="form-control">

  @if($upload->thumbnail)
    <div class="mt-2">
      <img src="{{ asset($upload->thumbnail) }}" width="120" alt="Current Thumbnail">
    </div>
  @endif
</div>

          <div class="form-group">
            <label>Sample Images (multiple allowed)</label>
            <input type="file" name="sample_images[]" class="form-control" multiple>
          </div>


          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description',$upload->description) }}</textarea>
          </div>


          <button type="submit" class="btn btn-success">Update Upload</button>
        </form>
      </div>
    </div>
  </div>
</div>

@include('publisher.footer')
