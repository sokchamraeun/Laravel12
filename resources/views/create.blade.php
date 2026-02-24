@extends('components.master')
@section('contents')
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="  mb-0">Product</h2>
                        <button class="btn btn-primary" onclick="window.location.href='/product'">Back to Product List</button>
                    </div>

                    <p class="card-description"> Create Product </p>

                    <form class="forms-sample " id="formCreateProduct" method="POST" enctype="multipart/form-data">
                      <div class="form-group">
                        <label for="exampleInputName1 @readonly(true)">ID</label>
                        <input type="text" class="form-control" id="exampleInputName1" placeholder="ID" readonly>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail3">Name</label>
                        <input type="email" class="form-control" id="exampleInputEmail3" placeholder="Name" name="name"  >
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword4">Details</label>
                        <input type="text" class="form-control" id="exampleInputPassword4" id="details" placeholder="Details Product " name="details">
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label>File upload</label>
                        <input type="file" name="image" class=" form-control flex justify-content-center align-items-center py-1 " id="image">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputCity1">Price</label>
                        <input type="text" class="form-control" id="exampleInputCity1" id="price" placeholder="Price" name="price">
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputCity1">Quantity</label>
                        <input type="text" class="form-control" id="exampleInputCity1" id="quantity" placeholder="Quantity" name="quantity">
                        <p></p>
                      </div>
                      <button type="button" class="btn btn-success mr-2" onclick="StoreProduct('#formCreateProduct')">Save</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
@endsection
@section('scripts')
    <script>
        // alert('Hello, this is the create product page!');
        const StoreProduct = (form) => {
            let payloads = new FormData($(form)[0]);
            $.ajax({
                url: "{{ route('product.store') }}",
                type: 'POST',
                data: payloads,
                datetype: 'json',
                processData: false,
                contentType: false,
                success: function(response) {
                    if(response.success == 200) {
                        //form reset
                        $(form).trigger('reset');
                        //remove error message
                        $("input").removeClass("is-invalid").siblings("p").removeClass("text-danger").text("");

                        //redirect to product list
                        window.location.href = "{{ route('product.list') }}";

                    }else {
                        let errors = response.errors;

                        if(errors.name != null) {
                            $("input[name='name']").addClass("is-invalid").siblings("p").addClass("text-danger").text(errors.name[0]);
                        }else{
                            $("input[name='name']").removeClass("is-invalid").siblings("p").removeClass("text-danger").text("");
                        }
                        if(errors.details != null) {
                            $("input[name='details']").addClass("is-invalid").siblings("p").addClass("text-danger").text(errors.details[0]);
                        }else{
                            $("input[name='details']").removeClass("is-invalid").siblings("p").removeClass("text-danger").text("");
                        }
                        if(errors.price != null) {
                            $("input[name='price']").addClass("is-invalid").siblings("p").addClass("text-danger").text(errors.price[0]);
                        }else{
                            $("input[name='price']").removeClass("is-invalid").siblings("p").removeClass("text-danger").text("");
                        }
                        if(errors.quantity != null) {
                            $("input[name='quantity']").addClass("is-invalid").siblings("p").addClass("text-danger").text(errors.quantity[0]);
                        }else{
                            $("input[name='quantity']").removeClass("is-invalid").siblings("p").removeClass("text-danger").text("");
                        }
                    }
                }
            });

        }


    </script>

@endsection
