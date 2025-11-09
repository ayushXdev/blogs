@extends('layouts/app')

@section('contant')

<!-- Blog Container -->
<div class="blog-container">


  <!-- Blog entry -->
  <div class="w3-card-4 w3-white blog-card">
    <img src="https://www.w3schools.com/w3images/woods.jpg" alt="Nature">
    <div class="w3-container">
      <h3><b>{{$emessages->name}}</b></h3>
      <h5>Created at, <span class="w3-opacity">{{$emessages->created_at}}</span></h5>
    </div>
     <h5>Sended by {{$emessages->email}}</h5>
    <div class="w3-container">
      <p>Message :  
        {{$emessages->message}}
      </p>
    </div>
  </div>

</div>

<!-- Your nav and footer will wrap outside this container -->
@endsection
