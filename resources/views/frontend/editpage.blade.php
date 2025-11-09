@extends('layouts/app')

@section('contant')
<div class="container">
  <!-- Navigation -->
 
  <div class="row">

    <!-- Account Details -->
    <div class="col" style="flex: 2;">
         <div class="col">
      <div class="card">
        <div class="card-header">Update Blog</div>
        <form action="{{url('updatedData/'.$post->id)}}" method="POST" enctype="multipart/form-data">
          @csrf
            <div class="card-body" style="text-align: center;">
              <img name ="image" class="img-profile" src="{{ asset('upload/'.$post->image) }}" id="previewImage" alt="Profile Picture" style="width:150px; height:150px; object-fit:cover; border-radius:50%;">
              <p class="small text-muted">JPG or PNG no larger than 5 MB</p>
              <label class="btn btn-primary" for="uploadImage">Upload new image</label>
              <input type="file" name="image" id="uploadImage" accept="image/*" style="display:none;" value="{{old('image')}}">
              @error('image')
              <p class="alert alert-danger">{{ $message }}</p>
              @enderror
            </div>
          </div>
          </div>
         <div class="card">
         <div class="card-header">Update Blog</div>
         <div class="card-body">
            <!-- Title -->
            <label>Title</label>
            <input class="form-control" type="text" placeholder="Enter title" name="title" value="{{$post->title}}">
             @error('title')
            <p class="alert alert-danger">{{ $message }}</p>
            @enderror

            <!-- Description -->
            <label>Description</label>
            <input class="form-control" type="text" placeholder="Enter short description" name="description" value="{{$post->description}}">
             @error('description')
            <p class="alert alert-danger">{{ $message }}</p>
            @enderror
            <!-- Extra Details -->
            <label>Additional Details</label>
            <textarea id="editor" class="form-control" name="data" class="data" >{{$post->data}}</textarea>
             @error('data')
            <p class="alert alert-danger">{{ $message }}</p>
            @enderror
            <br>
            <!-- Submit -->
            <button class="btn btn-primary me-3" type="submit">Save changes</button>  
                                                                      <td class="text-center">
                                                                       <label class="switch">
                                                                         <!-- Hidden field ensures "deactive" is sent if not checked -->
                                                                          <input type="hidden" name="post_status" value="deactive">
                                                                          <input type="checkbox" name="post_status" value="active" {{ $post->post_status == 'active' ? 'checked' : '' }}>
                                                                          <span class="slider round"></span>
                                                                        </label>
                                                                      </td>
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
@endsection
