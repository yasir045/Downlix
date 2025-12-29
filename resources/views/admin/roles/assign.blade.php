@include('admin.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card mt-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3>Assign Permissions to <strong>{{ $role->name }}</strong></h3>
        <a href="{{ route('roles.index') }}" class="btn btn-primary btn-sm">Back to Roles</a>
      </div>

      <div class="card-body">

        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('roles.assign.store', $role->id) }}" method="POST">
          @csrf

          <div class="row">

            @foreach($permissions as $perm)
              <div class="col-md-3">
                <div class="form-check mb-2">

                  <input type="checkbox" 
                         class="form-check-input"
                         name="permissions[]" 
                         value="{{ $perm->id }}"  
                         id="perm{{ $perm->id }}"
                         @if(in_array($perm->id, $rolePermissions)) checked @endif>

                  <label class="form-check-label" for="perm{{ $perm->id }}">
                    {{ ucwords(str_replace('_',' ', $perm->name)) }}
                  </label>

                </div>
              </div>
            @endforeach

          </div>

          <button type="submit" class="btn btn-success mt-3">Assign Permissions</button>
        </form>

      </div>
    </div>
  </div>
</div>

@include('admin.footer')
