@extends('layouts/app')

@section('contant')
            <div id="layoutSidenav_content">
                <main>
                  @if(session('message'))
                     <div class="alert alert-success">
                      {{ session('message') }}
                     </div>
                   @endif
                    <div class="container-fluid px-4">
                        <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                        <h1 class="mt-4">All Blogs</h1>
                        <a class="btn btn-primary " href="{{route('table')}}" role="button"><i class="fas fa-plus"></i> Add blog</a>
                        </div>
                        <ol class="breadcrumb mb-4">
                        </ol>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                DataTable 
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple" class="table table-bordered table-striped">
                                  <thead>
                                      <tr>
                                          <th>#</th>
                                          <th>Title</th>
                                          <th>Description</th>
                                          <th>Post Status</th>
                                          <th colspan="2">Action</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                      @foreach($posts as $post)
                                      <tr>
                                          <td>{{ $posts->firstItem() + $loop->index  }}</td>
                                          <td>{{ $post->title }}</td>
                                          <td>{{ implode(' ', array_slice(explode(' ', $post->description), 0, 20)) }}</td>
                                          <!-- {{ $post->post_status }} -->
                                          <!-- <td><span class="badge bg-success">
                                                                         <label class="switch">
                                                                         <input type="checkbox">
                                                                         <span class="slider round"></span>
                                                                       </label></span></td> -->
                                                                       <td class="text-center">
                                                                          <label class="switch">
                                                                            @if($post->post_status == 'active')
                                                                            <input type="checkbox" checked>
                                                                            @else
                                                                            <input type="checkbox" >
                                                                            @endif
                                                                            <span class="slider round"></span>
                                                                          </label>
                                                                        </td>
                                          <td><a href="{{url('editpost/'.$post->id)}}" class="btn btn-sm btn-warning">Edit</a></td>
                                           <td><a href="{{url('deletepost/'.$post->id)}}" onclick="return deleted()" class="btn btn-sm btn-danger">Delete</a></td>
                                      </tr>
                                      @endforeach
                                  </tbody>
                              </table>
                                <!-- <div class="mt-4">
                                 {{ $posts->links() }}
                                </div> -->
                                
<div class="mt-4">
    {{ $posts->links('pagination::bootstrap-5') }}
</div>
                            </div>
                        </div>
                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
@endsection

                        