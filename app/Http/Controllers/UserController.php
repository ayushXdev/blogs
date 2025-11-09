<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\Paginator;
use App\Models\Emessage;


class UserController extends Controller
{
    //registation logic
    public function registeruser(Request $req){

        $data = $req->validate([
            'name'=>'required|regex:/^[a-zA-Z0-9]+$/|min:3|max:20',
            'lname'=>'required|regex:/^[a-zA-Z0-9]+$/|min:3|max:20',
            'email'=>'required|email:rfc,dns|unique:users,email',
            'password'=>'required|min:6|confirmed',
        ]);

        $user = User::create($data);

        if($user){
            return redirect()->route('login');
        }
    }

    //login logic
    public function loginuser(Request $req){

        $credential = $req->validate([
            'email'=>'required|email:rfc,dns',
            'password'=>'required|min:6',
        ]);

        if(Auth::attempt($credential)){
            if(Auth::user()->usertype == 'admin'){
                return redirect()->route('dashboard');
            }
            else{

                $post = Post::all();
                return view('ui.userview',compact('post'));
                // return redirect()->route('ui');
            }
        }

       return redirect()->back()->with('error', 'Something went wrong!');

    }

    //checking auth user and redirect to dashboard
    public function dashboardv(){
        if(Auth::check()){
           return view('frontend.index');
        }
        else{
            return redirect()->route('login');
        }
    }

    //logout logic
    public function userlogout(){
        Auth::logout();
        return redirect()->route('login');

    }

    public function addpost(Request $req){
        if(Auth::check()){

            $req->validate([
            'title'       => 'required|min:3|max:255',
            'description' => 'required|min:6|max:65535', // longtext
            'data'        => 'required|min:10|max:10000', // text
            'image'       => 'required|mimes:jpg,jpeg,png',
        ],[
            'data.max'=> 'only 100000 words can accessed',
            'image.mimes'=> 'only take jpg, jpeg, and png are allwoed',
        ]);

            $user = Auth::user();

            $post = new Post();

            $post->title = $req->title;
            $post->description = $req->description;
            $post->data = $req->data;
            $post->post_status = 'active';
            $post->name = $user->name;
            $post->user_id = $user->id;
            $post->user_type = $user->usertype;
   
            if($req->image){
                $file = $req->file('image');
                $fileName = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('upload'), $fileName);
                $post->image = $fileName;
            }
            $post->save();

            // return redirect()->route('admin');
            return redirect()->route('listInfo')->with('message', 'Blog added successfully!');

           
        }
    }

    public function listInfo(){
        if(Auth::check()){
            $posts = Post::latest()->paginate(10);
            // return $post; exit();
            return view('frontend.list',compact('posts'));
        }
    }

    public function deletepost($id){
        if(Auth::check()){

            Post::destroy($id);
           return redirect()->back()->with('message', 'Blog Deleted successfully!');
        }
    }

    public function editpost($id){

        if(Auth::check()){
            $post = Post::find($id);
            return view('frontend.editpage',compact('post'));
        }
    }

    public function updatedData(Request $req,$id){
        if(Auth::check()){
            $req->validate([
            'title'       => 'required|min:3|max:255',
            'description' => 'required|min:6|max:65535', // longtext
            'data'        => 'required|min:10|max:10000', // text
            'image'       => 'mimes:jpg,jpeg,png',
        ],[
            'data.max'=> 'only 100000 words can accessed',
            'image.mimes'=> 'Only JPG, JPEG, and PNG formats are allowed.',
        ]);

        $post =  Post::where('id',$id)->first();

         $post->title = $req->title;
            $post->description = $req->description;
            $post->data = $req->data;
            $post->post_status = $req->post_status;
   
            if($req->image){
                $file = $req->file('image');
                $fileName = time().'_'.$file->getClientOriginalName();
                $file->move(public_path('upload'), $fileName);
                $post->image = $fileName;
            }
            $post->save();


            return redirect()->route('admin')->with('message', 'Blog updated successfully!');
            
        }
    }

    public function updateprofilepage(Request $req){
        if(Auth::check()){
             $user = Auth::user();
            //  return $user; exit();

             $req->validate([
            "name"     => 'required|regex:/^[a-zA-Z0-9]+$/|min:3|max:20',
        ]);
        $user->name = $req->name;

        if($user->save()){
            return view('frontend.index')->with('message', 'Profile updated successfully!');
        }
        }
    }

    public function updateprofilep(Request $req){
        if(Auth::check()){
             $user = Auth::user();

             $req->validate([
            "password" => 'required|min:8|max:20|confirmed',
        ]);
        $user->password = Hash::make($req->password); 

        if($user->save()){
            return view('frontend.index')->with('message', 'Profile updated successfully!');
        }
        }
    }

    public function contactpage(){

        if(Auth::check()){
            $emessages = Emessage::latest()->paginate(10);
            return view('frontend.contactpage',compact('emessages'));
        }
    }
    
    public function deletemsg($id){

        if(Auth::check()){
            $d = Emessage::destroy($id);
            return back()->with('message','You successfully deleted!...');
        }
    }

    public function detailmsg($id){
        if(Auth::check()){
            $emessages = Emessage::find($id);

            return view('frontend.detailpage',compact('emessages'));
        }
    }

}
