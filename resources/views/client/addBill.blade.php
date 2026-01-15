<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Client - Bill Show</title>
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
            <li class="nav-item">
              <a href="customer" onclick="event.preventDefault(); window.location = this.href;">
                <i class="fas fa-user"></i>
                <p>Customer List</p>
                <span></span>
              </a>
            </li>

              <li class="nav-item active show">
                <a data-bs-toggle="collapse" href="bill" onclick="event.preventDefault(); window.location = this.href;">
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
          @if(session('error'))
          <script>
              document.addEventListener("DOMContentLoaded", function() {
                  Swal.fire({
                      icon: 'error',
                      title: 'Oops...',
                      text: "{{ session('error') }}",
                  });
              });
          </script>
      @endif

      {{-- @if(session('success'))
          <script>
              document.addEventListener("DOMContentLoaded", function() {
                  Swal.fire({
                      icon: 'success',
                      title: 'Success!',
                      text: "{{ session('success') }}",
                  });
              });
          </script>
      @endif --}}

        <div class="container">
            <div class="page-inner">
              <div class="page-header">
                <h3 class="fw-bold mb-3">Add Bill</h3>
                <ul class="breadcrumbs mb-3">
                  <li class="nav-home">
                    <a href="dashboard">
                      <i class="icon-home"></i>
                    </a>
                  </li>
                  <li class="separator">
                    <i class="icon-arrow-right"></i>
                  </li>
                  <li class="nav-item">
                    <a href="{{ asset('client/bill') }}" onclick="event.preventDefault(); window.location = this.href;">Bill List</a>
                  </li>
                  <li class="separator">
                    <i class="icon-arrow-right"></i>
                  </li>
                  <li class="nav-item">
                    <a href="#">Add Bill</a>
                  </li>
                </ul>
              </div>
              {{-- <body style="font-family: Arial, sans-serif; background-color: #f5f5f5; padding: 20px;">
                <div style="max-width: 600px; margin: auto; background-color: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
                    <h2 style="text-align: center;">Add Bill</h2>
                    <form id="bill-form" method="POST" action="{{ route('client.storeBill') }}">
                        @csrf
                        <div style="margin-bottom: 20px;">
                            <label for="customer_name">Customer Name</label>
                            <select id="customer_name" class="form-control" name="customer_name">
                                <option value="">Select Customer Name</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label for="item_name">Choose Item</label>
                            <select id="item_name" class="form-control" name="item_name" required onchange="updateItemCode()">
                                <option value="">Select Item</option>
                                @foreach($items as $item)
                                    <option value="{{ $item->id }}" data-item-code="{{ $item->item_code }}">{{ $item->item_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <input type="text" id="weight" placeholder="Weight" style="width: 30%; padding: 10px; margin-right: 5%; border: 1px solid #ccc; border-radius: 3px;">
                            <input type="text" id="labor_cost" placeholder="Labor cost" style="width: 30%; padding: 10px; margin-right: 5%; border: 1px solid #ccc; border-radius: 3px;" >
                            <input type="text" id="extra_cost" placeholder="Extra cost" style="width: 30%; padding: 10px; border: 1px solid #ccc; border-radius: 3px;">
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label for="date_picker">Choose Date</label>
                            <input type="date" id="date_picker" name="bill_date" class="form-control">
                        </div>

                        <div style="display: flex; align-items: center; margin-bottom: 20px;">
                            <input type="text" id="item_code" placeholder="Item code" style="width: 70%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-right: 5%;" readonly>
                            <button type="button" id="add-item-btn" style="width: 25%; background-color: #f0f0f0; border: none; padding: 10px; border-radius: 5px;">Add Item</button>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="background-color: #f0f0f0;">
                                        <th style="padding: 10px; border: 1px solid #ccc;">NO</th>
                                        <th style="padding: 10px; border: 1px solid #ccc;">Item</th>
                                        <th style="padding: 10px; border: 1px solid #ccc;">Weight</th>
                                        <th style="padding: 10px; border: 1px solid #ccc;">Labor Cost</th>
                                        <th style="padding: 10px; border: 1px solid #ccc;">Other Costs</th>
                                        <th style="padding: 10px; border: 1px solid #ccc;">Total</th>
                                        <th style="padding: 10px; border: 1px solid #ccc;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="item-list">
                                    <!-- Dynamic rows will be added here -->
                                </tbody>
                            </table>
                        </div>

                        <div style="margin-bottom: 20px;">
                            <p><strong>Total Labor Cost:</strong> ₹<span id="total-labor-cost">0</span></p>
                            <p><strong>Total Fine Cost:</strong> ₹<span id="total-fine-cost">0</span></p>
                        </div>

                        <button type="submit" style="width: 100%; background-color: #4CAF50; color: white; padding: 15px; border: none; border-radius: 5px;">Save</button>
                    </form>
                </div>

                <script>
                    // Function to update the item code when an item is selected
                    function updateItemCode() {
                        const itemNameSelect = document.getElementById('item_name');
                        const selectedItem = itemNameSelect.options[itemNameSelect.selectedIndex];
                        const itemCode = selectedItem.getAttribute('data-item-code');

                        // Update the item code input field with the selected item's code
                        document.getElementById('item_code').value = itemCode;
                    }

                    let itemCount = 0;
                    let totalLaborCost = 0;
                    let totalFineCost = 0;

                    document.getElementById('add-item-btn').addEventListener('click', function() {
                        const itemCode = document.getElementById('item_code').value;
                        const weight = parseFloat(document.getElementById('weight').value);
                        const laborCost = parseFloat(document.getElementById('labor_cost').value);
                        const extraCost = parseFloat(document.getElementById('extra_cost').value);

                        if (isNaN(weight) || isNaN(laborCost) || isNaN(extraCost)) {
                            alert('Please enter valid values');
                            return;
                        }

                        // Update the total costs
                        const total = laborCost + extraCost;
                        totalLaborCost += laborCost;
                        totalFineCost += extraCost;

                        document.getElementById('total-labor-cost').innerText = totalLaborCost;
                        document.getElementById('total-fine-cost').innerText = totalFineCost;

                        // Add the item to the table
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${++itemCount}</td>
                            <td>${itemCode}</td>
                            <td>${weight}</td>
                            <td>${laborCost}</td>
                            <td>${extraCost}</td>
                            <td>${total}</td>
                            <td><button type="button" class="remove-item-btn">Remove</button></td>
                        `;
                        document.getElementById('item-list').appendChild(row);

                        // Add remove functionality
                        row.querySelector('.remove-item-btn').addEventListener('click', function() {
                            totalLaborCost -= laborCost;
                            totalFineCost -= extraCost;
                            document.getElementById('total-labor-cost').innerText = totalLaborCost;
                            document.getElementById('total-fine-cost').innerText = totalFineCost;
                            row.remove();
                        });

                        // Clear the input fields after adding the item
                        document.getElementById('item_code').value = '';
                        document.getElementById('weight').value = '';
                        document.getElementById('labor_cost').value = '';
                        document.getElementById('extra_cost').value = '';
                    });
                </script>
            </body> --}}

{{--
            <body style="font-family: Arial, sans-serif; background-color: #f8f8f8; padding: 20px;">
                <div style="max-width: 500px; margin: auto; background-color: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <h2 style="text-align: center; font-weight: bold;">Add Bill</h2>
                    <form id="bill-form" method="POST" action="{{ route('client.storeBill') }}">
                        @csrf
                        <label style="font-weight: bold;">Customer Name</label>
                        <select id="customer_name" class="form-control" name="customer_name" style="margin-bottom: 15px; padding: 10px; border-radius: 5px;">
                            <option value="">Select Customer Name</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                            @endforeach
                        </select>

                        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <input type="text" id="weight" placeholder="Weight" style="width: 32%; padding: 10px; border-radius: 5px;">
                            <input type="text" id="labor_cost" placeholder="Labor cost" style="width: 32%; padding: 10px; border-radius: 5px;">
                            <input type="text" id="item_extra_cost" placeholder="Extra cost" style="width: 32%; padding: 10px; border-radius: 5px;">
                        </div>

                        <label style="font-weight: bold;">Choose Date</label>
                        <input type="date" id="date_picker" name="bill_date" class="form-control"
                            style="margin-bottom: 15px; padding: 10px; border-radius: 5px;">

                        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <input type="text" id="item_code" name="item_code" placeholder="Item code"
                                style="flex: 3; padding: 10px; border-radius: 5px;">

                            <button type="button" id="add-item-btn"
                                style="flex: 1; background-color: #ffc107; padding: 10px; border-radius: 5px; font-weight: bold;">Add</button>
                        </div>

                        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                            <thead>
                                <tr style="background-color: #f0f0f0;">
                                    <th>No</th>
                                    <th>Item</th>
                                    <th>W</th>
                                    <th>LC</th>
                                    <th>OC</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="item-list"></tbody>
                        </table>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <p><strong>Labor Cost:</strong> ₹<span id="total-labor-cost">0</span></p>
                            <p><strong>Fine Cost:</strong> ₹<span id="total-fine-cost">0</span></p>
                        </div>

                        <button type="submit" style="width: 100%; background-color: #4CAF50; color: white; padding: 15px; border-radius: 5px; font-weight: bold;">Save</button>
                    </form>
                </div>

                <script>
                    let itemCount = 0;
                    let totalLaborCost = 0;
                    let totalFineCost = 0;
                    let itemList = JSON.parse(localStorage.getItem('billItems')) || [];

                    function renderItemList() {
                        const tbody = document.getElementById('item-list');
                        tbody.innerHTML = '';
                        itemCount = 0;
                        totalLaborCost = 0;
                        totalFineCost = 0;

                        itemList.forEach((item, index) => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${++itemCount}</td>
                                <td>${item.item_code}</td>
                                <td>${item.weight}</td>
                                <td>${item.labor_cost}</td>
                                <td>${item.item_extra_cost}</td>
                                <td>${item.total_cost}</td>
                                <td><button type="button" class="remove-item-btn" data-index="${index}" style="background: red; color: white; padding: 5px; border-radius: 5px;">×</button></td>
                            `;
                            tbody.appendChild(row);
                            totalLaborCost += item.labor_cost;
                            totalFineCost += item.item_extra_cost;
                        });

                        document.getElementById('total-labor-cost').innerText = totalLaborCost;
                        document.getElementById('total-fine-cost').innerText = totalFineCost;
                    }

                    document.getElementById('add-item-btn').addEventListener('click', function () {
                        const itemCode = document.getElementById('item_code').value;
                        const weight = parseFloat(document.getElementById('weight').value);
                        const laborCost = parseFloat(document.getElementById('labor_cost').value);
                        const extraCost = parseFloat(document.getElementById('item_extra_cost').value);

                        if (!itemCode || isNaN(weight) || isNaN(laborCost) || isNaN(extraCost)) {
                            alert('Please enter valid values');
                            return;
                        }

                        const totalCost = laborCost + extraCost;
                        itemList.push({ item_code: itemCode, weight, labor_cost: laborCost, item_extra_cost: extraCost, total_cost: totalCost });
                        localStorage.setItem('billItems', JSON.stringify(itemList));

                        renderItemList();
                    });

                    document.getElementById('item-list').addEventListener('click', function (event) {
                        if (event.target.classList.contains('remove-item-btn')) {
                            const index = event.target.getAttribute('data-index');
                            itemList.splice(index, 1);
                            localStorage.setItem('billItems', JSON.stringify(itemList));
                            renderItemList();
                        }
                    });

                    document.getElementById('bill-form').addEventListener('submit', function (event) {
                        if (itemList.length === 0) {
                            alert('Please add at least one item before saving.');
                            event.preventDefault();
                            return;
                        }

                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'items';
                        hiddenInput.value = JSON.stringify(itemList); // Store items as JSON string
                        this.appendChild(hiddenInput);

                        localStorage.removeItem('billItems');
                    });

                    document.addEventListener('DOMContentLoaded', renderItemList);
                </script>
            </body> --}}


            <body style="font-family: Arial, sans-serif; background-color: #f8f8f8; padding: 20px;">
                <div style="max-width: 500px; margin: auto; background-color: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                    <h2 style="text-align: center; font-weight: bold;">Add Bill</h2>
                    <form id="bill-form" method="POST" action="{{ route('client.storeBill') }}">
                        @csrf
                        <label style="font-weight: bold;">Customer Name</label>
                        <select id="customer_name" class="form-control" name="customer_name" style="margin-bottom: 15px; padding: 10px; border-radius: 5px;">
                            <option value="">Select Customer Name</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->customer_name }}</option>
                            @endforeach
                        </select>

                        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                            <input type="text" id="weight" placeholder="Weight" style="width: 32%; padding: 10px; border-radius: 5px;">
                            <input type="text" id="labor_cost" placeholder="Labor cost" style="width: 32%; padding: 10px; border-radius: 5px;">
                            <input type="text" id="item_extra_cost" placeholder="Extra cost" style="width: 32%; padding: 10px; border-radius: 5px;">
                        </div>

                        <label style="font-weight: bold;">Choose Date</label>
                        <input type="date" id="date_picker" name="bill_date" class="form-control" style="margin-bottom: 15px; padding: 10px; border-radius: 5px;">

                        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                            {{-- <input type="text" id="item_code" name="item_code" placeholder="Item code" style="flex: 3; padding: 10px; border-radius: 5px;"> --}}
                            <input type="text" id="item_code" name="item_code" placeholder="Item code" style="flex: 3; padding: 10px; border-radius: 5px;">
<input type="hidden" id="item_name" name="item_name" placeholder="Item name" style="flex: 3; padding: 10px; border-radius: 5px;">

                            <button type="button" id="add-item-btn" style="flex: 1; background-color: #ffc107; padding: 10px; border-radius: 5px; font-weight: bold;">Add</button>
                        </div>

                        <table style="width: 100%; border-collapse: collapse; margin-bottom: 15px;">
                            <thead>
                                <tr style="background-color: #f0f0f0;">
                                    <th>No</th>
                                    <th>Item</th>
                                    <th>W</th>
                                    <th>LC</th>
                                    <th>OC</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="item-list"></tbody>
                        </table>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                            <p><strong>Labor Cost:</strong> ₹<span id="total-labor-cost">0</span></p>
                            <p><strong>Fine Cost:</strong> ₹<span id="total-fine-cost">0</span></p>
                        </div>

                        <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                        <input type="hidden" name="items" id="items-input">

                        <button type="submit" style="width: 100%; background-color: #4CAF50; color: white; padding: 15px; border-radius: 5px; font-weight: bold;">Save</button>
                    </form>
                </div>

                <script>
                 let itemCount = 0;
let totalLaborCost = 0;
let totalFineCost = 0;
let itemList = JSON.parse(localStorage.getItem('billItems')) || [];

function renderItemList() {
    const tbody = document.getElementById('item-list');
    tbody.innerHTML = '';
    itemCount = 0;
    totalLaborCost = 0;
    totalFineCost = 0;

    itemList.forEach((item, index) => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${++itemCount}</td>
            <td>${item.item_code}</td>
            <td>${item.weight}</td>
            <td>${item.labor_cost}</td>
            <td>${item.item_extra_cost}</td>
            <td>${parseFloat(item.item_fine).toFixed(3)}</td>
            <td><button type="button" class="remove-item-btn" data-index="${index}" style="background: red; color: white; border-radius: 5px;">×</button></td>
        `;
        tbody.appendChild(row);
        totalLaborCost += item.item_extra_cost;
        totalFineCost += parseFloat(item.item_fine.toFixed(3));
    });

    document.getElementById('total-labor-cost').innerText = totalLaborCost.toFixed(3);
    document.getElementById('total-fine-cost').innerText = totalFineCost.toFixed(3);
}

document.getElementById('add-item-btn').addEventListener('click', function () {
    const customerName = document.getElementById('customer_name').value.trim();
    const itemCode = document.getElementById('item_code').value.trim();
    const weight = parseFloat(document.getElementById('weight').value) || 0;
    const laborCost = parseFloat(document.getElementById('labor_cost').value) || 0;
    const extraCost = parseFloat(document.getElementById('item_extra_cost').value) || 0;

    if (!customerName) {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Please select a customer name.' });
        return;
    }

    if (!itemCode) {
        Swal.fire({ icon: 'error', title: 'Error', text: 'Please enter a valid item code.' });
        return;
    }

    const itemFine = weight * laborCost / 100;

    itemList.push({
        item_code: itemCode,
        weight,
        labor_cost: laborCost,
        item_extra_cost: extraCost,
        item_fine: itemFine
    });

    localStorage.setItem('billItems', JSON.stringify(itemList));
    renderItemList();

    document.getElementById('item_code').value = '';
    document.getElementById('weight').value = '';
    document.getElementById('labor_cost').value = '';
    document.getElementById('item_extra_cost').value = '';
});

document.getElementById('item-list').addEventListener('click', function (event) {
    if (event.target.classList.contains('remove-item-btn')) {
        const index = event.target.getAttribute('data-index');
        itemList.splice(index, 1);
        localStorage.setItem('billItems', JSON.stringify(itemList));
        renderItemList();
    }
});

document.getElementById('bill-form').addEventListener('submit', function (event) {
    if (itemList.length === 0) {
        alert('Please add at least one item before saving.');
        event.preventDefault();
        return;
    }

    const itemsInput = document.getElementById('items-input');
    itemsInput.value = JSON.stringify(itemList);

    localStorage.removeItem('billItems');
});

document.addEventListener('DOMContentLoaded', renderItemList);


                </script>
            </body>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

        function updateItemCode() {
    const selectedItem = document.getElementById('item_name').selectedOptions[0];

    const itemCode = selectedItem.getAttribute('data-item-code');

    document.getElementById('item_code').value = itemCode;
}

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
              paging: true,
              searching: true,
              ordering: true,
              responsive: true
            });
          });
        </script>
  </body>
</html>


