@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Edit Subcategory</h5>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error) 
                <li>{{ $error }}</li> 
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('admin.subcategories.update', $subcategory->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $subcategory->name) }}" required>
          </div>

          <div class="form-group">
            <label>Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $subcategory->slug) }}" required>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
              <option value="">Select Category</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (old('category_id', $subcategory->category_id) == $cat->id) ? 'selected' : '' }}>
                  {{ $cat->name }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Image (Leave blank to keep existing)</label>
            <input type="file" name="image" class="form-control">
            @if($subcategory->image)
              <div class="mt-2">
                <img src="{{ asset($subcategory->image) }}" width="120" style="object-fit:cover; border-radius:5px;" alt="Current Image">
              </div>
            @endif
            <hr>
<h5>Edit Extra Fields</h5>

<div id="extra-fields-container">
    @foreach($subcategory->fields as $field)
    <div class="extra-field mb-3 p-3 border rounded">
        <input type="hidden" name="fields[{{ $loop->index }}][id]" value="{{ $field->id }}">
        <div class="form-group">
            <label>Field Name</label>
            <input type="text" name="fields[{{ $loop->index }}][field_name]" class="form-control" value="{{ old('fields.'.$loop->index.'.field_name', $field->field_name) }}" required>
        </div>
        <div class="form-group">
            <label>Field Type</label>
            <select name="fields[{{ $loop->index }}][field_type]" class="form-control" required>
                @php
                    $types = ['text','number','textarea','checkbox','radio','dropdown'];
                @endphp
                @foreach($types as $type)
                    <option value="{{ $type }}" {{ (old('fields.'.$loop->index.'.field_type', $field->field_type) == $type) ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>
                <input type="checkbox" name="fields[{{ $loop->index }}][is_required]" {{ old('fields.'.$loop->index.'.is_required', $field->is_required) ? 'checked' : '' }}> Required
            </label>
        </div>
        <div class="form-group">
            <label>Options (comma separated, only for checkbox/radio/dropdown)</label>
            <input type="text" name="fields[{{ $loop->index }}][options]" class="form-control" value="{{ old('fields.'.$loop->index.'.options', $field->options ? implode(',', json_decode($field->options)) : '') }}">
        </div>
        <button type="button" class="btn btn-danger remove-field-btn">Remove</button>
    </div>
    @endforeach
</div>

<button type="button" class="btn btn-info mb-3" id="add-field-btn">Add New Field</button>

          </div>
          <button type="submit" class="btn btn-success">Update Subcategory</button>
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

    function attachRemove() {
        container.querySelectorAll('.remove-field-btn').forEach(btn => {
            btn.onclick = function() {
                this.closest('.extra-field').remove();
            };
        });
    }

    attachRemove();

    addBtn.addEventListener('click', function() {
        let index = container.querySelectorAll('.extra-field').length;
        let fieldHtml = `
        <div class="extra-field mb-3 p-3 border rounded">
            <div class="form-group">
                <label>Field Name</label>
                <input type="text" name="fields[${index}][field_name]" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Field Type</label>
                <select name="fields[${index}][field_type]" class="form-control" required>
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
                    <input type="checkbox" name="fields[${index}][is_required]"> Required
                </label>
            </div>
            <div class="form-group">
                <label>Options (comma separated, only for checkbox/radio/dropdown)</label>
                <input type="text" name="fields[${index}][options]" class="form-control">
            </div>
            <button type="button" class="btn btn-danger remove-field-btn">Remove</button>
        </div>
        `;
        container.insertAdjacentHTML('beforeend', fieldHtml);
        attachRemove();
    });
});
</script>
