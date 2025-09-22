@include('admin.header')

<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="row mt-3">

      <!-- Profile Card -->
       <!-- Profile Card -->
      <div class="col-lg-4">
        <div class="card profile-card-2">
          <!-- Cover Image -->
          <div class="card-img-block">
            <img class="img-fluid" 
                 src="{{ optional($customer)->cover_pic 
                          ? asset($customer->cover_pic) 
                          : asset('img/default-cover.jpg') }}" 
                 alt="cover-image">
          </div>
          <div class="card-body pt-5 text-center">
            <!-- Profile Image -->
            <img src="{{ optional($customer)->profile_pic 
                        ? asset($customer->profile_pic) 
                        : asset('img/default-profile.jpg') }}" 
                 alt="profile-image" 
                 class="profile">
            <h5 class="card-title">{{ $customer->name }}</h5>
            <p class="card-text">Member since {{ $customer->created_at->format('M Y') }}</p>
          </div>
          <div class="card-body border-top border-light">
            <p><strong>Email:</strong> {{ $customer->email }}</p>
            <p><strong>Status:</strong> {{ ucfirst($customer->status) }}</p>
            <p><strong>Total Downloads:</strong> {{ $customer->downloads()->count() }}</p>
            <p>
              <strong>Total Spent:</strong> 
              ${{ number_format(\App\Models\Purchase::where('user_id', $customer->id)->sum('price'),2) }}
            </p>
          </div>
        </div>
      </div>
      <!-- Tabs Section -->
      <div class="col-lg-8">
        <div class="card">
          <div class="card-body">
            <ul class="nav nav-tabs nav-tabs-primary top-icon nav-justified">
              <li class="nav-item">
                <a href="#profile" data-toggle="tab" class="nav-link active">
                  <i class="icon-user"></i> Profile
                </a>
              </li>
              <li class="nav-item">
                <a href="#activity" data-toggle="tab" class="nav-link">
                  <i class="icon-clock"></i> Activity
                </a>
              </li>
              <li class="nav-item">
                <a href="#edit" data-toggle="tab" class="nav-link">
                  <i class="icon-note"></i> Edit
                </a>
              </li>
            </ul>

            <div class="tab-content p-3">
              <!-- Profile Info -->
              <div class="tab-pane active" id="profile">
                <h5>Customer Profile</h5>
                <p><strong>ID:</strong> {{ $customer->id }}</p>
                <p><strong>Email:</strong> {{ $customer->email }}</p>
                <p><strong>Status:</strong> {{ ucfirst($customer->status) }}</p>
                <p><strong>Joined:</strong> {{ $customer->created_at->format('Y-m-d') }}</p>
              </div>

              <!-- Activity Tab -->
              <div class="tab-pane" id="activity">
                <h5>Recent Activity</h5>
                <table class="table table-hover table-striped">
                  <tbody>
                    <tr>
                      <td><strong>{{ $customer->name }}</strong> downloaded a file</td>
                    </tr>
                    <tr>
                      <td><strong>{{ $customer->name }}</strong> made a purchase</td>
                    </tr>
                    <!-- yahan dynamic activity add kar sakte ho -->
                  </tbody>
                </table>
              </div>

              <!-- Edit Tab -->
              <div class="tab-pane" id="edit">
                <form method="POST" action="{{ route('admin.customers.update', $customer->id) }}">
                  @csrf
                  @method('PUT')

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Name</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="text" name="name" value="{{ $customer->name }}">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Email</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="email" name="email" value="{{ $customer->email }}">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Status</label>
                    <div class="col-lg-9">
                      <select class="form-control" name="status">
                        <option value="active" {{ $customer->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $customer->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ $customer->status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"></label>
                    <div class="col-lg-9">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                      <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                  </div>
                </form>
              </div>

            </div> <!-- tab-content end -->
          </div>
        </div>
      </div>

    </div><!--/row-->
  </div>
</div>

@include('admin.footer')
