@include('publisher.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Add New Upload</h5>

        <form id="uploadForm" action="{{ route('publisher.uploads.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          
          <!-- Default Fields -->
          <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category_id" id="category_id" class="form-control" required>
              <option value="">Select Category</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label>Subcategory</label>
            <select name="subcategory_id" id="subcategory_id" class="form-control" required>
              <option value="">Select Subcategory</option>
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

          <hr>
          <!-- Extra Fields Section -->
          <div id="extra-fields-container">
            <!-- Extra fields will appear here dynamically -->
          </div>

          <button type="button" class="btn btn-success" id="uploadBtn">Upload</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Confirmation Modal -->
<!-- Bootstrap Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header text-white" style="background: linear-gradient(90deg, #000428, #004e92);">
        <h5 class="modal-title" id="confirmModalLabel">Confirm Upload</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close">X</button>
      </div>
      <div class="modal-body" style="background: linear-gradient(90deg, #000428, #004e92);">
        Are you sure you want to upload this file?
      </div>
      <div class="modal-footer" style="background: linear-gradient(90deg, #000428, #004e92);">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-success" id="confirmUpload">Yes, Upload</button>
      </div>
    </div>
  </div>
</div>

@include('publisher.footer')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Include Bootstrap JS if not already -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){

    // Show modal on upload button click
    $('#uploadBtn').click(function(){
        var confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
        confirmModal.show();
    });

    // Submit form if user confirms
    $('#confirmUpload').click(function(){
        $('#uploadForm').submit();
    });

    // Load subcategories on category change
    $('#category_id').change(function(){
        var categoryId = $(this).val();
        $('#subcategory_id').html('<option>Loading...</option>');
        if(categoryId){
            $.get('{{ url("publisher/subcategories") }}/' + categoryId, function(data){
                var options = '<option value="">Select Subcategory</option>';
                data.forEach(function(subcat){
                    options += '<option value="'+subcat.id+'">'+subcat.name+'</option>';
                });
                $('#subcategory_id').html(options);
            });
        } else {
            $('#subcategory_id').html('<option value="">Select Subcategory</option>');
        }
        $('#extra-fields-container').html('');
    });

    // Load extra fields when subcategory is selected
    $('#subcategory_id').change(function(){
        var subcatId = $(this).val();
        var container = $('#extra-fields-container');
        container.html('<p>Loading extra fields...</p>');

        if(subcatId){
            $.get('{{ url("publisher/subcategory-fields") }}/' + subcatId, function(fields){
                container.html('');
                if(fields.length === 0){
                    container.html('<p>No extra fields for this subcategory.</p>');
                } else {
                    fields.forEach(function(f, index){
                        var fieldHtml = `<div class="mb-3 p-3 border rounded">`;
                        fieldHtml += `<label>${f.field_name} (${f.field_type}) ${f.is_required ? '<span class="text-danger">*</span>' : ''}</label>`;

                        if(f.field_type === 'text'){
                            fieldHtml += `<input type="text" name="extra_fields[${f.id}]" class="form-control" ${f.is_required ? 'required' : ''}>`;
                        } else if(f.field_type === 'number'){
                            fieldHtml += `<input type="number" name="extra_fields[${f.id}]" class="form-control" ${f.is_required ? 'required' : ''}>`;
                        } else if(f.field_type === 'textarea'){
                            fieldHtml += `<textarea name="extra_fields[${f.id}]" class="form-control" ${f.is_required ? 'required' : ''}></textarea>`;
                        } else if(f.field_type === 'checkbox' || f.field_type === 'radio'){
                            f.options.forEach(function(opt){
                                fieldHtml += `<div class="${f.field_type} mb-1">
                                    <label>
                                        <input type="${f.field_type}" name="extra_fields[${f.id}]${f.field_type==='checkbox'?'[]':''}" value="${opt}"> ${opt}
                                    </label>
                                </div>`;
                            });
                        } else if(f.field_type === 'dropdown'){
                            fieldHtml += `<select name="extra_fields[${f.id}]" class="form-control" ${f.is_required ? 'required' : ''}>
                                            <option value="">Select</option>`;
                            f.options.forEach(function(opt){
                                fieldHtml += `<option value="${opt}">${opt}</option>`;
                            });
                            fieldHtml += `</select>`;
                        }

                        fieldHtml += `</div>`;
                        container.append(fieldHtml);
                    });
                }
            });
        } else {
            container.html('');
        }
    });

});
</script>
