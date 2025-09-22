@include('user.header')

<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="row mt-3">

      <!-- Profile Card -->
      <div class="col-lg-12">
        <div class="card profile-card-2">
          <div class="card-img-block">
    <img class="img-fluid" 
         src="{{ $user->cover_pic ? asset($user->cover_pic) : asset('/img/default-cover.jpg') }}" 
         alt="Cover Image" 
         style="width: 100%; height:250px; object-fit:cover;">
</div>

          <div class="card-body text-center">

            <!-- Profile Image -->
            <div class="d-inline-block" style="width:130px; height:130px;">
              <img src="{{ $user->profile_pic ? asset($user->profile_pic) : asset('/img/default-profile.jpg') }}" 
                   alt="profile-image" 
                   class="rounded-circle border shadow" 
                   style="width:100%; height:100%; object-fit:cover;">
            </div>

            <h5 class="card-title mt-2">{{ $user->name }}</h5>
            <p class="card-text text-muted">Joined {{ $user->created_at->format('M Y') }}</p>

          </div>

          <div class="card-body border-top border-light">
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($user->status ?? 'active') }}</p>
            <p><strong>Last Update:</strong> {{ $user->updated_at->format('d M Y, h:i A') }}</p>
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
                <a href="#edit" data-toggle="tab" class="nav-link">
                  <i class="icon-note"></i> Edit Profile
                </a>
              </li>
            </ul>

            <div class="tab-content p-3">

              <!-- Overview -->
              <div class="tab-pane active" id="overview">
                <h5>User Dashboard</h5>
                <div class="row text-center">
                  <div class="col-md-4"><strong>{{ $totalPurchases }}</strong><br>Purchases</div>
                  <div class="col-md-4"><strong>{{ $totalDownloads }}</strong><br>Downloads</div>
                  <div class="col-md-4"><strong>{{ $totalMessages }}</strong><br>Messages</div>
                </div>
              </div>

              <!-- Edit Profile -->
              <div class="tab-pane" id="edit">
                <form method="POST" action="{{ route('user.updateProfile', $user->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Name</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="text" name="name" value="{{ $user->name }}">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Email</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="email" name="email" value="{{ $user->email }}">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Password</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="password" name="password" placeholder="New Password (optional)">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Profile Picture</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="file" name="profile_pic">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Cover Photo</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="file" name="cover_pic">
                    </div>
                  </div>


                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Bio</label>
                    <div class="col-lg-9">
                      <textarea class="form-control" name="bio">{{ $user->bio }}</textarea>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Country</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="text" name="country" value="{{ $user->country }}">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Contact</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="text" name="contact" value="{{ $user->contact }}">
                    </div>
                  </div>

                  <div class="form-group row">
                    <div class="col-lg-9 offset-lg-3">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                      <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">Cancel</a>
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

  {{-- Chart.js --}}
  <script src="{{ asset('assets/plugins/Chart.js/Chart.min.js') }}"></script>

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
