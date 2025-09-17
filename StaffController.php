<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Service;
use Hash;
use Auth;
use Str;
class StaffController extends Controller
{
     public function list() {
    $data['staff']=User::getStaff();
    $data['header_title']= "Staff List";
    $staff = User::where('role', 'staff')->with('services') ->paginate(10);;
    return view('admin.staff.list', compact('staff'));
     }
    public function add() {
    $data['header_title']= "Add New Staff";
    $services = Service::all();
    return view('admin.staff.add', compact('services'));
  }
  public function insert(Request $request) {
    request()->validate([
      'email'=>'required|email|unique:users'
    ]);

    $user= new User;
    $user->name=trim($request->name);
    $user->email=trim($request->email);
    $user->password=Hash::make($request->password);
    $user->user_type=2;
    $user->save();
    return redirect('admin/staff/list')->with('success',"Staff successfully created");
  }
}
