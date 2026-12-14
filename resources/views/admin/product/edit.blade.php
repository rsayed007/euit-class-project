@extends('admin.admin')

@section('content')

<div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Update product </h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                  <form action="{{ route('admin.product.update') }}" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                      
                      <input type="hidden" class="form-control" name="product_id" aria-describedby="emailHelp" value="{{$product->id}}">

                      <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="name" aria-describedby="emailHelp" value="{{$product->name}}">
                      </div>
                      <div class="mb-3">
                        <label for="name" class="form-label">Product Category</label>
                        <select class="form-select" id="select-default" name="category_id">
                          <option value="">--Select Category--</option>
                          @foreach ($categories as $category)
                          <option {{$product->category_id == $category->id ? 'selected':''}} value="{{ $category->id}}">{{ $category->name}}</option>
                          @endforeach
                        </select>                      
                      </div>                      
                      <div class="mb-3">
                        <label for="name" class="form-label">SKU</label>
                        <input type="text" class="form-control" name="sku" value="{{$product->sku}}" aria-describedby="emailHelp">
                      </div>                      
                      <div class="mb-3">
                        <label for="name" class="form-label">Product Price</label>
                        <input type="text" class="form-control" name="price" value="{{$product->price}}" aria-describedby="emailHelp">
                      </div>                      
                      <div class="mb-3">
                        <label for="name" class="form-label">Sale Price</label>
                        <input type="text" class="form-control" name="sale_price" value="{{$product->sale_price}}" aria-describedby="emailHelp">
                      </div>
                      <div class="mb-3">
                        <label for="name" class="form-label">Stock QUT</label>
                        <input type="text" class="form-control" name="stock_qut" value="{{$product->stock_qut}}" aria-describedby="emailHelp">
                      </div>         

                      <div class="mb-3">
                        <label for="name" class="form-label">Status</label>
                        <select class="form-select" id="select-default" name="status">
                          <option value="">--Select Status--</option>
                          <option {{ $product->status ==1 ? 'selected':'' }} value="1">Active</option>
                          <option {{ $product->status ==0 ? 'selected':'' }} value="0">Disable</option>
                        </select>
                      </div>
                                            
                      <div class="mb-3">
                        <label for="name" class="form-label">Thumbnail</label>
                        <input type="file" class="form-control" name="thumbnail" aria-describedby="emailHelp">
                      </div>

                      <div class="mb-3">
                        <label for="name" class="form-label">Description</label>
                        <textarea class="form-control"name="description">{{$product->description}}</textarea>
                        {{-- <input type="text" class="form-control" name="description" aria-describedby="emailHelp"> --}}
                      </div>

                    </div>
                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                  </form>
                  </div>
       

                </div>
                <!-- /.card -->
              </div>
            </div>
            <!--end::Row-->
          </div>
@endsection

    