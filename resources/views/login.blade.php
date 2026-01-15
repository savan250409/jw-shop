<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Login - Jwellers shop</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="admin/assets/img/kaiadmin/favicon.ico"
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
  </head>
  <main>
    <div class="container">
        <section class="section register custom-height d-flex flex-column align-items-center justify-content-center py-4">

        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-5 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                {{-- <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <img src="admin/assets/img/nlogo.png" alt="">
                  <span class="d-none d-lg-block">NiceAdmin</span>
                </a> --}}
              </div><!-- End Logo -->

              <div style="margin-top: 10px;" class="card mb-3">

                <div class="card-body">

                  <div class="pt-4 pb-2">
                    {{-- <div class="d-flex justify-content-center">
                      <a href="/" class="logo d-flex align-items-center w-auto">
                        <img src="admin/assets/img/nlogo.png" alt="" style=" height:150px;">

                      </a>
                    </div> --}}
                    <h5 class="card-title text-center pb-0 fs-4">Login to Your Account</h5>
                    <p class="text-center small">Enter your Email & password to login</p>
                  </div>

                 <!-- resources/views/login.blade.php -->
                 <form class="row g-3 needs-validation" method="POST" action="{{ route('login') }}" novalidate>
                  @csrf

                  @if ($errors->any())
                      <div class="alert alert-danger">
                          <ul>
                              @foreach ($errors->all() as $error)
                                  <li>{{ $error }}</li>
                              @endforeach
                          </ul>
                      </div>
                  @endif

                  <div class="col-12">
                      <label for="youremail" class="form-label">Email</label>
                      <input type="email" name="email" class="form-control" id="youremail" value="{{ old('email') }}" placeholder="Enter Your Email" required>
                      <div class="invalid-feedback">Please enter your email address.</div>
                  </div>

                  <div class="col-12">
                      <label for="yourPassword" class="form-label">Password</label>
                      <input type="password" name="password" class="form-control" id="yourPassword" placeholder="Enter Your Password" required>
                      <div class="invalid-feedback">Please enter your password!</div>
                  </div>

                  <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Login</button>
                  </div>
              </form>
                </div>
              </div>

              {{-- <div class="credits">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
              </div> --}}

            </div>
          </div>
        </div>

      </section>
      <style>
        .custom-height {
            height: 85vh; /* Default for larger screens */
            display: flex; /* Enable Flexbox */
            align-items: center; /* Center items horizontally */
            justify-content: center;
        }

        /* For small mobile devices (portrait) */
        @media (max-width: 576px) {
            .custom-height {
                height: 85vh; /* Adjust height for smaller screens */
                padding-top: 20px; /* Optional padding adjustment */
            }
        }

        /* For tablets and small laptops */
        @media (max-width: 768px) {
            .custom-height {
                height: 85vh; /* Slightly adjust height for medium screens */
            }
        }

        /* For large desktops */
        @media (min-width: 1200px) {
            .custom-height {
                height: 95vh; /* Adjust height for larger screens */
            }
        }
        </style>


    </style>
    </div>
  </main><!-- End #main -->

</html>
