@extends('layout')
@section('container')
@section('page_title','Bill List')
@section('bill_list','active')
@section('bill','show')
<h3 class="fw-bold mb-3">Bills List</h3>
<div class="container">
    <div class="page-inner">
      <div class="page-header">
        <h3 class="fw-bold mb-3">Bills List</h3>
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
            <a href="#">Bill</a>
          </li>
          <li class="separator">
            <i class="icon-arrow-right"></i>
          </li>
          <li class="nav-item">
            <a href="#">Bills List</a>
          </li>
        </ul>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">Bills List</h4>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="billTable" class="display table table-striped table-hover">
                  <thead>
                    <tr>
                        <th>Id</th>
                      <th>Customer Name</th>
                      <th>Bill Date</th>
                      <th>Invoice No</th>
                      <th>Total Labor Cost</th>
                      <th>Total Fine Cost</th>
                      <th>Weight</th>
                      <th>Item Code</th>
                      <th>Labor Cost</th>
                      <th>Item Extra Cost</th>
                      <th>Remain Labor Cost</th>
                      <th>Remain Fine Cost</th>
                    </tr>
                  </thead>
                  @foreach($bill as $client)
                  <tr>
                      <th scope="row">{{ $client->id }}</th>
                      <td>{{ $client->customer_name }}</td>
                      <td>{{ $client->bill_date }}</td>
                      <td>{{str_replace(['[', ']', '"'], '', $client->invoice_no )}}</td>
                      <td>{{str_replace(['[', ']', '"'], '', $client->total_labor_cost) }}</td>
                      <td>{{str_replace(['[', ']', '"'], '', $client->total_fine_cost) }}</td>
                      <td>{{ str_replace(['[', ']', '"'], '', $client->weight) }}</td>
                      <td>{{ str_replace(['[', ']', '"'], '',$client->item_code )}}</td>
                      <td>{{str_replace(['[', ']', '"'], '', $client->labor_cost )}}</td>
                      <td>{{ str_replace(['[', ']', '"'], '',$client->item_extra_cost) }}</td>
                      <td>{{ str_replace(['[', ']', '"'], '',$client->remain_labor_cost) }}</td>
                      <td>{{ str_replace(['[', ']', '"'], '',$client->remain_fine_cost )}}</td>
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

<!-- Custom template | don't include it in your project! -->

<!-- End Custom template -->
</div>
@endsection
