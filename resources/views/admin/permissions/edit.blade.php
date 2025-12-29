@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card mt-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3>Edit Permission: <strong>{{ $permission->name }}</strong></h3>
        <a href="{{ route('permissions.index') }}" class="btn btn-secondary btn-sm">Back to Permissions</a>
      </div>
      <div class="card-body">

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error) 
                <li>{{ $error }}</li> 
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="form-group mb-3">
            <label for="name">Permission Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $permission->name) }}" required>
          </div>

          <button type="submit" class="btn btn-success">Update Permission</button>
        </form>

      </div>
    </div>
  </div>
</div>

@include('admin.footer')
