@extends('admin.admin')

@section('content')

<div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Update Category </h3>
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
                    {{-- <div class="alert theme-accent" role="alert"> {{  }} </div> --}}

                  <form action="{{ route('admin.category.update') }}" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                      
                      <input type="hidden" class="form-control" name="cat_id" value="{{$category->id}}">


                      <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" value="{{$category->name}}">
                      </div>
                                            
                      <div class="mb-3">
                        <label for="name" class="form-label">Status</label>
                        <select class="form-select" id="select-default" name="status">
                          <option >--Select Status--</option>
                          <option {{ $category->status == 1 ?'selected':'' }} value="1">Active</option>
                          <option {{ $category->status == 0 ?'selected':'' }} value="0">Disable</option>
                        </select>
                      </div>
                                            
                      <div class="mb-3">
                        <label for="name" class="form-label">Photo</label>
                        <input type="file" class="form-control" name="photo" >
                      </div>

                      <div class="mb-3">
                        <label for="name" class="form-label">Description</label>
                        <textarea class="form-control"name="description">{{ $category->description }}</textarea>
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

    