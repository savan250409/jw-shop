<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Customers - Jwellers shop</title>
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
    <!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">

            <a href="{{ asset('dashboard') }}" class="logo">
                <img src="{{ asset('admin/assets/img/kaiadmin/jww.jpg') }}" alt="navbar brand" class="navbar-brand" height="50">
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
                    <a href="{{ asset('dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                      </a>

                </li>
                <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#maps">
                      <i class="fas fa-user"></i>
                    <p>Client</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="maps">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="{{ asset('userlist') }}">
                          <span class="sub-item">Client</span>
                        </a>
                      </li>
                      {{-- <li>
                        <a href="maps/jsvectormap.html">
                          <span class="sub-item">Jsvectormap</span>
                        </a>
                      </li> --}}
                    </ul>
                  </div>
                </li>
                <li class="nav-item active">
                  <a data-bs-toggle="collapse" href="#base">
                      <i class="fas fa-users"></i>
                    <p>Customer</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse show" id="base">
                    <ul class="nav nav-collapse">
                      <li class="active">
                        <a href="{{ asset('customerlist') }}">
                          <span class="sub-item">Customerlist</span>
                        </a>
                      </li>

                    </ul>
                  </div>
                </li>
                {{-- <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#sidebarLayouts">
                    <i class="fas fa-box-open"></i>
                    <p>Item</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="sidebarLayouts">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="{{ asset('itemlist') }}">
                          <span class="sub-item">Item List</span>
                        </a>
                      </li>

                    </ul>
                  </div>
                </li> --}}
                <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#forms">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <p>Bills</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="forms">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="{{ asset('billslist') }}">
                          <span class="sub-item">Bill List</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#tables">
                    <i class="fas fa-money-bill-wave"></i>
                    <p>Cost</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="tables">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="{{ asset('costlist') }}">
                          <span class="sub-item">Cost List</span>
                        </a>
                      </li>

                    </ul>
                  </div>
                </li>

                {{-- <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#maps">
                    <i class="fas fa-map-marker-alt"></i>
                    <p>Maps</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="maps">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="maps/googlemaps.html">
                          <span class="sub-item">Google Maps</span>
                        </a>
                      </li>
                      <li>
                        <a href="maps/jsvectormap.html">
                          <span class="sub-item">Jsvectormap</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>

                <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#charts">
                    <i class="far fa-chart-bar"></i>
                    <p>Charts</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="charts">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="charts/charts.html">
                          <span class="sub-item">Chart Js</span>
                        </a>
                      </li>
                      <li>
                        <a href="charts/sparkline.html">
                          <span class="sub-item">Sparkline</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>

                <li class="nav-item">
                  <a href="widgets.html">
                    <i class="fas fa-desktop"></i>
                    <p>Widgets</p>
                    <span class="badge badge-success">4</span>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="../../documentation/index.html">
                    <i class="fas fa-file"></i>
                    <p>Documentation</p>
                    <span class="badge badge-secondary">1</span>
                  </a>
                </li>

                <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#submenu">
                    <i class="fas fa-bars"></i>
                    <p>Menu Levels</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="submenu">
                    <ul class="nav nav-collapse">
                      <li>
                        <a data-bs-toggle="collapse" href="#subnav1">
                          <span class="sub-item">Level 1</span>
                          <span class="caret"></span>
                        </a>
                        <div class="collapse" id="subnav1">
                          <ul class="nav nav-collapse subnav">
                            <li>
                              <a href="#">
                                <span class="sub-item">Level 2</span>
                              </a>
                            </li>
                            <li>
                              <a href="#">
                                <span class="sub-item">Level 2</span>
                              </a>
                            </li>
                          </ul>
                        </div>
                      </li>
                      <li>
                        <a data-bs-toggle="collapse" href="#subnav2">
                          <span class="sub-item">Level 1</span>
                          <span class="caret"></span>
                        </a>
                        <div class="collapse" id="subnav2">
                          <ul class="nav nav-collapse subnav">
                            <li>
                              <a href="#">
                                <span class="sub-item">Level 2</span>
                              </a>
                            </li>
                          </ul>
                        </div>
                      </li>
                      <li>
                        <a href="#">
                          <span class="sub-item">Level 1</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li> --}}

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
                <li
                  class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none"
                >
                  <a
                    class="nav-link dropdown-toggle"
                    data-bs-toggle="dropdown"
                    href="#"
                    role="button"
                    aria-expanded="false"
                    aria-haspopup="true"
                  >
                    <i class="fa fa-search"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-search animated fadeIn">
                    <form class="navbar-left navbar-form nav-search">
                      <div class="input-group">
                        <input
                          type="text"
                          placeholder="Search ..."
                          class="form-control"
                        />
                      </div>
                    </form>
                  </ul>
                </li>




                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a
                    class="dropdown-toggle profile-pic"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <div class="avatar-sm">
                        @if(Auth::guard('admin')->user()->profile_image)
                        <img src="{{ asset('' . Auth::guard('admin')->user()->profile_image) }}" alt="Profile Image" class="rounded-circle" width="50" height="50">

                    @else
                        <img src="{{ asset('admin/assets/img/messages-3.jpg') }}" alt="Profile" class="rounded-circle" width="50">
                    @endif
                    </div>
                    <span class="profile-username">
                      {{-- <span class="op-7">Hi,</span> --}}
                      <span class="d-none d-md-block dropdown-toggle ps-2">
                        {{ Auth::guard('admin')->user()->name }}
                    </span>
                    </span>
                  </a>
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            @if(Auth::guard('admin')->user()->profile_image)
                            <img src="{{ asset('' . Auth::guard('admin')->user()->profile_image) }}" alt="Profile Image" class="rounded-circle" width="50" height="50">

                        @else
                            <img src="{{ asset('admin/assets/img/messages-3.jpg') }}" alt="Profile" class="rounded-circle" width="50">
                        @endif
                          </div>
                          <div class="u-text">
                            <span class="d-none d-md-block dropdown-toggle ps-2">
                                {{ Auth::guard('admin')->user()->name }}
                            </span>
                            <span class="d-none d-md-block dropdown-toggle ps-2">
                                {{ Auth::guard('admin')->user()->email }}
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
                <h3 class="fw-bold mb-3">Bill List</h3>
                <ul class="breadcrumbs mb-3">
                  <li class="nav-home">
                    <a href="{{ asset('dashboard') }}">
                      <i class="icon-home"></i>
                    </a>
                  </li>
                  <li class="separator">
                    <i class="icon-arrow-right"></i>
                  </li>
                  <li class="nav-item">
                    <a href="{{ asset('customerlist') }}">Customer</a>
                  </li>
                  <li class="separator">
                    <i class="icon-arrow-right"></i>
                  </li>
                  <li class="nav-item">
                    <a href="#">Bill List</a>
                  </li>
                </ul>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="card">
                    <div class="card-header">
                      <h4 class="card-title">Bill List</h4>
                    </div>
                    <div class="card-body">
                      <div class="table-responsive">
                        <div class="container">
                            {{-- <h3>Bill Details for {{ $customer->customer_name }}</h3> --}}

                            <table id="billTable" class="display table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Bill ID</th>
                                        <th>User ID</th>
                                        <th>Customer Name</th>
                                        <th>Bill Date</th>
                                        <th>Invoice No</th>
                                        <th>Total Labor Cost</th>
                                        <th>Total Fine Cost</th>
                                        <th>Weight</th>
                                        <th>Item Code</th>
                                        <th>Labor Cost</th>
                                        {{-- <th>Fine Cost</th> --}}
                                        <th>Remain Labor Cost</th>
                                        <th>Remain Fine Cost</th>
                                        <th>Item Extra Cost</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($customer->bills as $bill)
                                    <tr>
                                        <td>{{ $bill->id }}</td>
                                        <td>{{ $bill->user->name ?? '' }}</td>
                                        <td>{{ $customer->customer_name }}</td>
                                        <td>{{ $bill->bill_date ?? $bill->created_at->format('Y-m-d') }}</td>
                                        <td>{{ str_replace(['[', ']', '"'], '',$bill->invoice_no) }}</td>
                                        <td>{{ str_replace(['[', ']', '"'], '',$bill->total_labor_cost )}}</td>
                                        <td>{{ str_replace(['[', ']', '"'], '',$bill->total_fine_cost) }}</td>
                                        <td>{{ str_replace(['[', ']', '"'], '',$bill->weight) }}</td>
                                        <td>{{str_replace(['[', ']', '"'], '', $bill->item_code )}}</td>
                                        <td>{{str_replace(['[', ']', '"'], '', $bill->labor_cost) }}</td>
                                        {{-- <td>{{ $bill->fine_cost }}</td> --}}
                                        <td>{{ str_replace(['[', ']', '"'], '',$bill->remain_labor_cost )}}</td>
                                        <td>{{ str_replace(['[', ']', '"'], '',$bill->remain_fine_cost )}}</td>
                                        <td>{{ str_replace(['[', ']', '"'], '',$bill->item_extra_cost) }}</td>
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
                  <form id="profileForm" method="POST" action="{{ route('admin.updateProfile') }}" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')

                      <!-- Name Field -->
                      <div class="mb-3">
                          <label for="name" class="form-label">Name</label>
                          <input type="text" class="form-control" id="name" name="name" value="{{ Auth::guard('admin')->user()->name }}" required>
                      </div>

                      <!-- Email Field -->
                      <div class="mb-3">
                          <label for="email" class="form-label">Email</label>
                          <input type="email" class="form-control" id="email" name="email" value="{{ Auth::guard('admin')->user()->email }}" required>
                      </div>

                      <!-- Password Field -->
                      <div class="mb-3">
                          <label for="password" class="form-label">Password</label>
                          <input type="password" class="form-control" id="password" name="password">
                          {{-- <small class="form-text text-muted">Leave blank to keep the current password.</small> --}}
                      </div>

                      <!-- Profile Image Field -->
                      <div class="mb-3">
                          <label for="profile_image" class="form-label">Profile Image</label>
                          <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                          @if(Auth::guard('admin')->user()->profile_image)
                          <img src="{{ asset('' . Auth::guard('admin')->user()->profile_image) }}" alt="Profile Image" class="rounded-circle" width="100" height="100">
                      @else
                          <img src="{{ asset('admin/assets/img/messages-3.jpg') }}" alt="Profile" class="rounded-circle" width="50">
                      @endif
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
    <!--   Core JS Files   -->
    <script src="{{ asset('admin/assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/core/bootstrap.min.js') }}"></script>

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
    <!-- DataTables CSS -->

    <script>
        // Open the profile modal when the "My Profile" link is clicked
        document.getElementById('openProfileModal').addEventListener('click', function () {
            var myModal = new bootstrap.Modal(document.getElementById('profileModal'), {
                keyboard: false
            });
            myModal.show();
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
          $('#billTable').DataTable({
            // Optional configuration options
            paging: true,
            searching: true,
            ordering: true,
            responsive: true
          });
        });
      </script>

  </body>
</html>

