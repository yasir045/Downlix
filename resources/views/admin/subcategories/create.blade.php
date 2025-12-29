@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Add New Subcategory</h5>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error) 
                <li>{{ $error }}</li> 
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('admin.subcategories.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
          </div>

          <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
              <option value="">Select Category</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id ? 'selected' : '' }}>
                  {{ $cat->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
          </div>

          <hr>
          <h5>Add Extra Fields for this Subcategory</h5>

          <div id="extra-fields-container"></div>

          <button type="button" class="btn btn-info mb-3" id="add-field-btn">Add Field</button>
          <br>

          <button type="submit" class="btn btn-success">Add Subcategory</button>
        </form>
      </div>
    </div>
  </div>
</div>

@include('admin.footer')

<script>
document.addEventListener('DOMContentLoaded', function() {
    let container = document.getElementById('extra-fields-container');
    let addBtn = document.getElementById('add-field-btn');

    addBtn.addEventListener('click', function() {
        let fieldHtml = `
            <div class="extra-field mb-3 p-3 border rounded">
                <div class="form-group">
                    <label>Field Name</label>
                    <input type="text" name="fields[][field_name]" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Field Type</label>
                    <select name="fields[][field_type]" class="form-control" required>
                        <option value="text">Text</option>
                        <option value="number">Number</option>
                        <option value="textarea">Textarea</option>
                        <option value="checkbox">Checkbox</option>
                        <option value="radio">Radio</option>
                        <option value="dropdown">Dropdown</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="fields[][is_required]"> Required
                    </label>
                </div>
                <div class="form-group">
                    <label>Options (comma separated, only for checkbox/radio/dropdown)</label>
                    <input type="text" name="fields[][options][]" class="form-control">
                </div>
                <button type="button" class="btn btn-danger remove-field-btn">Remove</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', fieldHtml);

        // Attach remove event
        container.querySelectorAll('.remove-field-btn').forEach(btn => {
            btn.onclick = function() {
                this.closest('.extra-field').remove();
            };
        });
    });
});
</script>
