@include('admin.header')

<div class="clearfix"></div>

<div class="content-wrapper">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Publishers</h5>

        <div class="d-flex justify-content-between mb-3">
          <div>
            <button class="btn btn-info">Add New</button>
          </div>
          <div>
            <input type="text" id="publisherSearch" class="form-control" placeholder="Search...">
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-hover" id="publishersTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Uploads</th>
                <th>Earnings</th>
                <th>Status</th>
                <th>Country</th>
                <th>Contact</th>
                <th>Joined</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th scope="row">1</th>
                <td>Ali Khan</td>
                <td>ali@example.com</td>
                <td>34</td>
                <td>$120.00</td>
                <td><span class="badge badge-success">Active</span></td>
                <td>Pakistan</td>
                <td>+92 300 1234567</td>
                <td>2024-02-10</td>
                <td>
                  <button class="btn btn-sm btn-primary">View</button>
                  <button class="btn btn-sm btn-danger Remove-btn">Remove</button>
                </td>
              </tr>
              <tr>
                <th scope="row">2</th>
                <td>Sara Ahmed</td>
                <td>sara@example.com</td>
                <td>15</td>
                <td>$85.00</td>
                <td><span class="badge badge-warning">Pending</span></td>
                <td>UAE</td>
                <td>+971 500 234567</td>
                <td>2024-05-20</td>
                <td>
                  <button class="btn btn-sm btn-primary">View</button>
                  <button class="btn btn-sm btn-danger Remove-btn">Remove</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div><!--End Row-->

  <!--start overlay-->
  <div class="overlay toggle-menu"></div>
  <!--end overlay-->

</div><!-- End container-fluid-->

</div><!--End content-wrapper-->

<script>
  document.getElementById("customerSearch").addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    const rows = document.querySelectorAll("#customersTable tbody tr");
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
    });
  });
</script>

<script>
  // Search Filter
  document.getElementById("customerSearch").addEventListener("keyup", function () {
    const value = this.value.toLowerCase();
    const rows = document.querySelectorAll("#customersTable tbody tr");
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
    });
  });

  // Remove Button Logic
  document.querySelectorAll(".Remove-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const row = this.closest("tr");
      if (confirm("Are you sure you want to remove this customer?")) {
        row.remove();
      }
    });
  });
</script>

   @include('admin.footer')
