@extends('layout')

@section('container')

@section('page_title','Feedback List')

@section('feedback_list','active')

@section('feedback','show')

<h3 class="fw-bold mb-3">Feedback List</h3>

<div class="container">

    <div class="page-inner">

      <div class="page-header">

        <h3 class="fw-bold mb-3">Feedback List</h3>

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

            <a href="#">Feedback</a>

          </li>

          <li class="separator">

            <i class="icon-arrow-right"></i>

          </li>

          <li class="nav-item">

            <a href="#">Feedback List</a>

          </li>

        </ul>

      </div>

      <div class="row">

        <div class="col-md-12">

          <div class="card">

            <div class="card-header">

              <h4 class="card-title">Feedback List</h4>

            </div>

            <div class="card-body">

              <div class="table-responsive">

                <table id="FeedbackTable" class="display table table-striped table-hover">

                  <thead>

                    <tr>

                        <th>Id</th>

                      <th>client Name</th>

                      <th>feedback</th>

                      <th>Date</th>



                    </tr>

                  </thead>

                  @foreach($getfeedback as $client)

                  <tr>

                  <td> {{$client->id}}</td>

                  <td> {{$client->name}}</td>
                  {{-- <td> {{$client->client_id}}</td> --}}

                  <td> {{$client->feedback}}</td>
                  <td> {{$client->created_at}}</td>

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

