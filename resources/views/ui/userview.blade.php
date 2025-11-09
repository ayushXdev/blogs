@extends('Layouts/guest')

@section('contant')

@if (session('message'))
    <div class="alert alert-success" role="alert">
        {{ session('message') }}
    </div>
@endif
     <!-- HOME -->
     <section id="home">
          <div class="row">
               <div class="owl-carousel owl-theme home-slider" style="cursor:default; ">
                    <div class="item item-first">
                         <div class="caption">
                              <div class="container">
                                   <div class="col-md-6 col-sm-12">
                                        <h1>{{$post->first()->title}}</h1>
                                        <h3>Voluptas dignissimos esse, explicabo cum fugit eaque, perspiciatis quia ab nisi sapiente delectus eiet.</h3>
                                        <a href="{{url('detailpage/'.$post->first()->id)}}" class="section-btn btn btn-default">Read Blog</a>
                                   </div>
                              </div>
                         </div>
                    </div>

                    <div class="item item-second">
                         <div class="caption">
                              <div class="container">
                                   <div class="col-md-6 col-sm-12">
                                        <h1>{{$post->skip(1)->first()->title}}</h1>
                                        <h3>euismod ipsum dolor sit amet, consectetur adipisicing elit. Nemo, excepturi.</h3>
                                        <a href="{{url('detailpage/'.$post->skip(1)->first()->id)}}" class="section-btn btn btn-default">Read Blog</a>
                                   </div>
                              </div>
                         </div>
                    </div>

                    <div class="item item-third">
                         <div class="caption">
                              <div class="container">
                                   <div class="col-md-6 col-sm-12">
                                        <h1>{{$post[3]->title}}</h1>
                                        <h3>Nam eget sapien vel nibh euismod vulputate in vel nibh. Quisque eu ex eu urna venenatis sollicitudin ut at libero.</h3>
                                        <a href="{{url('detailpage/'.$post[3]->id)}}" class="section-btn btn btn-default">Read Blog</a>
                                   </div>
                              </div>
                         </div>
                    </div>
               </div>
          </div>
     </section>

     <main>
          <section>
               <div class="container">
                    <div class="row">
                         <div class="col-md-12 col-sm-12">
                              <div class="text-center">
                                   <h2>About us</h2>

                                   <br>

                                   <p class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Inventore molestias ipsa veritatis nihil iusto maiores natus dolor, a reiciendis corporis obcaecati ex. Totam assumenda impedit aut eum, illum distinctio saepe explicabo. Consequuntur molestiae similique id quos, quasi quas perferendis laboriosam, fugit natus odit totam! Id dolores saepe, sint debitis rerum dolorem tempora aliquid, pariatur enim nisi. Quia ab iusto assumenda.</p>
                              </div>
                         </div>
                    </div>
               </div>
          </section>
          <section>
               <div class="container">
                    <div class="row">
                         <div class="col-md-12 col-sm-12">
                              @foreach($post->reverse()->take(3) as $post)
                              <div class="section-title text-center">
                                   <!-- <h2>Latest Blog posts <small>Lorem ipsum dolor sit amet.</small></h2> -->
                              </div>
                         </div>
                         <div class="col-md-4 col-sm-4">
                              <div class="courses-thumb courses-thumb-secondary">
                                   <div class="courses-top">
                                        <div class="courses-image">
                                             <img src="{{asset('upload/'.$post->image)}}" class="img-responsive" alt="" style="width:450px; height:300px; object-fit:cover;">
                                        </div>
                                        <div class="courses-date">
                                             <span title="Author"><i class="fa fa-user"></i> {{$post->name}}</span>
                                        </div>
                                   </div>

                                   <div class="courses-detail">
                                        <h3><a href="{{url('detailpage/'.$post->id)}}">{{$post->title}}</a></h3>
                                   </div>

                                   <div class="courses-info">
                                        <a href="{{url('detailpage/'.$post->id)}}" class="section-btn btn btn-primary btn-block">Read More</a>
                                   </div>
                              </div>
                              @endforeach	
                         </div>
                    </div>
               </div>
          </section>
     </main>

     <!-- CONTACT -->
     <section id="contact">
          <div class="container">
               <div class="row">

                    <div class="col-md-6 col-sm-12">
                         <form id="contact-form" role="form" action="{{url('sendmail')}}" method="post">
                              @csrf
                              <div class="section-title">
                                   <h2>Contact us <small>we love conversations. let us talk!</small></h2>
                              </div>

                              <div class="col-md-12 col-sm-12">
                                   <input type="text" class="form-control" placeholder="Enter full name" name="name" required value="{{old('name')}}">
                                   @error('name')
                                    <p class="alert alert-danger" style="background-color: #8B0000;">{{ $message }}</p>
                                   @enderror
                    
                                   <input type="email" class="form-control" placeholder="Enter email address" name="email" required value="{{old('email')}}">
                                    @error('email')
                                     <p class="alert alert-danger" style="background-color: #8B0000;">{{ $message }}</p>
                                   @enderror
                                   <textarea class="form-control" rows="6" placeholder="Tell us about your message" name="message" required>{{old('message')}}</textarea>
                                    @error('message')
                                     <p class="alert alert-danger" style="background-color: #8B0000;">{{ $message }}</p>
                                   @enderror
                              </div>

                              <div class="col-md-4 col-sm-12">
                                   <input type="submit" class="form-control" name="submit" value="Send Message">
                              </div>

                         </form>
                    </div>

                    <div class="col-md-6 col-sm-12">
                         <div class="contact-image">
                              <img src="images/contact-1-600x400.jpg" class="img-responsive" alt="Smiling Two Girls">
                         </div>
                    </div>

               </div>
          </div>
     </section>       

  

@endsection('contant')