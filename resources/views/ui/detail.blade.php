 @extends('Layouts/guest')

@section('contant')
@if (session('message'))
    <div class="alert alert-success" role="alert">
        {{ session('message') }}
    </div>
@endif
      <section>
          <div class="container">
               <h2>{{$post->title}}</h2>

               <p class="lead">
                    Blog Created by <i class="fa fa-user"></i> {{$post->name}} &nbsp;&nbsp;&nbsp;
                    <i class="fa fa-calendar"></i> {{$post->created_at}} &nbsp;&nbsp;&nbsp;
                    <!-- <i class="fa fa-eye"></i> 114 -->
               </p>

               <img src="{{asset('upload/'.$post->image)}}" class="img-responsive" alt="" style="width:2000px; height:500px; object-fit:cover;" >

               <br>

               <h3>{{$post->description}}</h3>
               

               <!-- <p>{{$post->description}}</p> -->

               <p>{!! $post->data !!}</p><br>
               <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Possimus, dicta cum, earum expedita laboriosam doloribus. Aliquid, quibusdam vitae ratione fugiat labore numquam quo corporis, iure fugit incidunt nemo dolorum soluta facilis dolor. Quas quo enim consequatur commodi, quisquam, maiores at quasi quae est quis officiis alias eum omnis amet repudiandae. Nisi alias in, 
               consequuntur? Minus fuga, modi provident laboriosam doloribus.</p>

               <br>

               <h4>Harum libero esse sed nostrum laboriosam dolores rerum</h4>

               <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatibus consequuntur fuga, provident quibusdam rerum maxime nostrum blanditiis numquam eos accusantium, quis quaerat sed voluptatem optio, nobis, officiis officia ipsum animi.</p>

               <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Unde, nam nisi, excepturi amet repellendus, commodi sunt architecto eum optio cumque recusandae. Ut necessitatibus, rem impedit enim saepe reprehenderit asperiores velit.</p>

               <br>


               <h4>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Enim voluptatum sint autem, esse nihil. Eaque.</h4>

               <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quaerat maiores possimus deserunt nam dolores! Unde autem eius deserunt, adipisci officiis ipsum eveniet quidem fugiat nihil temporibus soluta nam animi provident corrupti quod aut ducimus ex, repellendus aperiam minima, deleniti non! Alias, id. Debitis molestiae minima eius adipisci non distinctio expedita cumque ab, accusantium molestias amet cupiditate, nobis sed! Facilis, saepe.</p>

               <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Possimus, dicta cum, earum expedita laboriosam doloribus. Aliquid, quibusdam vitae ratione fugiat labore numquam quo corporis, iure fugit incidunt nemo dolorum soluta facilis dolor. Quas quo enim consequatur commodi, quisquam, maiores at quasi quae est quis officiis alias eum omnis amet repudiandae. Nisi alias in, 
               consequuntur? Minus fuga, modi provident laboriosam doloribus.</p>

               <br>
               <br>

               <div class="row">
                    <div class="col-md-4 col-xs-12 pull-right">
                         <h4>Social share</h4>

                         <p>
                              <a href="#" target="_blank"><i class="fa fa-facebook"></i></a> &nbsp;&nbsp;&nbsp;

                              <a href="#" target="_blank"><i class="fa fa-twitter"></i></a> &nbsp;&nbsp;&nbsp;

                              <a href="#" target="_blank"><i class="fa fa-linkedin"></i></a>
                         </p>

                         <br>


                         <h4>Other posts</h4>

                         <ul class="list">
                              @foreach($emessage->take(3) as $m)
                              <li>{{Str::limit($m->message, 50)}}</li>
                              <!-- <li><a href="blog-post-details.html">Et animi voluptatem, assumenda enim, consectetur quaerat!</a></li> -->
                              <!-- <li><a href="blog-post-details.html">Ducimus magni eveniet sit doloremque molestiae alias mollitia vitae.</a></li> -->
                              @endforeach
                         </ul>
                    </div>

                    <div class="col-md-8 col-xs-12">
                         <h4>Comments</h4>

                         @foreach($emessage->reverse() as $m)
                         <p>{{Str::limit($m->message, 30)}}</p>
                         @endforeach

                         <br>
                         
                         <h4>Leave a Comment</h4>

                         <form action="{{url('sendmail')}}" class="form" method="POST">
                              @csrf
                              <div class="row">
                                   <div class="col-sm-6 col-xs-6">
                                        <div class="form-group">
                                             <label class="control-label">Name</label>
                                             <input type="text" name="name" class="form-control" value="{{old('name')}}">
                                        </div>
                                        @error('name')
                                         <p class="alert alert-danger" style="background-color: #8B0000;">{{ $message }}</p>
                                        @enderror
                                   </div>

                                   <div class="col-sm-6 col-xs-6">
                                        <div class="form-group">
                                             <label class="control-label">Email</label>

                                             <input type="email" name="email" class="form-control" value="{{old('email')}}">
                                        </div>
                                         @error('email')
                                          <p class="alert alert-danger" style="background-color: #8B0000;">{{ $message }}</p>
                                         @enderror
                                   </div>
                              </div>

                              <div class="form-group">
                                   <label class="control-label">Message</label>

                                   <textarea name="message" class="form-control" rows="10" autocomplete="off">{{old('message')}}</textarea>
                              </div>
                              @error('message')
                                   <p class="alert alert-danger" style="background-color: #8B0000;">{{ $message }}</p>
                              @enderror

                              <button type="submit" class="section-btn btn btn-primary">Submit</button>
                         </form>
                    </div>
               </div>
          </div>
     </section>

@endsection