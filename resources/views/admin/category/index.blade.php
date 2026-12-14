@extends('admin.admin')

@section('content')

<div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Bordered Table</h3>
                    <a href="{{ route('admin.category.create')}}" class="btn btn-info btn-sm">Create</a>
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
                          <th scope="col">Status</th>
                          <th scope="col">Photo</th>
                          <th scope="col">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ($categories as $key => $category)
                          <tr class="align-middle">
                            <td>{{$key+1}}</td>
                            <td>
                              {{$category->name}} <br>
                               <small>{{$category->slug}}</small> 
                            </td>
                            <td>
                              @if ($category->status == 1)
                              <span class="badge bg-info">active</span>
                              @else
                              <span class="badge bg-danger">disable</span>
                              @endif
                            </td>
                            <td>
                              <img src="{{ asset('storage/'.$category->photo)}}" alt="" srcset="" width="100">
                              
                            </td>
                            <td>
                              <a href="{{ route('admin.category.edit',$category->slug) }}" class="btn btn-sm bg-info"> <i class="bi bi-pencil"></i> </a>
                              <a href="{{ route('admin.category.delete',$category->slug) }}" class="btn btn-sm bg-danger"> <i class="bi bi-trash"></i> </a>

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

    