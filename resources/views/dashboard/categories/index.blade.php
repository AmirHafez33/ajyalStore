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
            <h1 class="m-0 text-dark">categories</h1>
            <div class="mt-2">
              <a href="{{ route('categories.create') }}" class="btn btn-sm btn-outline-primary">add new</a>
            </div>
            @if (@session()->has('success'))
              <div class="alert alert-success">
                {{ session('success') }}
              </div>
            @endif
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Starter Page</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              

                <table class="table">
                    <thead>
                        <tr>
                            <th></th>
                            <th>Id</th>
                            <th>Name</th>
                            <th>Parent</th>
                            <th>image</th>
                            <th>Created At</th>
                            <th>Control</th>
                        </tr>
                    </thead>
                    <tbody>
                      @if($categories->count())
                        @foreach ($categories as $category)
                             <tr>
                                <td></td>
                                <td>{{ $category->id }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->parent_id }}</td>
                                <td>
                                  <img src="{{ $category->image }}" alt="pro-image">
                                </td>
                                <td>{{ $category->created_at }}</td>
                                <td>
                                    
                                    <form action="{{ route('categories.destroy',$category->id) }}" method="post">
                                        @method('delete')
                                        @csrf
                                        <a href="{{ route('categories.edit',$category->id) }}" class="btn btn-sm btn-outline-success">Edit</a>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                       @else
                       <tr>
                        <td colspan="7">no catrgories define .</td>
                       </tr>
                       @endif
                    </tbody>
                </table>
              </div>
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


