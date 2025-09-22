@include('admin.header')

<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="row mt-3">

      <!-- Publisher Profile Card -->
      <div class="col-lg-4">
        <div class="card profile-card-2">
          <div class="card-img-block">
            <!-- safe: agar publisher->user null bhi ho to error nahi ayega -->
<img class="align-self-start mr-3"
     src="{{ optional($publisher->user)->cover_pic
              ? asset(optional($publisher->user)->cover_pic)
              : asset('img/default-cover.jpg') }}" 
     alt="cover-image">

          </div>
          <div class="card-body pt-5 text-center">
            <img src="{{ $publisher->user->profile_pic 
              ? asset($publisher->user->profile_pic) 
              : asset('img/default-profile.jpg') }}" 
     alt="profile-image" 
     class="profile">

            <h5 class="card-title">{{ $publisher->name }}</h5>
            <p class="card-text">Member since {{ $publisher->created_at->format('M Y') }}</p>
            <div class="icon-block">
              <a href="#"><i class="fa fa-facebook bg-facebook text-white"></i></a>
              <a href="#"><i class="fa fa-twitter bg-twitter text-white"></i></a>
              <a href="#"><i class="fa fa-linkedin bg-linkedin text-white"></i></a>
            </div>
          </div>
          <div class="card-body border-top border-light">
            <p><strong>Email:</strong> {{ $publisher->email }}</p>
            <p><strong>Status:</strong> {{ ucfirst($publisher->status) }}</p>
            <p><strong>Total Uploads:</strong> {{ $publisher->uploads()->count() }}</p>
            @php
  $earnings = \App\Models\Purchase::whereIn('upload_id', function($query) use ($publisher) {
      $query->select('id')->from('uploads')->where('publisher_id', $publisher->id);
  })->get();

  $publisher_total = 0;
  foreach($earnings as $e){
      // admin commission % har purchase ke upload se
      $commission = $e->upload->admin_commission_percent ?? 0;
      $after_commission = $e->price - ($e->price * $commission / 100);
      $publisher_total += $after_commission;
  }
@endphp

<p><strong>Gross Earnings:</strong> ${{ number_format($earnings->sum('price'),2) }}</p>
<p><strong>Net Earnings (after commission):</strong> ${{ number_format($publisher_total,2) }}</p>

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
              <!-- Profile Info -->
<div class="tab-pane active" id="profile">
  <h5>Publisher Profile</h5>
  <p><strong>ID:</strong> {{ $publisher->id }}</p>
  <p><strong>Email:</strong> {{ $publisher->email }}</p>
  <p><strong>Status:</strong> {{ ucfirst($publisher->status) }}</p>
  <p><strong>Joined:</strong> {{ $publisher->created_at->format('Y-m-d') }}</p>

  <h6 class="mt-3">Withdrawal Details</h6>
  <p><strong>Payout Method:</strong> {{ $publisher->payout_method ?? '-' }}</p>
  <p><strong>Bank Name:</strong> {{ $publisher->bank_name ?? '-' }}</p>
  <p><strong>Account Number:</strong> {{ $publisher->account_number ?? '-' }}</p>
  <p><strong>IFSC Code:</strong> {{ $publisher->ifsc_code ?? '-' }}</p>
  <p><strong>PayPal Email:</strong> {{ $publisher->paypal_email ?? '-' }}</p>
  <p><strong>Crypto Wallet:</strong> {{ $publisher->crypto_wallet ?? '-' }}</p>
</div>


              <!-- Activity Tab -->
              <div class="tab-pane" id="activity">
                <h5>Recent Activity</h5>
                <table class="table table-hover table-striped">
                  <tbody>
                    @foreach($publisher->uploads as $upload)
                    <tr>
                      <td><strong>{{ $publisher->name }}</strong> uploaded "{{ $upload->title }}"</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>

              <!-- Edit Tab -->
              <div class="tab-pane" id="edit">
                <form method="POST" action="{{ route('admin.publishers.update', $publisher->id) }}">
                  @csrf
                  @method('PUT')

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Name</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="text" name="name" value="{{ $publisher->name }}">
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Email</label>
                    <div class="col-lg-9">
                      <input class="form-control" type="email" name="email" value="{{ $publisher->email }}">
                    </div>
                  </div>

                  
    <div class="form-group row">
      <label class="col-lg-3 col-form-label form-control-label">Payout Method</label>
      <div class="col-lg-9">
        <select class="form-control" name="payout_method">
          <option value="bank" {{ $publisher->payout_method == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
          <option value="paypal" {{ $publisher->payout_method == 'paypal' ? 'selected' : '' }}>PayPal</option>
          <option value="crypto" {{ $publisher->payout_method == 'crypto' ? 'selected' : '' }}>Crypto</option>
        </select>
      </div>
    </div>

    <div class="form-group row">
      <label class="col-lg-3 col-form-label form-control-label">Bank Name</label>
      <div class="col-lg-9">
        <input class="form-control" type="text" name="bank_name" value="{{ $publisher->bank_name }}">
      </div>
    </div>

    <div class="form-group row">
      <label class="col-lg-3 col-form-label form-control-label">Account Number</label>
      <div class="col-lg-9">
        <input class="form-control" type="text" name="account_number" value="{{ $publisher->account_number }}">
      </div>
    </div>

    <div class="form-group row">
      <label class="col-lg-3 col-form-label form-control-label">IFSC Code</label>
      <div class="col-lg-9">
        <input class="form-control" type="text" name="ifsc_code" value="{{ $publisher->ifsc_code }}">
      </div>
    </div>

    <div class="form-group row">
      <label class="col-lg-3 col-form-label form-control-label">PayPal Email</label>
      <div class="col-lg-9">
        <input class="form-control" type="email" name="paypal_email" value="{{ $publisher->paypal_email }}">
      </div>
    </div>

    <div class="form-group row">
      <label class="col-lg-3 col-form-label form-control-label">Crypto Wallet</label>
      <div class="col-lg-9">
        <input class="form-control" type="text" name="crypto_wallet" value="{{ $publisher->crypto_wallet }}">
      </div>
    </div>


                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label">Status</label>
                    <div class="col-lg-9">
                      <select class="form-control" name="status">
                        <option value="active" {{ $publisher->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $publisher->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ $publisher->status == 'suspended' ? 'selected' : '' }}>Suspended</option>
                      </select>
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"></label>
                    <div class="col-lg-9">
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                      <a href="{{ route('admin.publishers') }}" class="btn btn-secondary">Cancel</a>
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
