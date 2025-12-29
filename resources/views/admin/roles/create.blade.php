@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h1>{{ isset($role) ? 'Edit Role' : 'Create Role' }}</h1>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error) 
                <li>{{ $error }}</li> 
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ isset($role) ? route('roles.update', $role->id) : route('roles.store') }}" method="POST">
          @csrf
          @if(isset($role))
            @method('PUT')
          @endif

          <div class="form-group mb-3">
            <label>Role Name</label>
            <input type="text" name="name" class="form-control" value="{{ $role->name ?? old('name') }}" placeholder="Enter Role Name" required>
          </div>

          <div class="form-group mb-3">
            <label>Permissions</label>
            <div class="row">
              @foreach($permissions as $permission)
                <div class="col-md-3">
                  <label>
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                      {{ isset($role) && $role->permissions->contains($permission->id) ? 'checked' : '' }}>
                      {{ $permission->name }}
                  </label>
                </div>
              @endforeach
            </div>
          </div>

          <button type="submit" class="btn btn-success">{{ isset($role) ? 'Update Role' : 'Create Role' }}</button>
        </form>
      </div>
    </div>
  </div>
</div>

@include('admin.footer')
