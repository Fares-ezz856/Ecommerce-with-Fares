<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use UserRepository;

class UserController extends Controller
{
    private $userRepo;
    public function __construct(UserRepository $userRepository){
$this->userRepo=$userRepository;
    }

       public function create( Request $request){
$validated=$request->validate([
'name'=>'required|string',
'email'=>'string|required|email',
'password'=>'required|password'
]);
$this->userRepo->create($validated);
return view('product');
   }
    public function showall(){
$users=$this->userRepo->getallusers();
return view('admin.home',compact('users'));
    }
    public function showoneuser($id){
$user=$this->userRepo->getoneuser($id);
if(!$user){
    return redirect()->back()->with('error');
}
return view('product',compact('user'));
    }
    public function update( Request $request,$id){
$data=$request->validated();
$this->userRepo->updatedata($id,$data);
return view('product');
    }
    public function delete($id){
$this->userRepo->deleteuser($id);
// DB::connection('sqllite')->select('SELECT * FROM users');
return redirect()->route('home')->with('success','user deleted successfully');
    }
}
