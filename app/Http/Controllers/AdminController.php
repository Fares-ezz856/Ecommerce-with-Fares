<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class AdminController extends Controller
{
    public function getuser(){
        $users=User::all();
        return view('admin.users',compact('users'));
    }
    public function adminupdate($id){
        if(!auth()->user()->can('edit users')){
            abort(403);
        }
        $user=User::findOrFail($id);
        return view('admin.updateuser',compact('user'));
    }
   public function adminedit(Request $request, $id)
{
    // Validate البيانات
    $request->validate([
        'role' => 'required|string',
    ]);

    // جيب اليوزر
    $user = User::findOrFail($id);

    if ($user) {
        $user->role = $request->role;
        $user->save();
    }

    return redirect()->route('admin.getusers')->with('update', 'Updated Successfully');
}

public function admindelete($id){
       if(!auth()->user()->can('delete users')){
            abort(403);
        }
$user=User::findOrFail($id);
$user->delete();
return redirect()->back()->with('success', 'Deleted Successfully');
}

public function search(Request $request){
     $query = $request->input('query');

    $users = User::when($query, function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                     ;
                })
                ->get();
            $userss=User::where('name','like','%'.$query.'%')->get();

    return view('admin.users', compact('users'));
}

public function getearning(){
    // $Monthlyearnings=OrderDetails::whereMonth('created_at', now()->month)
    //                                      ->sum('price');
    // $Yearlyearnings=OrderDetails::whereYear('created_at', now()->year)
    //                                     ->sum('price');
    //                                     $products=Product::count();
    return view('admin.home',compact('Monthlyearnings','Yearlyearnings','products'));
}

public function Getallorders(){
    // 1. جلب كل الطلبات وتحميل تفاصيلها (details) والمنتج المرتبط بكل تفصيلة (product)
    // *يجب أن تكون العلاقة اسمها 'details' في موديل Order*
    $orders = Order::with('details.product')->get();

    // 2. نحذف المتغير $orderdetails تماماً

    return view('admin.order', compact('orders'));
}

public function getcomments(){
    $comments=Review::all();
    return view('admin.comments',compact('comments'));
}

public function permissions(){
    $users=User::all();
    $permissions=Permission::all();
    return view('admin.permissions',compact('users','permissions'));
}
public function addpermission(Request $request){
    $request->validate([
        'user_id'=>'required|exists:users,id',
        'permissions'=>'array|required',
    ]);
    $user=User::findOrFail($request->user_id);
    $user->givePermissionTo($request->permissions);
    return redirect()->back();
}

public function revoke($id, $permission){
    $user=User::findOrFail($id);
$user->revokePermissionTo($permission);
return redirect()->back()->with('success', 'Permission revoked successfully!');
}
}
