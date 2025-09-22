@include('user.header')

<div class="content-wrapper">
  <div class="container-fluid">
    <h3 style="color:var(--neon-cyan);">My Downloads</h3>

    <div class="card mt-3">
      <div class="card-body">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>#</th>
              <th>Product</th>
              <th>Type</th>
              <th>Price</th>
              <th>Purchased At</th>
              <th>Download</th>
            </tr>
          </thead>
          <tbody>
            @forelse($downloads as $i => $item)
              <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->item_title }}</td>
                <td>{{ $item->item_type }}</td>
                <td>${{ number_format($item->price,2) }}</td>
                <td>{{ $item->created_at->format('Y-m-d H:i') }}</td>
                <td>
                  @if($item->upload && $item->upload->file_path)
                    <a href="{{ asset($item->upload->file_path) }}" class="btn btn-sm btn-success" download>
                      Download
                    </a>
                  @else
                    N/A
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center">No downloads available.</td>
              </tr>
            @endforelse
          </tbody>
        </table>

        {{ $downloads->links('pagination::bootstrap-4') }}
      </div>
    </div>
  </div>
</div>

@include('user.footer')
