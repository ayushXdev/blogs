@extends('layouts/app')

@section('contant')

<div class="container">
  @if(session('message'))
    <div class="alert alert-success">
    {{ session('message') }}
    </div>
  @endif
  <!-- Header -->
  <div class="row align-items-center mb-3">
    <div class="col-md-6">
      <h5 class="card-title">Contact List <span class="text-muted fw-normal ms-2"></span></h5>
    </div>
    <div class="col-md-6 text-end d-flex justify-content-end gap-2">
      <!-- View Switch -->
     
      <!-- Add New -->
     
      <!-- More -->
      <div class="dropdown">
      
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="table-responsive">
    <table class="table project-list-table table-nowrap align-middle table-borderless">
      <thead>
        <tr>
          <!-- <th scope="col" class="ps-4"><input type="checkbox" class="form-check-input"></th> -->
          <th scope="col">#</th>
          <th scope="col">Name</th>
          <th scope="col">Email</th>
          <th scope="col" style="width:200px;">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($emessages as $m)
        <tr>
          <!-- <td class="ps-4"><input type="checkbox" class="form-check-input"></td> -->
           <td>{{ $emessages->firstItem() + $loop->index  }}</td>
          <td>
            <img src="https://bootdey.com/img/Content/avatar/avatar1.png" alt="" class="avatar-sm rounded-circle me-2">
            <a href="#" class="text-body">{{$m->name}}</a>
          </td>
          <td>{{$m->email}}</td>
          <td>
            <ul class="list-inline mb-0">
              <li class="list-inline-item"><a href="{{url('detailmsg/'.$m->id)}}" data-bs-toggle="tooltip" title="Detail" class="px-2 text-success"><i class="bx bx-detail"></i></i></a></li>
              <li class="list-inline-item"><a href="{{url('deletemsg/'.$m->id)}}" onclick="return deleted()" data-bs-toggle="tooltip" title="Delete" class="px-2 text-danger"><i class="bx bx-trash-alt"></i></a></li>
              
            </ul>
          </td>
        </tr>
        @endforeach  
        <!-- Repeat rows as needed -->
      </tbody>
      {{ $emessages->links('pagination::bootstrap-5') }}
    </table>
  </div>

  <!-- Pagination -->
  <!-- <div class="row align-items-center mt-3">
    <div class="col-sm-6">
      <p class="mb-sm-0">Showing 1 to 10 of 57 entries</p>
    </div>
    <div class="col-sm-6">
      <ul class="pagination float-sm-end mb-0">
        <li class="page-item disabled"><a href="#" class="page-link"><i class="mdi mdi-chevron-left"></i></a></li>
        <li class="page-item active"><a href="#" class="page-link">1</a></li>
        <li class="page-item"><a href="#" class="page-link">2</a></li>
        <li class="page-item"><a href="#" class="page-link">3</a></li>
        <li class="page-item"><a href="#" class="page-link">4</a></li>
        <li class="page-item"><a href="#" class="page-link">5</a></li>
        <li class="page-item"><a href="#" class="page-link"><i class="mdi mdi-chevron-right"></i></a></li>
      </ul>
    </div>
  </div> -->
</div>
@endsection


