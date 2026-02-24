@extends('components.master')
@section('contents')
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="  mb-0">New Customer </h2>
                        <button class="btn btn-primary" onclick="window.location.href='/customer'">Back</button>
                    </div>

                    <p class="card-description"> Create Customer </p>

                    <form class="forms-sample " id="formCreateCustomer" method="POST" enctype="multipart/form-data">
                      <div class="form-group">
                        <label for="exampleInputName1 @readonly(true)">ID</label>
                        <input type="text" class="form-control" id="exampleInputName1" placeholder="ID" readonly>
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail3">Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Name" name="name"  >
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword4">email</label>
                        <input type="email" class="form-control" id="email" placeholder="email@gmail.com" name="email">
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputCity1">password</label>
                        <input type="password"  class="form-control" id="password" placeholder="Password" name="password">
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputCity1">phone</label>
                        <input type="text" class="form-control" id="phone" placeholder="Phone Number" name="phone">
                        <p></p>
                      </div>
                      <button type="button" class="btn btn-success mr-2" onclick="StoreCustomer('#formCreateCustomer')">Save</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
@endsection
@section('customer')
        <script>
            const StoreCustomer = (form) => {
                let payloads = new FormData($(form)[0]);
                    $.ajax({


                        url: "{{ route('customer.store') }}",
                        type: 'POST',
                        data: payloads,
                        datetype: 'json',
                        processData: false,
                        contentType: false,
                        success: function(response) {
                                if(response.success == 200) {
                                    window.location.href = '/customer';
                                } else {
                                    let errors = response.errors;

                                    if(errors.name != null) {
                                        $("#name").addClass("is-invalid").siblings("p").addClass("text-danger").text(errors.name);
                                    }else {
                                        $("#name").removeClass("is-invalid").siblings("p").removeClass("text-danger").text("");
                                    }

                            // Handle email errors with duplicate checking
                            if(errors.email) {
                                let errorMessage = Array.isArray(errors.email) ? errors.email[0] : errors.email;

                                // Check if it's a duplicate email error
                                if(errorMessage.includes("already been taken") ||
                                errorMessage.includes("duplicate") ||
                                errorMessage.includes("unique")) {
                                    $("#email").addClass("is-invalid")
                                        .siblings("p")
                                        .addClass("text-danger")
                                        .text("This email is already registered. Please use a different email.");
                                } else {
                                    $("#email").addClass("is-invalid")
                                        .siblings("p")
                                        .addClass("text-danger")
                                        .text(errorMessage);
                                }
                            } else {
                                $("#email").removeClass("is-invalid")
                                    .siblings("p")
                                    .removeClass("text-danger")
                                    .text("");
                            }

                                    if(errors.password != null) {
                                        $("#password").addClass("is-invalid").siblings("p").addClass("text-danger").text(errors.password);
                                    }else {
                                        $("#password").removeClass("is-invalid").siblings("p").removeClass("text-danger").text("");
                                    }

                                // if(errors.password) {
                                //     // errors.password could be an array of error messages
                                //     let passwordError = Array.isArray(errors.password) ?
                                //         errors.password[0] : errors.password;

                                //     $("#password").addClass("is-invalid")
                                //         .siblings("p")
                                //         .addClass("text-danger")
                                //         .text(passwordError);
                                // } else {
                                //     $("#password").removeClass("is-invalid")
                                //         .siblings("p")
                                //         .removeClass("text-danger")
                                //         .text("");
                                // }




                                    if(errors.phone != null) {
                                        $("#phone").addClass("is-invalid").siblings("p").addClass("text-danger").text(errors.phone);
                                    }else {
                                        $("#phone").removeClass("is-invalid").siblings("p").removeClass("text-danger").text("");
                                    }

                                }

                        },


                    });
            }
        </script>

@endsection
