@extends('layouts/app')

@section('contant')
<div class="container">
  <!-- Navigation -->
 

  <div class="row">


    <!-- Account Details -->
    <div class="col" style="flex: 2;">
         <div class="col">
      <div class="card">
        <!-- <div class="card-header">Profile Picture</div> -->
        <form action="updateprofilepage" method="POST" >
          @csrf
            <!-- <div class="card-body" style="text-align: center;"> -->
              <!-- <img name ="image" class="img-profile" src="http://bootdey.com/img/Content/avatar/avatar1.png" alt="Profile Picture"> -->
              <!-- <p class="small text-muted">JPG or PNG no larger than 5 MB</p> -->
              <!-- <label class="btn btn-primary" for="uploadImage">Upload new image</label> -->
              <!-- <input type="file" name="file" id="uploadImage" accept="image/*" style="display:none;"> -->
            <!-- </div> -->
          </div>
          </div>
         <div class="card">
         <div class="card-header">Update Profile</div>
         <div class="card-body">
            <!-- Title -->
            <label>Name</label>
            <input class="form-control" type="text" placeholder="Enter name" name="name" value="{{ucfirst(Auth::user()->name)}}">
             @error('name')
              <p class="alert alert-danger">{{ $message }}</p>
             @enderror
            <!-- Description -->
            <label>Email</label>
            <input class="form-control" type="text" placeholder="Enter short email" name="email" value="{{ucfirst(Auth::user()->email)}}"><br>
            <p class="alert alert-success">Email not changable</p>
            
            <!-- Submit -->
            <button class="btn btn-primary" type="submit">Save changes</button><br>
        </form>
        <br>
            <!-- Extra Details -->
            <div class="card-header">Update Password</div><br>
          <form action="updateprofilep" method="POST" >
            @csrf
            <label>Password</label>
            <input class="form-control" type="password" placeholder="Enter short Password" name="password">
            @error('password')
              <p class="alert alert-danger">{{ $message }}</p>
             @enderror
            <label>Confirm Password</label>
            <input class="form-control" type="password" placeholder="Confirm password" name="password_confirmation" />
            @error('password')
              <p class="alert alert-danger">{{ $message }}</p>
             @enderror

            <br>
            <!-- Submit -->
            <button class="btn btn-primary" type="submit">Save changes</button>
        </form>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection('contant')
