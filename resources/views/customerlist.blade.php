@extends('layout')
@section('container')
@section('page_title','Customers List')
@section('customer_list','active')
@section('customer','show')


<h4 style="margin-top:20px "  class="card-title">Customers List</h4>
<div class="container">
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
          <li class="nav-item">
            <a href="#">Customer</a>
          </li>
          <li class="separator">
            <i class="icon-arrow-right"></i>
          </li>
          <li class="nav-item">
            <a href="#">Customers List</a>
          </li>
        </ul>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">Customers List</h4>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="customerTable" class="display table table-striped table-hover">
                  <thead>
                    <tr>
                        <th>Id</th>
                        <th>Client</th>
                      <th>Customer Name</th>
                      <th>Customer Number</th>
                      <th>Remain Labor Cost</th>
                      <th>Remain Fine Cost</th>
                      <th>Total Bill</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  @foreach($customers as $client)
                  <tr>
                      <th scope="row">{{ $client->id }}</th>
                      <td>{{ $client->user->name ?? '' }}</td>
                      <td>{{ $client->customer_name }}</td>
                      <td>{{ $client->customer_number }}</td>
                      <td>{{ $client->remain_labor_cost }}</td>
                      <td>{{ $client->remain_fine_cost }}</td>
                      <td>{{ $client->total_bill }}</td>
                      <td>
                        @if($client->total_bill > 0)
                          <a href="{{ route('customer.bills', $client->id) }}" class="btn btn-primary btn-sm">View Bills</a>
                        @endif
                    </td>
                  </tr>
                  @endforeach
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
@endsection
