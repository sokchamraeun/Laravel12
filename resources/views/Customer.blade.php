@extends('components.master')
@section('contents')
                      <div class="col-md-12 grid-margin">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            @if(Session::has('success'))
                                <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center" role="alert">
                                    <strong>{{ Session::get('success') }}</strong>

                                    <button type="button"
                                            class="btn-close ms-auto"
                                            data-bs-dismiss="alert"
                                            aria-label="Close">
                                            <i class="bi bi-x-lg flex justify-content-end"></i>
                                    </button>
                                </div>
                            @endif
                          <h2 class="  mb-0">Customer</h2>
                          <a class="btn btn-primary d-flex justify-content-center align-items-center" href="/customer/create"><small class="bg-blue-500 rounded align-items-center">New Customer</small></a>
                        </div>
                        <div class="table-responsive">
                          <table class="table table-striped table-hover">
                            <thead>
                              <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Phone</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                                @foreach($customers as $customer)
                                    <tr>
                                        <td>{{ $customer->id }}</td>
                                        <td>{{ $customer->name }}</td>
                                        <td>{{ $customer->email }}</td>
                                        <td>{{ $customer->password }}</td>
                                        <td>{{ $customer->phone }}</td>
                                        <td>
                                        <a href="/customer/edit/{{ $customer->id }}" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="/customer/delete/{{ $customer->id }}" class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                          </table>
                          <div class="mt-3 bg-gray-200 rounded p-2">
                            {{ $customers->links() }}
                        </div>
                      </div>
                    </div>
                  </div>
@endsection
