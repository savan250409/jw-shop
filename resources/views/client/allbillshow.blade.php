<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>client - Bill Show</title>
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
                <a href="{{ asset('client/dashboard') }}">
                    <i class="fas fa-home"></i>
                    <p>Dashboard</p>
                  </a>

            </li>
            <li class="nav-item active show">
              <a href="{{ asset('client/customer') }}" onclick="event.preventDefault(); window.location = this.href;">
                <i class="fas fa-user"></i>
                <p>Customer List</p>
                <span></span>
              </a>
            </li>

              <li class="nav-item">
                <a data-bs-toggle="collapse" href="{{ asset('client/bill') }}" onclick="event.preventDefault(); window.location = this.href;">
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
            <div class="page-inner">
              <div class="page-header">
                <h3 class="fw-bold mb-3">Bill Summary</h3>
                <ul class="breadcrumbs mb-3">
                  <li class="nav-home">
                    <a href="{{ asset('client/dashboard') }}" onclick="event.preventDefault(); window.location = this.href;">
                      <i class="icon-home"></i>
                    </a>
                  </li>
                  <li class="separator">
                    <i class="icon-arrow-right"></i>
                  </li>
                  <li class="nav-item">
                    <a href="{{ asset('client/customer') }}" onclick="event.preventDefault(); window.location = this.href;">Customer List</a>
                  </li>
                  <li class="separator">
                    <i class="icon-arrow-right"></i>
                  </li>
                  <li class="nav-item">
                    <a href="#">Bill Summary</a>
                  </li>

                </ul>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="card">
                    <div class="card-header d-flex justify-content-between">
                      <h4 class="card-title"></h4>
                      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#costModal">
                        Add Cost
                      </button>
                    <div class="modal fade" id="costModal" tabindex="-1" aria-labelledby="costModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="costModalLabel">Add Cost</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form id="costForm">
                                        @csrf
                                        <input type="hidden" id="customer_id" name="customer_id" value="{{ $customer->id }}">

                                        <div class="mb-3">
                                            <label for="customer_name" class="form-label">Customer Name</label>
                                            <input type="text" class="form-control" value="{{ $customer->customer_name }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label for="receive_labor_cost" class="form-label">Received Labor Cost</label>
                                            <input type="float" class="form-control" id="receive_labor_cost" name="receive_labor_cost"  >
                                        </div>

                                        <div class="mb-3">
                                            <label for="receive_fine_cost" class="form-label">Received Fine Cost</label>
                                            <input type="float" class="form-control" id="receive_fine_cost" name="receive_fine_cost">
                                        </div>

                                        <button type="submit" class="btn btn-success">Save Cost</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                  </div>
                    <div class="card-body">
                      <div class="table-responsive">

                        <div class="container">

                            <div class="text-center my-3">
                                <h2>Bill Summary</h2>

                                <h4>{{ $customer->user->name }}</h4>
                                <p>{{ $customer->user->shop_name }}</p>
                                <p>{{ $customer->customer_name }}</p>
                            </div>

                            <div class="d-flex justify-content-center mb-3">
                                <button type="button" class="btn btn-warning mx-2 hover:bg-danger" data-bs-toggle="modal" data-bs-target="#viewAllInvoiceModal">View Invoice</button>
                                <button type="button" class="btn btn-warning mx-2" data-bs-toggle="modal" data-bs-target="#viewTotalModal">View Total</button>
                                <button type="button" class="btn btn-warning mx-2" data-bs-toggle="modal" data-bs-target="#viewReceivedModal">View Received</button>
                            </div>




                            <!-- View Invoice Modal -->
                            <div class="modal fade" id="viewAllInvoiceModal" tabindex="-1" aria-labelledby="viewAllInvoiceModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="viewAllInvoiceModalLabel">View All Invoice</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            @foreach($bills as $bill)
                                                <p><strong>Invoice No:</strong> {{ str_replace(['[', ']'], '', $bill->invoice_no) }}</p>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- View Total Modal -->
                            <div class="modal fade" id="viewTotalModal" tabindex="-1" aria-labelledby="viewTotalModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="viewTotalModalLabel">View All Total</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            @php
                                                $totalLaborCost = 0;
                                                $totalFineCost = 0;
                                            @endphp
                                            @foreach($bills as $bill)
                                                {{-- <p><strong>Total Labor Cost:</strong> {{ $bill->total_labor_cost }}</p>
                                                <p><strong>Total Fine Cost:</strong> {{ $bill->total_fine_cost }}</p> --}}
                                                @php
                                                    $totalLaborCost += floatval($bill->total_labor_cost);
                                                    $totalFineCost += floatval($bill->total_fine_cost);
                                                @endphp
                                            @endforeach
                                            <p><strong>Total Labor Cost:</strong> {{ number_format($totalLaborCost, 3) }}</p>
                                            <p><strong>Total Fine Cost:</strong> {{ number_format($totalFineCost, 3) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- View Received Modal -->
                            <div class="modal fade" id="viewReceivedModal" tabindex="-1" aria-labelledby="viewReceivedModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="viewReceivedModalLabel">View All Received</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">

                                                <p><strong>Received Labor Cost:</strong>₹{{ number_format(floatval($received_labor_cost), 3) }}</p>
                                                <p><strong>Received Fine Cost:</strong> ₹{{ number_format(floatval($received_fine_cost), 3) }}</p>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <table class="table table-bordered text-center">
                                <thead class="table-warning">
                                    <tr>
                                        <th>NO</th>
                                        <th>Item</th>
                                        <th>W</th>
                                        <th>LC</th>
                                        <th>OC(₹)</th>
                                        <th>Total(₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $count = 1; @endphp
                                    @foreach($bills as $bill)
                                        @php
                                            $itemCodes = json_decode($bill->item_code, true) ?? [];
                                            $weights = json_decode($bill->weight, true) ?? [];
                                            $laborCosts = json_decode($bill->labor_cost, true) ?? [];
                                            $itemFines = json_decode($bill->item_fine, true) ?? [];
                                            $extraCosts = json_decode($bill->item_extra_cost, true) ?? [];
                                            $itemCount = max(
                                                is_countable($itemCodes) ? count($itemCodes) : 0,
                                                is_countable($weights) ? count($weights) : 0,
                                                is_countable($laborCosts) ? count($laborCosts) : 0,
                                                is_countable($itemFines) ? count($itemFines) : 0,
                                                is_countable($extraCosts) ? count($extraCosts) : 0
                                            );
                                        @endphp

                                        @for ($i = 0; $i < $itemCount; $i++)
                                            <tr>
                                                <td>{{ $count++ }}</td>
                                                <td>{{ $itemCodes[$i] }}</td>
                                                <td>{{ $weights[$i] ?? '' }}</td>
                                                <td>{{ $laborCosts[$i] ?? '' }}</td>
                                                <td>{{ $extraCosts[$i] ?? '' }}</td>
                                                <td>{{ isset($weights[$i]) && isset($laborCosts[$i]) ? number_format($weights[$i] * $laborCosts[$i] / 100, 3) : '' }}</td>
                                            </tr>
                                        @endfor
                                    @endforeach
                                </tbody>
                            </table>



                            <div class="row mt-0">


                                <div class="col-md-4">
                                    <h5 class="fw-bold">Received Cost</h5>
                                    <div class="p-2 border rounded-3 bg-light shadow-sm">
                                        <p><strong>Received Labor Cost:</strong> ₹{{ number_format($received_labor_cost, 3, '.', '') }}</p>
                                        <p><strong>Received Fine Cost:</strong> ₹{{ number_format($received_fine_cost, 3, '.', '') }}</p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <h5 class="fw-bold">Remaining Cost</h5>
                                    <div class="p-2 border rounded-3 bg-light shadow-sm">
                                        <p><strong>Remaining Labor Cost:</strong> ₹{{ number_format($total_remain_labor_cost, 3) }}</p>
                                        <p><strong>Remaining Fine Cost:</strong> ₹{{ number_format($total_remain_fine_cost, 3) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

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


<!-- Bootstrap Modal -->
<div class="modal fade" id="billModal" tabindex="-1" aria-labelledby="billModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="billModalLabel">Bill Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="modalContent">
                    <!-- Content will be loaded dynamically here -->
                </div>
            </div>
        </div>
    </div>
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
                      @if ($errors->any())
                          <div class="alert alert-danger">
                              <ul>
                                  @foreach ($errors->all() as $error)
                                      <li>{{ $error }}</li>
                                  @endforeach
                              </ul>
                          </div>
                      @endif

                      <!-- Customer Name -->
                      <div class="mb-3">
                          <label for="customer_name" class="form-label">Customer Name</label>
                          <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                      </div>

                      <!-- Customer Number -->
                      <div class="mb-3">
                          <label for="customer_number" class="form-label">Customer Number</label>
                          <input type="text" class="form-control" id="customer_number" name="customer_number" required>
                      </div>

                      <!-- Submit Button -->
                      <button type="submit" class="btn btn-success">Save Customer</button>
                  </form>
              </div>
          </div>
      </div>
  </div>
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

$('#viewInvoiceModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var invoiceNo = button.data('invoice');

    var modal = $(this);
    modal.find('#invoiceNo').text(invoiceNo);
});

    </script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        $('#costForm').on('submit', function (e) {
            e.preventDefault();

            $.ajax({
                url: "/save-cost",
                type: "POST",
                data: $(this).serialize(),
                success: function (response) {

                    $('#costModal').modal('hide');
                    location.reload();
                },
                error: function (error) {
                    console.log(error);
                    Swal.fire({
                      icon: 'error',
                      title: 'Oops...',
                      text: 'Check your cost amount!'
                    });
                }
            });
        });
    });
</script>


  </body>
</html>


