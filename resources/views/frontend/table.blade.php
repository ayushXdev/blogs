@extends('layouts/app')

@section('contant')
<div class="container">
  <!-- Navigation -->
 

  <div class="row">


    <!-- Account Details -->
    <div class="col" style="flex: 2;">
         <div class="col">
      <div class="card">
        <div class="card-header">Profile Picture</div>
        <form action="add_post" method="POST" enctype="multipart/form-data">
          @csrf
            <div class="card-body" style="text-align: center;">
              <img name ="image" class="img-profile" src="http://bootdey.com/img/Content/avatar/avatar1.png" alt="Profile Picture" id="previewImage" style="height:150px; object-fit:cover; border-radius:50%;">
               <!-- <img id="previewImage" class="img-profile" src="http://bootdey.com/img/Content/avatar/avatar1.png" alt="Profile Picture"> -->
              <p class="small text-muted">JPG or PNG no larger than 5 MB</p>
              <label class="btn btn-primary" for="uploadImage">Upload new image</label>
              <input type="file" name="image" id="uploadImage" accept="image/*" style="display:none;">
               @error('image')
            <p class="alert alert-danger">{{ $message }}</p>
            @enderror
            </div>
          </div>
          </div>
         <div class="card">
         <div class="card-header">Add Blog</div>
         <div class="card-body">
            <!-- Title -->
            <label>Title</label>
            <input class="form-control" type="text" placeholder="Enter title" name="title" value="{{old('title')}}">
            @error('title')
            <p class="alert alert-danger">{{ $message }}</p>
            @enderror
            <!-- Description -->
            <label>Description</label>
            <input class="form-control" type="text" placeholder="Enter short description" name="description" value="{{old('description')}}">
            @error('description')
            <p class="alert alert-danger">{{ $message }}</p>
            @enderror
            <!-- Extra Details -->
            <label>Additional Details</label>

            <textarea id="editor" class="form-control" name="data" class="data" >{{old('data')}}</textarea>
            @error('data')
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

<!-- Live Preview Script -->
<script>
  document.getElementById('uploadImage').addEventListener('change', function(event) {
      const file = event.target.files[0];
      if (file) {
          const imageURL = URL.createObjectURL(file);
          document.getElementById('previewImage').src = imageURL;
      }
  });
</script>




@endsection('contant')
