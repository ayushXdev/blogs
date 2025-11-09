 @extends('Layouts/guest')

@section('contant')

@if (session('message'))
    <div class="alert alert-success" role="alert">
        {{ session('message') }}
    </div>
@endif
     <section>
          <div class="container">
               <div class="text-center">
                    <h1>Blog posts</h1>

                    <br>

                    <p class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Illo, alias.</p>
               </div>
          </div>
     </section>

     <section class="section-background">
          <div class="container">
               <div class="row">
                    <div class="col-lg-3 pull-right col-xs-12">
                         <div class="form">
                              <form action="{{route('blogs')}}" method="get">
                                   <div class="form-group">
                                        <label class="control-label">Blog Search</label>
                                        <div class="input-group">
                                             <input type="text" class="form-control" placeholder="Search for..." name="search" value="{{@$search}}">
                                             <span class="input-group-btn">
                                                  <button class="btn btn-default" type="submit">Go!</button>
                                             </span>
                                        </div>
                                   </div>
                              </form>
                         </div>

                         <br>

                         <label class="control-label">Top 3 Popular blogs</label>
                    <ul class="list">
                     @foreach($posts->sortByDesc('id')->take(3) as $post)
                         <li><a href="{{ url('detailpage/'.$post->id) }}">{{ Str::limit($post->title, 30) }}</a></li>
                     @endforeach
                     </ul>

                    </div>

                    <div class="col-lg-9 col-xs-12">
                         <div class="row">
                              @foreach($posts as $post)
                              <div class="col-sm-6">
                                   <div class="courses-thumb courses-thumb-secondary">
                                        <div class="courses-top">
                                             <div class="courses-image">
                                                  <img src="{{asset('upload/'.$post->image)}}" class="img-responsive" alt="" style="width:450px; height:300px; object-fit:cover;">
                                             </div>
                                             <div class="courses-date">
                                                  <span title="Author"><i class="fa fa-user"> {{$post->name}}</i></span>
                                                  <!-- <span title="Date"><i class="fa fa-calendar"></i> 12/06/2020 10:30</span> -->
                                                  <!-- <span title="Views"><i class="fa fa-eye"></i> 114</span> -->
                                             </div>
                                        </div>

                                        <div class="courses-detail">
                                             <h3><a href="{{url('detailpage/'.$post->id)}}">{{Str::limit($post->title, 30)}}</a></h3>
                                        </div>

                                        <div class="courses-info">
                                             <a href="{{url('detailpage/'.$post->id)}}" class="section-btn btn btn-primary btn-block">Read More</a>
                                        </div>
                                   </div>
                              </div>
                              @endforeach
                           
                              
                         {{ $posts->links('pagination::bootstrap-5') }}
                              </div>
                         </div>

               </div>
          </div>
     </section>

@endsection