@include('admin.header')
<style>
  /* Modal Background */
  .custom-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.5);

    
    align-items: center;      /* vertical center */
    justify-content: center;  /* horizontal center */
    padding: 20px;            /* edges se spacing */
  }

  /* Modal Content */
  .custom-modal-content {
    background: 
      linear-gradient(135deg, rgba(26, 26, 46, 0.8), rgba(22, 33, 62, 0.8), rgba(15, 52, 96, 0.8)),
      url('/img/1.gif');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    padding: 20px;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;       /* screen ka 80% height */
    border-radius: 5px;
    position: relative;
    color: #fff;

    overflow-y: auto;       /* scroll sirf modal ke andar */
    word-wrap: break-word;
  }

  /* Close Button */
  .close-modal {
    position: absolute;
    top: 10px; right: 15px;
    font-size: 22px;
    cursor: pointer;
    color: #fff;
  }

  .close-modal:hover {
    color: #fff;
  }
  span {
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 100px; /* adjust width */
    display: inline-block;
}

</style>

<div class="clearfix"></div>
<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Contact Messages</h5>

        

        <div class="d-flex justify-content-end mb-3">
          <input type="text" id="customerSearch" class="form-control w-25" placeholder="Search...">
        </div>
<div class="mb-3">
    <button class="btn btn-secondary btn-sm" onclick="filterMessages('all')">All</button>
    <button class="btn btn-danger btn-sm" onclick="filterMessages('spam')">Spam</button>
    <button class="btn btn-success btn-sm" onclick="filterMessages('normal')">Normal</button>
</div>

        <div class="table-responsive">
          <table class="table table-hover" id="customersTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($messages as $index => $msg)
           <tr>
    <td>{{ $index + 1 }}</td>
    <td style="display: flex; align-items: center; gap: 5px; white-space: nowrap;">
    <span>{{ Str::limit($msg->name, 10) }}</span>
    @if($msg->is_spam)
        <span class="badge badge-warning" title="Marked as Spam">
            <i class="fa fa-exclamation-triangle"></i> Spam
        </span>
    @endif
</td>

    <td>{{ Str::limit($msg->email, 10) }}</td>
    <td>{{ $msg->phone }}</td>
    <td>
        {{ Str::limit($msg->subject, 10) }}
        @if($msg->is_spam)
            <i class="fa fa-exclamation-circle text-warning" title="Spam message"></i>
        @endif
    </td>
    <td>
        <button class="btn btn-sm btn-info" onclick="openModal('viewModal{{ $msg->id }}')">View</button>
    </td>
    <td>
        <button class="btn btn-sm btn-success" onclick="openModal('replyModal{{ $msg->id }}')">Reply</button>
        <form method="POST" action="{{ route('admin.messages.delete', $msg->id) }}" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </td>
</tr>


              @empty
              <tr><td colspan="7" class="text-center">No messages found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modals -->
@foreach($messages as $msg)
  <!-- View Modal -->
  <div id="viewModal{{ $msg->id }}" class="custom-modal">
    <div class="custom-modal-content">
      <span class="close-modal" onclick="closeModal('viewModal{{ $msg->id }}')">&times;</span>
      <h4>Full Message from {{ $msg->name }}</h4>
      <p><strong>Email:</strong> {{ $msg->email }}</p>
      <p><strong>Phone:</strong> {{ $msg->phone }}</p>
      <p><strong>Subject:</strong> {{ $msg->subject }}</p>
      <p><strong>Message:</strong><br>{{ $msg->message }}</p>
    </div>
  </div>

  <!-- Reply Modal -->
  <div id="replyModal{{ $msg->id }}" class="custom-modal">
    <div class="custom-modal-content">
      <span class="close-modal" onclick="closeModal('replyModal{{ $msg->id }}')">&times;</span>
      <h4>Reply to {{ $msg->email }}</h4>
      <form method="POST" action="{{ route('admin.messages.reply', $msg->id) }}">
        @csrf
        <textarea name="reply" class="form-control" rows="5" placeholder="Write your reply here..." required></textarea>
        <br>
        <button type="submit" class="btn btn-primary">Send Reply</button>
      </form>
    </div>
  </div>
@endforeach

<script>
  // Search Functionality
  document.getElementById("customerSearch").addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    const rows = document.querySelectorAll("#customersTable tbody tr");
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
    });
  });

  // Open Modal
  function openModal(id) {
    document.getElementById(id).style.display = "flex";
  }

  // Close Modal
  function closeModal(id) {
    document.getElementById(id).style.display = "none";
  }

  // Close Modal on Click Outside
  window.onclick = function(event) {
    document.querySelectorAll('.custom-modal').forEach(modal => {
      if (event.target === modal) {
        modal.style.display = "none";
      }
    });
  };

  function filterMessages(type) {
    const rows = document.querySelectorAll("#customersTable tbody tr");
    rows.forEach(row => {
        const spamBadge = row.querySelector('.badge-warning'); // check for spam badge
        const isSpam = spamBadge !== null; // if badge exists, it's spam

        if (type === 'all') {
            row.style.display = '';
        } else if (type === 'spam') {
            row.style.display = isSpam ? '' : 'none';
        } else if (type === 'normal') {
            row.style.display = !isSpam ? '' : 'none';
        }
    });
}

</script>

@include('admin.footer')
