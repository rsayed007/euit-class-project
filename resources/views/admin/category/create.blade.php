@extends('admin.admin')

@section('content')

<div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Create Category </h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                  <form action="{{ route('admin.category.store') }}" method="post" enctype="multipart/form-data">
                    <div class="card-body">
                      
                      <div class="mb-3">
                        <label for="name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" name="name" aria-describedby="emailHelp">
                      </div>
                                            
                      <div class="mb-3">
                        <label for="name" class="form-label">Status</label>
                        <select class="form-select" id="select-default" name="status">
                          <option selected="">--Select Status--</option>
                          <option value="1">Active</option>
                          <option value="0">Disable</option>
                        </select>
                      </div>
                                            
                      <div class="mb-3">
                        <label for="name" class="form-label">Photo</label>
                        <input type="file" class="form-control" name="photo" aria-describedby="emailHelp">
                      </div>

                      <div class="mb-3">
                        <label for="name" class="form-label">Description</label>
                        <textarea class="form-control"name="description"></textarea>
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

    