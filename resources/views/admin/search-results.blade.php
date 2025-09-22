@include('admin.header')

<div class="content-wrapper">
  <div class="container mt-4">
    <h4 class="mb-4">
      <i class="zmdi zmdi-search text-info"></i> 
      Search Results for: <span class="text-warning">{{ $q }}</span>
    </h4>

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs" id="searchTabs" role="tablist">
      <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#customers">Customers</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#publishers">Publishers</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#categories">Categories</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#uploads">Uploads</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#purchases">Purchases</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#messages">Messages</a></li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content mt-3">

      <!-- Customers -->
      <div class="tab-pane fade show active" id="customers">
        <ul class="list-group">
          @forelse($customers as $c)
            <a href="{{ route('admin.customers.show',$c->id) }}" class="list-group-item list-group-item-action">
              {{ $c->name }} <span class="badge badge-info">{{ $c->email }}</span>
            </a>
          @empty
            <li class="list-group-item text-muted">No customers found</li>
          @endforelse
        </ul>
      </div>

      <!-- Publishers -->
      <div class="tab-pane fade" id="publishers">
        <ul class="list-group">
          @forelse($publishers as $p)
            <a href="{{ route('admin.publishers.show',$p->id) }}" class="list-group-item list-group-item-action">
              {{ $p->name }} <span class="badge badge-primary">{{ $p->email }}</span>
            </a>
          @empty
            <li class="list-group-item text-muted">No publishers found</li>
          @endforelse
        </ul>
      </div>

      <!-- Categories -->
      <div class="tab-pane fade" id="categories">
        <ul class="list-group">
          @forelse($categories as $cat)
            <a href="{{ route('admin.categories.show',$cat->id) }}" class="list-group-item list-group-item-action">
              {{ $cat->name }}
            </a>
          @empty
            <li class="list-group-item text-muted">No categories found</li>
          @endforelse
        </ul>
      </div>

      <!-- Uploads -->
      <div class="tab-pane fade" id="uploads">
        <ul class="list-group">
          @forelse($uploads as $u)
            <a href="{{ route('admin.uploads.show',$u->id) }}" class="list-group-item list-group-item-action">
              {{ $u->title }}
            </a>
          @empty
            <li class="list-group-item text-muted">No uploads found</li>
          @endforelse
        </ul>
      </div>

      <!-- Purchases -->
      <div class="tab-pane fade" id="purchases">
        <ul class="list-group">
          @forelse($purchases as $pur)
            <a href="{{ route('admin.purchases.show',$pur->id) }}" class="list-group-item list-group-item-action">
              Purchase #{{ $pur->id }} - ${{ $pur->price }}
            </a>
          @empty
            <li class="list-group-item text-muted">No purchases found</li>
          @endforelse
        </ul>
      </div>

      <!-- Messages -->
      <div class="tab-pane fade" id="messages">
        <ul class="list-group">
          @forelse($messages as $msg)
            <a href="{{ route('admin.messages.show',$msg->id) }}" class="list-group-item list-group-item-action">
              <strong>{{ $msg->subject }}</strong> - {{ Str::limit($msg->body, 50) }}
            </a>
          @empty
            <li class="list-group-item text-muted">No messages found</li>
          @endforelse
        </ul>
      </div>

    </div>
  </div>
</div>

@include('admin.footer')
