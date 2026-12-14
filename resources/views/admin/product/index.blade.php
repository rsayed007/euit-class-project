@extends('admin.admin')

@section('content')

<div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Product Table</h3>
                    <a href="{{ route('admin.product.create')}}" class="btn btn-info btn-sm">Create</a>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-success">
                            {{ session('error') }}
                        </div>
                    @endif


                    <table class="table table-bordered" role="table">
                      <thead>
                        <tr>
                          <th style="width: 10px" scope="col">#</th>
                          <th scope="col">Name</th>
                          <th scope="col">Price</th>
                          <th scope="col">SKU</th>
                          <th scope="col">Stock</th>
                          <th scope="col">Status</th>
                          <th scope="col">Photo</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($products as $key => $product)
                          <tr class="align-middle">
                            <td>{{$key+1}}</td>
                            <td>
                              {{$product->name}} <br>
                               <small>{{$product->slug}}</small> <br>
                               <small>{{$product->category->name}}</small> 
                            </td>
                            <td>
                              price: {{$product->price}} <br>
                              sale: <small>{{$product->sale_price}}</small> 
                            </td>
                            <td>
                              {{$product->sku}}
                            </td>
                            <td>
                              {{$product->stock_qut}}
                            </td>

                            <td>
                              @if ($product->status == 1)
                              <span class="badge bg-info">active</span>
                              @else
                              <span class="badge bg-danger">disable</span>
                              @endif
                            </td>
                            <td>
                              <img src="{{ asset('storage/'.$product->thumbnail)}}" alt="" srcset="" width="100">
                            </td>
                            <td>
                              <a href="{{ route('admin.product.edit',$product->id) }}" class="btn btn-sm bg-info"> <i class="bi bi-pencil"></i> </a>
                              <a href="{{ route('admin.product.delete',$product->id) }}" class="btn btn-sm bg-danger"> <i class="bi bi-trash"></i> </a>

                            </td>
                          </tr>
                        @endforeach
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer clearfix">
                    <ul class="pagination pagination-sm m-0 float-end">
                      <li class="page-item">
                        <a class="page-link" href="#">«</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="#">1</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="#">2</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="#">3</a>
                      </li>
                      <li class="page-item">
                        <a class="page-link" href="#">»</a>
                      </li>
                    </ul>
                  </div>
                </div>
                <!-- /.card -->
              </div>
            </div>
            <!--end::Row-->
          </div>
@endsection

    