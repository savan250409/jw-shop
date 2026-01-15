<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title> @yield('page_title') - Jwellers shop</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="admin/assets/img/kaiadmin/jww.jpg"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="admin/assets/js/plugin/webfont/webfont.min.js"></script>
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
          urls: ["admin/assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="admin/assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="admin/assets/css/plugins.min.css" />
    <link rel="stylesheet" href="admin/assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="admin/assets/css/demo.css" />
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

            <a href="/index.html" class="logo">
              <img
              src="admin/assets/img/kaiadmin/jww.jpg"
              alt="navbar brand"
              class="navbar-brand"
              height="50"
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
                <li class="nav-item @yield('user_list')">
                    <a data-bs-toggle="collapse" href="#maps">
                        <i class="fas fa-user"></i>
                      <p>Client</p>
                      <span class="caret"></span>
                    </a>
                    <div class="collapse @yield('user')" id="maps">
                      <ul class="nav nav-collapse">
                        <li class="@yield('user_list')">
                          <a href="userlist">
                            <span class="sub-item">Client</span>
                          </a>
                        </li>

                      </ul>
                    </div>
                  </li>

                  <li class="nav-item @yield('customer_list')">
                    <a data-bs-toggle="collapse" href="#base">
                      <i class="fas fa-users"></i>
                      <p>Customer</p>
                      <span class="caret"></span>
                    </a>
                    <div class="collapse @yield('customer')" id="base">
                      <ul class="nav nav-collapse">
                        <li class=" @yield('customer_list')">
                          <a href="customerlist">
                            <span class="sub-item">Customer list</span>
                          </a>
                        </li>

                      </ul>
                    </div>
                  </li>

                <li class="nav-item">
                  <a data-bs-toggle="collapse" href="#forms">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <p>Bills</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse" id="forms">
                    <ul class="nav nav-collapse">
                      <li>
                        <a href="billslist">
                          <span class="sub-item">Bill List</span>
                        </a>
                      </li>
                    </ul>
                  </div>
                </li>
                <li class="nav-item @yield('cost_list')">
                  <a data-bs-toggle="collapse" href="#tables">
                    <i class="fas fa-money-bill-wave"></i>
                    <p>Cost</p>
                    <span class="caret"></span>
                  </a>
                  <div class="collapse @yield('cost')" id="tables">
                    <ul class="nav nav-collapse">
                      <li class="@yield('cost_list')">
                        <a href="costlist">
                          <span class="sub-item">Cost List</span>
                        </a>
                      </li>

                    </ul>
                  </div>
                </li>

                <li class="nav-item @yield('feedback_list')">
                    <a data-bs-toggle="collapse" href="#feedback">
                      <i class="fas fa-comment"></i>
                      <p>Feedback</p>
                      <span class="caret"></span>
                    </a>
                    <div class="collapse @yield('feedback')" id="feedback">
                      <ul class="nav nav-collapse">
                        <li class="@yield('feedback_list')">
                          <a href="{{route('client.feedback')}}">
                            <span class="sub-item">Feedback List</span>
                          </a>
                        </li>

                      </ul>
                    </div>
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
        <div class="section__content section__content--p30">
          <div class="container-fluid">
              @section('container')
              @show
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

    <div class="modal fade" id="updateUserModal" tabindex="-1" aria-labelledby="updateUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="updateUserModalLabel">Update User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="updateUserForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" id="userId" name="user_id">
                        <div class="mb-3">
                            <label for="userName" class="form-label">Name</label>
                            <input type="text" class="form-control" id="userName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="userEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="userEmail" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="userNumber" class="form-label">Phone No.</label>
                            <input type="text" class="form-control" id="userNumber" name="number">
                        </div>
                        <div class="mb-3">
                            <label for="userVerified" class="form-label">Verified</label>
                            <input type="number" class="form-control" id="userVerified" name="verified" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="userSetlimit" class="form-label">Login Limit</label>
                            <input type="number" class="form-control" id="userSetlimit" name="set_limit" required>
                        </div>
                        <div class="mb-3">
                            <label for="userPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="userPassword" name="password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Is Subscription?</label><br>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="is_subscription" id="subscriptiontrue" value="true">
                                <label class="form-check-label" for="subscriptionYes">True</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="is_subscription" id="subscriptionflase" value="false">
                                <label class="form-check-label" for="subscriptionNo">False</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!--   Core JS Files   -->
    <script src="{{ asset('admin/assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="admin/assets/js/core/popper.min.js"></script>
    <script src="admin/assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="admin/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="admin/assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="admin/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="admin/assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="admin/assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="admin/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="admin/assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="admin/assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="admin/assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="admin/assets/js/kaiadmin.min.js"></script>
    <!-- DataTables CSS -->

    <script>

        document.getElementById('openProfileModal').addEventListener('click', function () {
            var myModal = new bootstrap.Modal(document.getElementById('profileModal'), {
                keyboard: false
            });
            myModal.show();
        });

        function openUpdateModal(user) {

    document.getElementById('userId').value = user.id;
    document.getElementById('userName').value = user.name;
    document.getElementById('userEmail').value = user.email;
    document.getElementById('userNumber').value = user.number;
    document.getElementById('userVerified').value = user.verified;
    document.getElementById('userSetlimit').value = user.set_limit;

    document.getElementById('userPassword').value = '';

    document.getElementById('updateUserForm').action = `/users/update/${user.id}`;
    if (user.is_subscription === "true") {
    document.getElementById('subscriptiontrue').checked = true;
} else {
    document.getElementById('subscriptionflase').checked = true;
}
    const updateModal = new bootstrap.Modal(document.getElementById('updateUserModal'));
    updateModal.show();
}
    </script>

    <script src="admin/assets/js/setting-demo.js"></script>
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
        $('#userTable, #customerTable, #costTable, #billTable, #FeedbackTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            responsive: true
        });
        });
      </script>

  </body>
</html>

