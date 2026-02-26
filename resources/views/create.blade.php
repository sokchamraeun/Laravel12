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

                    <form class="forms-sample">
                      <div class="form-group">
                        <label for="exampleInputName1 @readonly(true)">ID</label>
                        <input type="text" class="form-control" id="exampleInputName1" placeholder="ID" readonly>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail3">Name</label>
                        <input type="email" class="form-control" id="exampleInputEmail3" placeholder="Name" name="name">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword4">Details</label>
                        <input type="password" class="form-control" id="exampleInputPassword4" placeholder="Details Product " name="details">
                      </div>
                      <div class="form-group">
                        <label>File upload</label>
                        <input type="file" name="img[]" class="file-upload-default">
                        <div class="input-group col-xs-12">
                          <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image" name="img">
                          <span class="input-group-append">
                            <button class="file-upload-browse btn btn-info" type="button">Upload</button>
                          </span>
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputCity1">Price</label>
                        <input type="text" class="form-control" id="exampleInputCity1" placeholder="Price" name="price">
                      </div>
                      <div class="form-group">
                        <label for="exampleInputCity1">Quantity</label>
                        <input type="text" class="form-control" id="exampleInputCity1" placeholder="Quantity" name="quantity">
                      </div>
                      <button type="submit" class="btn btn-success mr-2">Save</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
@endsection
