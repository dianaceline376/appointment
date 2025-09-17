<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Hash;
class UserController extends Controller
{
  public function UpdateMyAccountAdmin($id, Request $request){
    request()->validate([
      'email'=>'required|email|unique:users,email,'.$id]);
    $user= User::getSingle($id);
    $user->name=trim($request->name);
    $user->email=trim($request->email);
    if(!empty($request->password)){
      $user->password=Hash::make($request->password);

    }
  $user->save();
    return redirect('admin/admin/my_account')->with('success',"Account successfully updated");
  }

  public function MyAccount(){
    $data['getRecord']=User::getSingle(Auth::user()->id);
    $data['header_title']="My Account";
    if(Auth::user()->user_type==2){
      return view('admin.staff.my_account',$data); 
    }
    else if(Auth::user()->user_type==3){
      return view('admin.client.my_account',$data);  
    }
    else if (Auth::user()->user_type==1) {
      return view('admin.admin.my_account',$data);
    }
    
  }
  public function UpdateMyAccount(Request $request){
    request()->validate([
      'email'=>'required|email|unique:users',
      'contact'=>'max:15|min:9',
      'last_name'=>'max:15',
      'name'=>'max:15',
      'other_name'=>'max:15',
      'Id_no'=>'max:10',
      'code'=>'max:10',
      'address'=>'max:50',
      'gender'=>'required'
     
    ]);
    $teacher=User::getSingle($id);
    $teacher->name=trim($request->name);
    $teacher->last_name=trim($request->last_name);
    $teacher->other_name=trim($request->other_name);
    $teacher->Id_no=trim($request->Id_no);
    $teacher->code=trim($request->code);
    $teacher->gender=trim($request->gender);
    if(!empty($request->date_of_birth)){
      $teacher->date_of_birth=trim($request->date_of_birth);
    }
    if(!empty($request->d_of_joining)){
    $teacher->d_of_joining=trim($request->d_of_joining);
  }
  if(!empty($request->file('pic'))){
    if(!empty($teacher->getProfile())){
      unlink('upload/profile/'.$teacher->pic);
    }
$ext= $request->file('pic')->getClientOriginalExtension();
$file= $request->file('pic');
$randomStr=date('Ymdhis').Str::random(20);
$filename= strtolower($randomStr).'.'.$ext;
$file->move('upload/profile/',$filename);
$teacher->pic=$filename;
  }
    $teacher->contact=trim($request->contact);
    $teacher->status=trim($request->status);
    $teacher->m_status=trim($request->m_status);
    $teacher->address=trim($request->address);
    $teacher->experience=trim($request->experience);
    $teacher->religion=trim($request->religion);
    $teacher->email=trim($request->email);
    $teacher->password=hash::make($request->password);
    $teacher->user_type=2;
    $teacher->save();
return redirect('admin/teacher/my_account')->with('success',"Account Successfully Updated");
  
}
public function UpdateMyAccountStudent(Request $request){
  request()->validate([
    'email'=>'email|unique:users,email,'.$id,
      'contact'=>'max:15|min:9',
      'last_name'=>'max:15',
      'name'=>'max:15',
      'other_name'=>'max:15',
      'Adm_no'=>'max:6|min:1',
      'UPI'=>'max:10',
      'birthcert_number'=>'max:15',
      'kcpe_index'=>'max:12',
      'kcpe_marks'=>'max:3',
      'kcpe_year'=>'max:4',
      'gender'=>'required',
      'country'=>'required',
      'county'=>'required',
      'sub_county'=>'required'
  
  
    ]);
    $student= User::getSingle($id);
    $student->name=trim($request->name);
    $student->last_name=trim($request->last_name);
    $student->other_name=trim($request->other_name);
    $student->UPI=trim($request->upi);
    $student->birthcert_number=trim($request->birthcert_number);
    $student->gender=trim($request->gender);
    if(!empty($request->date_of_birth)){
      $student->date_of_birth=trim($request->date_of_birth);
    }
  if(!empty($request->file('pic'))){
  $ext= $request->file('pic')->getClientOriginalExtension();
  $file= $request->file('pic');
  $randomStr=date('d-m-Y h:i:s').Str::random(20);
  $filename= strtolower($randomStr).'.'.$ext;
  $file->move('upload/profile/',$filename);
  $student->pic=$filename;
  }
    $student->contact=trim($request->contact);
    $student->kcpe_index=trim($request->k_index);
    $student->kcpe_marks=trim($request->k_marks);
    $student->kcpe_year=trim($request->k_year); 
    $student->blood_group=trim($request->blood_group);
    $student->religion=trim($request->religion);
    $student->email=trim($request->email);
    $student->save();
  return redirect('admin/student/my_account')->with('success',"Account Successfully Updated");
  
}
public function UpdateMyAccountParent($id ,Request $request){
  request()->validate([
    'email'=>'required|email|unique:users',
    'contact'=>'max:15|min:9',
    'last_name'=>'max:15',
    'name'=>'max:15',
    'gender'=>'',
    'occupation'=>'max:30',
    'address'=>'max:30'
  ]);
  $parent= User::getSingle($id);
  $parent->name=trim($request->name);
  $parent->last_name=trim($request->last_name);
  $parent->gender=trim($request->gender);
if(!empty($request->file('pic'))){
$ext= $request->file('pic')->getClientOriginalExtension();
$file= $request->file('pic');
$randomStr=date('d-m-Y h:i:s').Str::random(20);
$filename= strtolower($randomStr).'.'.$ext;
$file->move('upload/profile/',$filename);
$parent->pic=$filename;
}
$parent->occupation=trim($request->occupation);
$parent->address=trim($request->address);
  $parent->contact=trim($request->contact);
  $parent->email=trim($request->email);
  $parent->save();
return redirect('admin/parent/my_account')->with('success',"Parent Successfully Updated");
}

    public function change_password(){
      $data['header_title']="Change_Password";
      return view('profile.change_password',$data);
    }
    public function update_change_password(Request $request){
  $user=User::getSingle(Auth::user()->id);
  if(Hash::check($request->old_password,$user->password))
  {
    $user->password=Hash::make($request->new_password);
    $user->save();
      return redirect()->back()->with('success',"Password successfully updated");
  }
  else{
    return redirect()->back()->with('error',"Old password is not correct");
  }
    }
}
