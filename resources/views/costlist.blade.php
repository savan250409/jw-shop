@extends('layout')
@section('container')
@section('page_title','Cost List')
@section('cost_list','active')
@section('cost','show')
<h4 style="margin-top: 20px;" class="card-title">Cost List</h4>

<div class="container">
    <div class="page-inner">
      <div class="page-header">
        <h3 class="fw-bold mb-3">Cost List</h3>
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
            <a href="#">Cost</a>
          </li>
          <li class="separator">
            <i class="icon-arrow-right"></i>
          </li>
          <li class="nav-item">
            <a href="#">Cost List</a>
          </li>
        </ul>
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">Cost List</h4>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="costTable" class="display table table-striped table-hover">
                  <thead>
                    <tr>
                        <th>Id</th>
                      <th>Customer Name</th>
                      <th>Receive Labor Cost</th>
                      <th>Receive Fine Cost</th>


                    </tr>
                  </thead>
                  @if(empty($cost))
                  <p>No costs found for this customer.</p>
              @endif

              @foreach ($cost as $cost)
        <tr>
            <td>{{ $cost->id }}</td>
            <td>{{ $cost->customer->customer_name }}</td>
            <td>{{ str_replace(['[', ']', '"'], '',$cost->receive_labor_cost )}}</td>
            <td>{{ str_replace(['[', ']', '"'], '',$cost->receive_fine_cost) }}</td>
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
