<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Service;
use App\Models\Appointment;
use Hash;
use Auth;
class AdminController extends Controller
{
  public function list() {
    $data['getRecord']=User::getAdmin();
    $data['header_title']= "Admin List";
    return view('admin.admin.list',$data);
  }
  public function add() {
    $data['header_title']= "Add New Admin";
    return view('admin.admin.add',$data);
  }
  public function insert(Request $request) {
    request()->validate([
      'email'=>'required|email|unique:users'
    ]);

    $user= new User;
    $user->name=trim($request->name);
    $user->email=trim($request->email);
    $user->password=Hash::make($request->password);
    $user->user_type=1;
    $user->save();
    return redirect('admin/admin/list')->with('success',"Admin successfully created");
  }
  public function edit($id) {
    $data['getRecord']=User::getSingle($id);
    if(!empty($data['getRecord'])){
      $data['header_title']= "Edit Admin";
      return view('admin.admin.edit',$data);
    }
    else{
      abort(404);
    }

  }
  public function update($id, Request $request){
    request()->validate([
      'email'=>'required|email|unique:users,email,'.$id]);
    $user= User::getSingle($id);
    $user->name=trim($request->name);
    $user->email=trim($request->email);
    if(!empty($request->password)){
      $user->password=Hash::make($request->password);

    }
  $user->save();
    return redirect('admin/admin/list')->with('success',"Admin successfully updated");
  }
  public function delete($id){
      $user= User::getSingle($id);
      $user->is_delete=1;
      $user->save();
      return redirect('admin/admin/list')->with('success',"Admin successfully deleted");
  }

    public function staffindex()
    {
      
    }

    public function create()
    {
        $services = Service::all();
        return view('admin.staff.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:6',
            'services' => 'required|array',
        ]);

        $staff = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'staff', // fixed role
        ]);

        $staff->services()->sync($request->services);

        return redirect()->route('staff.index')->with('success', 'Staff created and assigned successfully');
    }

   public function index()
{
    $totalAppointments = Appointment::count();
    $newAppointments = Appointment::where('status', 'pending')->count();
     dd($totalAppointments, $newAppointments); // 🛑 debug
     
    $confirmedAppointments = Appointment::where('status', 'confirmed')->count(); // use confirmed if you want that
    $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

    $appointments = Appointment::with(['user', 'service', 'timeSlot'])
        ->latest()
        ->take(10)
        ->get();

    return view('admin.dashboard', compact(
        'totalAppointments',
        'newAppointments',
        'confirmedAppointments',
        'cancelledAppointments',
        'appointments'
    ));
}


}