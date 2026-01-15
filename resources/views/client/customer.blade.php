<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Customer - Customer Shop</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
    rel="icon"
    href="{{ asset('admin/assets/img/kaiadmin/jww.jpg') }}"
    type="image/x-icon"
  />

    <!-- Fonts and icons -->
    <script src="{{ asset('admin/assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["{{ asset('admin/assets/css/fonts.min.css') }}"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/kaiadmin.min.css') }}" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/demo.css') }}" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="dashboard" class="logo">
              <img
                src="{{ asset('admin/assets/img/kaiadmin/jww.jpg') }}"
                alt="navbar brand"
                class="navbar-brand"
                height="40"
              />
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item ">
                <a href="dashboard">
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                </a>

              </li>
              
              <li class="nav-item active show">
                <a data-bs-toggle="collapse" href="#maps">
                    <i class="fas fa-user"></i>
                  <p>Customer List</p>
                  <span ></span>
                </a>

              </li>

              <li class="nav-item">
                <a href="bill">
                  <i class="fas fa-file-invoice-dollar"></i>
                  <p>Bill List</p>
                  <span ></span>
                </a>

              </li>

            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="index.html" class="logo">
                <img
                  src="{{ asset('admin/assets/img/kaiadmin/logo_light.svg') }}"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <nav
          class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
        >
          <div class="container-fluid">


            <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">


              <li class="nav-item topbar-user dropdown hidden-caret">
                <a
                  class="dropdown-toggle profile-pic"
                  data-bs-toggle="dropdown"
                  href="#"
                  aria-expanded="false"
                >
                  <div class="avatar-sm">
                    @if(Auth::guard('web')->user()->profile_image)
                    <img src="{{ asset('' . Auth::guard('web')->user()->profile_image) }}" alt="Profile Image" class="rounded-circle" width="50" height="50">

                @else
                    <img src="{{ asset('admin/assets/img/me.jpeg') }}" alt="Profile" class="rounded-circle" width="60" height="40">
                @endif
                  </div>
                  <span class="profile-username">
                    {{-- <span class="op-7">Hi,</span> --}}
                    <span class="d-none d-md-block dropdown-toggle ps-2">Welcome !
                      {{ Auth::guard('web')->user()->name }}
                  </span>
                  </span>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                  <div class="dropdown-user-scroll scrollbar-outer">
                    <li>
                      <div class="user-box">
                        <div class="avatar-lg">
                            @if(Auth::guard('web')->user()->profile_image)
                      <img src="{{ asset('' . Auth::guard('web')->user()->profile_image) }}" alt="Profile Image" class="rounded-circle" width="50" height="50">

                  @else
                      <img src="{{ asset('admin/assets/img/me.jpeg') }}" alt="Profile" class="rounded-circle" width="60" height="40">
                  @endif
                        </div>
                        <div class="u-text">
                          <span class="d-none d-md-block dropdown-toggle ps-2">
                              {{ Auth::guard('web')->user()->name }}
                          </span>
                          <span class="d-none d-md-block dropdown-toggle ps-2">
                              {{ Auth::guard('web')->user()->email }}
                          </span>

                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                      <a href="javascript:void(0);" id="openProfileModal" class="dropdown-item">
                          <i class="bi bi-person"></i>
                          <span>My Profile</span>
                      </a>

                      <div class="dropdown-divider"></div>
                      {{-- <a class="dropdown-item" href="#">Account Setting</a> --}}
                      {{-- <div class="dropdown-divider"></div> --}}
                                            <li>
                      <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center btn btn-link" style="border: none; background: none;">
                          <i class="bi bi-box-arrow-right"></i>
                          <span>Sign Out</span>
                        </button>
                      </form>
                    </li>
                    </li>
                  </div>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
          <!-- End Navbar -->
        </div>

        <div class="container">
        @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

            <div class="page-inner">
              <div class="page-header">
                <h3 class="fw-bold mb-3">Customers List</h3>
                <ul class="breadcrumbs mb-3">
                  <li class="nav-home">
                    <a href="dashboard">
                      <i class="icon-home"></i>
                    </a>
                  </li>
                  <li class="separator">
                    <i class="icon-arrow-right"></i>
                  </li>
                  {{-- <li class="nav-item">
                    <a href="#">Customer</a>
                  </li>
                  <li class="separator">
                    <i class="icon-arrow-right"></i>
                  </li> --}}
                  <li class="nav-item">
                    <a href="#">Customers List</a>
                  </li>
                </ul>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="card">

                    <div class="card-header d-flex justify-content-between">
                        <h4 class="card-title">Customers List</h4>
                        <button id="addCustomerBtn" type="button" class="btn btn-primary">
                          Add Customer
                      </button>
                    </div>

                    <div class="card-body">
                      <div class="table-responsive">
                        <table id="customerTable" class="display table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    {{-- <th>Client</th> --}}
                                    <th>Customer Name</th>
                                    <th>Customer Number</th>
                                    <th>Remain Labor Cost</th>
                                    <th>Remain Fine Cost</th>
                                    <th>Total Bill</th>
                                    {{-- <th>Action</th> --}}
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customers as $client)
                                    <tr>
                                        <th scope="row">{{ $client->id }}</th>
                                        {{-- <td>{{ $client->user ? $client->user->name : 'N/A' }}</td> <!-- Ensure user name exists --> --}}
                                        <td>{{ $client->customer_name }}</td>
                                        <td>{{ $client->customer_number }}</td>
                                        <td>{{ number_format($client->remain_labor_cost, 3) }}</td>
                                        <td>{{ number_format($client->remain_fine_cost, 3) }}</td>
                                        <td>{{ $client->total_bill }}</td>
                                        {{-- <td>
                                            <a href="{{ route('client.customerbill', $client->id) }}" class="btn btn-primary">View</a>
                                        </td> --}}
                                        <td>
                                            <a href="{{ route('client.customerallbill', $client->id) }}" class="btn btn-primary">View All</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                      </div>
                    </div>
                  </div>
                </div>




              </div>
            </div>
          </div>


      </div>


      <!-- Custom template | don't include it in your project! -->

      <!-- End Custom template -->
    </div>




    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="profileModalLabel">Edit My Profile</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <form id="profileForm" method="POST" action="{{ route('client.updateProfile') }}" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')

                      <!-- Display Validation Errors -->
                      @if ($errors->any())
                          <div class="alert alert-danger">
                              <ul>
                                  @foreach ($errors->all() as $error)
                                      <li>{{ $error }}</li>
                                  @endforeach
                              </ul>
                          </div>
                      @endif

                      <!-- Name Field -->
                      <div class="mb-3">
                          <label for="name" class="form-label">Name</label>
                          <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name }}" required>
                      </div>

                      <!-- Email Field -->
                      <div class="mb-3">
                          <label for="email" class="form-label">Email</label>
                          <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email }}" required>
                      </div>

                      <!-- Shop Name Field -->
                      <div class="mb-3">
                          <label for="shop_name" class="form-label">Shop Name</label>
                          <input type="text" class="form-control" id="shop_name" name="shop_name" value="{{ Auth::user()->shop_name ?? '' }}" required>
                      </div>

                      <!-- Profile Image Field -->
                      <div class="mb-3">
                          <label for="profile_image" class="form-label">Shop Logo</label>
                          <input type="file" class="form-control" id="profile_image" name="profile_image">
                          @if(Auth::user()->profile_image)
                              <div class="mt-2">
                                  <img src="{{ asset('' . Auth::guard('web')->user()->profile_image) }}" alt="Profile Image" class="rounded-circle" width="100" height="100">
                              </div>
                          @endif
                      </div>

                      <!-- Password Field -->
                      <div class="mb-3">
                          <label for="password" class="form-label">New Password</label>
                          <input type="password" class="form-control" id="password" name="password">

                      </div>

                      <!-- Submit Button -->
                      
                 
              </div>
              <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Save Changes</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              </div>
              </form>
          </div>
      </div>
  </div>





  <div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCustomerModalLabel">Add Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="customerForm" action="{{ route('client.customer.store') }}" method="POST">
                    @csrf

                    <!-- Display Validation Errors -->

                    <!-- Customer Name -->
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Customer Name</label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                    </div>

                    <!-- Customer Number -->
                    <div class="mb-3">
                        <label for="customer_number" class="form-label">Customer Number</label>
                        <input type="number" class="form-control" id="customer_number" name="customer_number"
                        required maxlength="10"
                        oninput="this.value = this.value.replace(/^0+/, '').slice(0, 10);"
                        onkeypress="return event.charCode === 0 || /\d/.test(event.key) && this.value.length < 10;" />
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-success">Save Customer</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- <script>
  document.addEventListener("DOMContentLoaded", function() {
      document.getElementById('addCustomerBtn').addEventListener('click', function (e) {
          // Show the modal
          var modal = new bootstrap.Modal(document.getElementById('addCustomerModal'));
          modal.show();
      });
  });
</script> -->
<!-- <script>
  document.addEventListener("DOMContentLoaded", function() {

      @if($customerExists)
          document.getElementById('addCustomerBtn').addEventListener('click', function (e) {

              Swal.fire({
                  icon: 'error',
                  title: 'Oops...',
                  text: 'You can only add one customer!',
              });
              e.preventDefault();
          });
      @else

          document.getElementById('addCustomerBtn').addEventListener('click', function (e) {
              var modal = new bootstrap.Modal(document.getElementById('addCustomerModal'));
              modal.show();
          });
      @endif
  });
</script> -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(isset($customerLimitReached) && $customerLimitReached)
            document.getElementById('addCustomerBtn').addEventListener('click', function (e) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'You can only add up to 5 customers!',
                });
                e.preventDefault();
            });
        @else
            document.getElementById('addCustomerBtn').addEventListener('click', function (e) {
                var modal = new bootstrap.Modal(document.getElementById('addCustomerModal'));
                modal.show();
            });
        @endif
    });
</script>

    <!--   Core JS Files   -->
    <script src="{{ asset('admin/assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/core/bootstrap.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('admin/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

    <!-- Chart JS -->
    <script src="{{ asset('admin/assets/js/plugin/chart.js/chart.min.js') }}"></script>

    <!-- jQuery Sparkline -->
    <script src="{{ asset('admin/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Chart Circle -->
    <script src="{{ asset('admin/assets/js/plugin/chart-circle/circles.min.js') }}"></script>

    <!-- Datatables -->
    <script src="{{ asset('admin/assets/js/plugin/datatables/datatables.min.js') }}"></script>

    <!-- Bootstrap Notify -->
    <script src="{{ asset('admin/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

    <!-- jQuery Vector Maps -->
    <script src="{{ asset('admin/assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/plugin/jsvectormap/world.js') }}"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset('admin/assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Kaiadmin JS -->
    <script src="{{ asset('admin/assets/js/kaiadmin.min.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("openProfileModal").addEventListener("click", function() {
                var myModal = new bootstrap.Modal(document.getElementById("profileModal"));
                myModal.show();
            });
        });
        </script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="{{ asset('admin/assets/js/setting-demo.js') }}"></script>
    {{-- <script src="admin/assets/js/demo.js"></script> --}}
    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });
    </script>
        <script>
            $(document).ready(function() {
              $('#customerTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true
              });
            });
          </script>
  </body>
</html>


