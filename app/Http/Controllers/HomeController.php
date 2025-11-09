<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use App\Mail\MailSender;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\Paginator;
use App\Models\Emessage;
use App\Models\Subscribe;

class HomeController extends Controller
{
    public function Home(){
        $post = Post::all();
        return view('ui.userview',compact('post'));
    }


    public function detailpage($id){
        if(Auth::check()){

                $emessage = Emessage::all();
                $post = Post::find($id);
                return view('ui.detail',['post'=>$post,'emessage'=>$emessage]);
           
        }

        return redirect()->route('login');

    }

    public function blogpage(Request $req){
        if(Auth::check()){

               
            if(!empty($req->search)){
                $posts = Post::where('title','like',"%$req->search%")->latest()->paginate(10);
                return view('ui.blog',compact('posts'));
            }
            else{
                $posts = Post::latest()->paginate(10);
                return view('ui.blog',compact('posts'));
            }
        }
        
        return redirect()->route('login');
    }

    public function sendmail(Request $req){
        if(Auth::check()){

            $req->validate([
                'name'=>'required|regex:/^[a-zA-Z0-9]+$/|min:3|max:20',
                'email'=>'required|email:rfc,dns,email',
                'message'=>'required|min:6|max:255',
            ]);

            $emessage = new Emessage();

            $emessage->name = $req->name;
            $emessage->email = $req->email;
            $emessage->message = $req->message;
            $emessage->save();
    
            $to = "vishnu.as2513@gmail.com";
            $name = $req->name;
            $email = $req->email;
            $smg = $req->message;
    
            Mail::to($to)->send(new MailSender($name,$email,$smg));
            $post = Post::all();
            
            return redirect()->route('home',compact('post'))->with('message', 'Message send successfully!');
        }

        return redirect()->route('login');
    }


    public function subscribe(Request $req){
        if(Auth::check()){
            $req->validate([
                'emails'=>'required|email:rfc,dns|unique:subscribes,email',
            ]);

            $subs = new Subscribe();
            $subs->email = $req->emails;
            $subs->save();
            return back()->with('message','You are subscribed!');
        }

        return redirect()->route('login');
    }
}
