@extends('layouts.dashboard')


@section('title')
    <title>AdminLTE 3 | categories</title>
@endsection

@section('content')
    

    
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">edit category</h1>
          </div><!-- /.col --><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            
              
              
                <form action="{{ route('categories.update',$category->id) }}" method="POST">
                  @csrf
                  @method('put')
                  <div class="form-group">
                    <label for="name">category name</label>
                    <input class="form-control" type="text" name="name" value="{{ $category->name }}">
                  </div>

                  <div class="form-group">
                    <label for="parent_id">category parent</label>
                    <select class="form-control" name="parent_id" id="parent_id">
                        <option value="">Primary Category</option>
                        @foreach ($parents as $parent)
                            <option value="{{ $parent->id }}" @selected($category->parent_id == $parent->id)>
                                {{ $parent->name }}
                            </option>
                        @endforeach
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="description">description</label>
                    <textarea class="form-control" name="description" id="description" >{{ $category->description }}</textarea>
                  </div>

                  <div class="form-group">
                    <label for="image">image</label>
                    <input class="form-control" type="file" name="image" id="image">
                  </div>

                  <div class="form-group">
                    <label for="status">status</label>
                    <div>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="exampleRadios1" value="active" checked>
                            <label class="form-check-label" for="exampleRadios1">
                              active
                            </label>
                          </div>
                          <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="exampleRadios2" value="archived">
                            <label class="form-check-label" for="exampleRadios2">
                              archived
                            </label>
                          </div>

                          <div class="form-submit">
                            <button type="submit" class="btn btn-sm btn-success" >
                              submit
                            </button> 
                          </div>
                    </div>
                  </div>

                </form>
              
            </div>

            
          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


  @endsection


