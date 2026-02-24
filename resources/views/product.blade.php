@extends('components.master')
@section('contents')
                      <div class="col-md-12 grid-margin">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            @if (Session::has('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> {{ Session::get('success') }}
                                <i class="bi bi-x-lg float-end" data-bs-dismiss="alert" aria-label="Close"></i>

                                </div>

                            @endif
                          <h2 class="mb-0">Product</h2>
                          <a class="btn btn-primary  " href="/product/create"><small class="bg-blue-500 rounded align-items-center">New Create Product</small></a>
                        </div>
                        <div class="table-responsive">
                          <table class="table table-striped table-hover">
                            <thead>
                              <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Details</th>
                                <th>images</th>
                                <th>Price</th>
                                <th>QTY</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                                @foreach($Products as $Product)
                                    <tr>
                                        <td>{{ $Product->id }}</td>
                                        <td>{{ $Product->name }}</td>
                                        <td>{{ $Product->details }}</td>
                                        <td>{{ $Product->image }}</td>
                                        <td>${{ $Product->price }}</td>
                                        <td>{{ $Product->quantity }}</td>
                                        <td>
                                        <a href="/product/edit/{{ $Product->id }}" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="/product/delete/{{ $Product->id }}" class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                          </table>

                          <div class="mt-3">
                            {{ $Products->links() }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
@endsection
