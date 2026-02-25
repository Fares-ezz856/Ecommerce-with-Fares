<?php

use App\Models\User;

class UserRepository implements UserInterface{
   public function create($data){
    $user=User::create($data);
    return $user;
   }
    public function getallusers(){
$users=User::all();
return $users;
    }
    public function getoneuser($id){
$user=User::find($id);
return $user;
    }
    public function updatedata($id,array $data){
$user=User::find($id);
$user->update($data);
    }
    public function deleteuser($id){
$user=User::find($id);
$user->delete();
    }
}
