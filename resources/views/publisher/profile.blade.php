@include('publisher.header')

<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="row mt-3">

      <!-- Profile Card -->
      <div class="col-lg-12">
        <div class="card profile-card-2">
         <div class="card-img-block">
    <img class="img-fluid"
         src="{{ $publisher->user->cover_pic ? asset($publisher->user->cover_pic) : asset('/img/default-cover.jpg') }}"
         alt="Cover Image"
         style="width: 100%; height:250px; object-fit:cover;">
</div>


          <div class="card-body text-center">

            <!-- Profile Image -->
            <div class="d-inline-block" style="width:130px; height:130px;">
              <img src="{{ $publisher->user->profile_pic ? asset($publisher->user->profile_pic) : asset('/img/default-profile.jpg') }}" 
                   alt="profile-image" 
                   class="rounded-circle border shadow" 
                   style="width:100%; height:100%; object-fit:cover;">
            </div>

            <h5 class="card-title mt-2">{{ $publisher->user->name }}</h5>
            <p class="card-text text-muted">Publisher since {{ $publisher->created_at->format('M Y') }}</p>

          </div>

          <div class="card-body border-top border-light">
            <p><strong>Email:</strong> {{ $publisher->user->email }}</p>
            <p><strong>Role:</strong> {{ ucfirst($publisher->user->role) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($publisher->status ?? 'active') }}</p>
            <p><strong>Joined:</strong> {{ $publisher->created_at->format('d M Y') }}</p>
            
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
    <h5>Publisher Details</h5>
    <p><strong>Bio:</strong> {{ $publisher->bio ?? 'N/A' }}</p>
    <p><strong>Country:</strong> {{ $publisher->country ?? 'N/A' }}</p>
    <p><strong>Contact:</strong> {{ $publisher->contact ?? 'N/A' }}</p>
    <h5 class="mt-4">Withdrawal Account Details</h5>
<p><strong>Bank:</strong> {{ $publisher->bank_name ?? 'N/A' }}</p>
<p><strong>Account Number:</strong> {{ $publisher->account_number ?? 'N/A' }}</p>
<p><strong>IFSC / Swift Code:</strong> {{ $publisher->ifsc_code ?? 'N/A' }}</p>
<p><strong>PayPal:</strong> {{ $publisher->paypal_email ?? 'N/A' }}</p>
<p><strong>Crypto Wallet:</strong> {{ $publisher->crypto_wallet ?? 'N/A' }}</p>

</div>


              <!-- Edit Profile -->
              <div class="tab-pane" id="edit">
                <form method="POST" action="{{ route('publisher.updateProfile', $publisher->id) }}" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Name</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="text" name="name" value="{{ $publisher->user->name }}">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Email</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="email" name="email" value="{{ $publisher->user->email }}">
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
                      <textarea class="form-control" name="bio">{{ $publisher->bio }}</textarea>
                    </div>
                  </div>

                  <div class="form-group row">
    <label class="col-lg-3 col-form-label">Country</label>
    <div class="col-lg-9">
        <input class="form-control" type="text" name="country" value="{{ $publisher->country }}">
    </div>
</div>

<div class="form-group row">
    <label class="col-lg-3 col-form-label">Contact</label>
    <div class="col-lg-9">
        <input class="form-control" type="text" name="contact" value="{{ $publisher->contact }}">
    </div>
</div>


<h5 class="mt-4">Withdrawal Account Details</h5>

<div class="form-group row">
  <label class="col-lg-3 col-form-label">Bank Name</label>
  <div class="col-lg-9">
    <input class="form-control" type="text" name="bank_name" value="{{ $publisher->bank_name }}">
  </div>
</div>

<div class="form-group row">
  <label class="col-lg-3 col-form-label">Account Number</label>
  <div class="col-lg-9">
    <input class="form-control" type="text" name="account_number" value="{{ $publisher->account_number }}">
  </div>
</div>

<div class="form-group row">
  <label class="col-lg-3 col-form-label">IFSC / Swift Code</label>
  <div class="col-lg-9">
    <input class="form-control" type="text" name="ifsc_code" value="{{ $publisher->ifsc_code }}">
  </div>
</div>

<div class="form-group row">
  <label class="col-lg-3 col-form-label">PayPal Email</label>
  <div class="col-lg-9">
    <input class="form-control" type="email" name="paypal_email" value="{{ $publisher->paypal_email }}">
  </div>
</div>

<div class="form-group row">
  <label class="col-lg-3 col-form-label">Crypto Wallet (optional)</label>
  <div class="col-lg-9">
    <input class="form-control" type="text" name="crypto_wallet" value="{{ $publisher->crypto_wallet }}">
  </div>
</div>


                  <div class="form-group row">
                    <div class="col-lg-9 offset-lg-3">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                      <a href="{{ route('publisher.dashboard') }}" class="btn btn-secondary">Cancel</a>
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
          Copyright © 2025 Downlix Publisher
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