@include('admin.header')

<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="row mt-3">

      <!-- Profile Card -->
      <div class="col-lg-12">
        <div class="card profile-card-2">
          <div class="card-img-block">
    <img class="img-fluid"
         src="{{ $admin->cover_pic ? asset($admin->cover_pic) : asset('/img/default-cover.jpg') }}"
         alt="Cover Image"
         style="width: 100%; height:250px; object-fit:cover;">
</div>

          <div class="card-body text-center">

            <!-- Profile Image -->
            <div class="d-inline-block" style="width:130px; height:130px;">
              <img src="{{ $admin->profile_pic ? asset($admin->profile_pic) : asset('/img/default-profile.png') }}" 
                   alt="profile-image" 
                   class="rounded-circle border shadow" 
                   style="width:100%; height:100%; object-fit:cover;">
            </div>

            <h5 class="card-title mt-2">{{ $admin->name }}</h5>
            <p class="card-text text-muted">Admin since {{ $admin->created_at->format('M Y') }}</p>

          </div>

          <div class="card-body border-top border-light">
            <p><strong>Email:</strong> {{ $admin->email }}</p>
            <p><strong>Role:</strong> {{ ucfirst($admin->role) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($admin->status ?? 'active') }}</p>
            <p><strong>Last Login:</strong> {{ $admin->updated_at->format('d M Y, h:i A') }}</p>
          </div>
        </div>
      </div>

      <!-- Tabs Section -->
      <div class="col-lg-12 mt-3">
        <div class="card">
          <div class="card-body">
            <ul class="nav nav-tabs nav-tabs-primary top-icon nav-justified">
              <li class="nav-item">
                <a href="#overview" data-toggle="tab" class="nav-link active">
                  <i class="icon-user"></i> Overview
                </a>
              </li>
              <li class="nav-item">
                <a href="#messages" data-toggle="tab" class="nav-link">
                  <i class="icon-envelope"></i> Messages
                </a>
              </li>
              <li class="nav-item">
                <a href="#edit" data-toggle="tab" class="nav-link">
                  <i class="icon-note"></i> Edit Profile
                </a>
              </li>
            </ul>

            <div class="tab-content p-3">

              <!-- Overview -->
              <div class="tab-pane active" id="overview">
                <h5>Admin Dashboard</h5>
                <div class="row text-center">
                  <div class="col-md-4"><strong>{{ $totalUsers }}</strong><br>Users</div>
                  <div class="col-md-4"><strong>{{ $totalPublishers }}</strong><br>Publishers</div>
                  <div class="col-md-4"><strong>{{ $totalCategories }}</strong><br>Categories</div>
                  <div class="col-md-4 mt-3"><strong>{{ $totalUploads }}</strong><br>Uploads</div>
                  <div class="col-md-4 mt-3"><strong>{{ $totalMessages }}</strong><br>Messages</div>
                  <div class="col-md-4 mt-3"><strong>${{ number_format($totalEarnings,2) }}</strong><br>Earnings</div>
                </div>
              </div>

              <!-- Messages -->
              <div class="tab-pane" id="messages">
                <h5>Recent Messages</h5>
                <table class="table table-hover table-striped">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Email</th>
                      <th>Message</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($messages as $msg)
                      <tr onclick="window.location='{{ route('admin.messages') }}'" style="cursor:pointer;">
                        <td>{{ $msg->name }}</td>
                        <td>{{ $msg->email }}</td>
                        <td>{{ Str::limit($msg->message, 40) }}</td>
                        <td>{{ $msg->created_at->format('d M Y') }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
                <a href="{{ route('admin.messages') }}" class="btn btn-primary btn-sm mt-2">View All Messages</a>
              </div>

              <!-- Edit Profile -->
              <div class="tab-pane" id="edit">
                <form method="POST" action="{{ route('admin.updateProfile', $admin->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <!-- Name -->
    <div class="form-group row">
        <label class="col-lg-3 col-form-label">Name</label>
        <div class="col-lg-9">
            <input class="form-control" type="text" name="name" value="{{ $admin->name }}">
        </div>
    </div>

    <!-- Email -->
    <div class="form-group row">
        <label class="col-lg-3 col-form-label">Email</label>
        <div class="col-lg-9">
            <input class="form-control" type="email" name="email" value="{{ $admin->email }}">
        </div>
    </div>

    <!-- Password -->
    <div class="form-group row">
        <label class="col-lg-3 col-form-label">Password</label>
        <div class="col-lg-9">
            <input class="form-control" type="password" name="password" placeholder="New Password (optional)">
        </div>
    </div>

    <!-- Profile Picture -->
    <div class="form-group row">
        <label class="col-lg-3 col-form-label">Profile Picture</label>
        <div class="col-lg-9">
            <input type="file" name="profile_pic" class="form-control">
            @if($admin->profile_pic)
                <small>Current: <img src="{{ asset($admin->profile_pic) }}" width="50" class="rounded"></small>
            @endif
        </div>
    </div>

    <!-- Cover Picture -->
    <div class="form-group row">
        <label class="col-lg-3 col-form-label">Cover Picture</label>
        <div class="col-lg-9">
            <input type="file" name="cover_pic" class="form-control">
            @if($admin->cover_pic)
                <small>Current: <img src="{{ asset($admin->cover_pic) }}" width="100"></small>
            @endif
        </div>
    </div>

    <div class="form-group row">
        <div class="col-lg-9 offset-lg-3">
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </div>
</form>

              </div>

            </div> <!-- tab-content -->
          </div>
        </div>
      </div>

    </div><!-- row -->
  </div>
</div>


<!--Start Back To Top Button-->
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
    <!--End Back To Top Button-->
	
	<!--Start footer-->
	<footer class="footer">
      <div class="container">
        <div class="text-center">
          Copyright © 2025 Downlix Admin
        </div>
      </div>
    </footer>
	<!--End footer-->
	
 
   
  </div><!--End wrapper-->

   {{-- Bootstrap core JavaScript --}}
  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
   <script src='assets/plugins/fullcalendar/js/moment.min.js'></script>
  <script src='assets/plugins/fullcalendar/js/fullcalendar.min.js'></script>
  <script src="assets/plugins/fullcalendar/js/fullcalendar-custom-script.js"></script>

  {{-- Simplebar JS --}}
  <script src="{{ asset('assets/plugins/simplebar/js/simplebar.js') }}"></script>

  {{-- Sidebar Menu JS --}}
  <script src="{{ asset('assets/js/sidebar-menu.js') }}"></script>

  {{-- Loader Scripts --}}
  <script src="{{ asset('assets/js/jquery.loading-indicator.js') }}"></script>

  {{-- Custom Scripts --}}
  <script src="{{ asset('assets/js/app-script.js') }}"></script>


  {{-- Index JS --}}
  <script src="{{ asset('assets/js/index.js') }}"></script>
  @if(session('success'))
<script>
    window.onload = function() {
        showToast("{{ session('success') }}", "success");
    }
</script>
@endif

@if(session('error'))
<script>
    window.onload = function() {
        showToast("{{ session('error') }}", "error");
    }
</script>
@endif

<script>
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');

    // Create toast
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <span>${message}</span>
        <button class="close">&times;</button>
    `;

    // Close button event
    toast.querySelector('.close').addEventListener('click', () => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
    });

    container.appendChild(toast);

    // Auto remove
    setTimeout(() => {
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}
</script>

<style>
#toast-container {
    position: fixed;
    top: 1rem;
    right: 1rem;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}
.toast {
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-width: 250px;
    max-width: 300px;
    padding: 0.7rem 1rem;
    border-radius: 6px;
    color: #fff;
    font-family: sans-serif;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    opacity: 0;
    transform: translateX(120%);
    animation: slide-in 0.5s forwards;
}
.toast.success { background: #28a745; }
.toast.error { background: #dc3545; }
.toast .close {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 1rem;
    cursor: pointer;
}
.toast.hide {
    opacity: 0;
    transform: translateX(120%);
    transition: all 0.4s ease;
}
@keyframes slide-in {
    from { transform: translateX(120%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}
</style>

</body>
</html>