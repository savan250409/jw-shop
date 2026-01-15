@extends('layout')
@section('container')
@section('page_title','User List')
@section('user_list','active')
@section('user','show')
<h3 class="fw-bold mb-3">Client</h3>

<div class="container">
    <div class="page-inner">
      <div class="page-header">
        <h3 class="fw-bold mb-3">Client</h3>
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
            <a href="#">Client</a>
          </li>
          <li class="separator">
            <i class="icon-arrow-right"></i>
          </li>
          <li class="nav-item">
            <a href="#">Client</a>
          </li>
        </ul>
      </div>@if(session('success'))
      <div class="alert alert-success">
          {{ session('success') }}
      </div>
      @endif
      @if($errors->any())
      <div class="alert alert-danger">
          <ul>
              @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
      @endif

      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h4 class="card-title">Client</h4>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="userTable" class="display table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone No.</th>
                            <th> Login Limit</th>
                            {{-- <th> Login Limit</th> --}}
                            <th>Action</th>
                        </tr>
                    </thead>
                    @foreach($user as $client)
                    <tr>
                        <th scope="row">{{ $client->id }}</th>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->number }}</td>
                        <td>{{ $client->set_limit }}</td>
                        {{-- <td>{{ $client->verified }}</td> --}}
                        <td>
                            <a href="{{ route('user.view', $client->id) }}" class="btn btn-primary btn-sm">View Customer</a>
                            <button class="btn btn-warning btn-sm" onclick="openUpdateModal({{ $client }})">Update</button>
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
