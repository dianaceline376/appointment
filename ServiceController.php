<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Auth;

class ServiceController extends Controller
{
    // Show form with categories & services dropdown
    public function index()
    {
        $categories = Category::all();
        return view('appointments.add', compact('categories'));
    }

    // Return services based on category (AJAX)
    public function getByCategory($id)
    {
        $services = Service::where('category_id', $id)->get();
        return response()->json($services);
    }
     public function list() {
  $data['getRecord'] = Service::paginate(10);
    $data['header_title']= "Service List";
    return view('admin.service.list',$data);
  }
   public function add() {
    $data['header_title']= "Add New Service";
    $data['categories'] = Category::all();
    return view('admin.service.add',$data);
  }
  public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name'        => 'required|string|max:255',
        'price'       => 'required|numeric|min:0',
    ]);

    Service::create([
        'category_id' => $request->category_id,
        'name'        => $request->name,
        'price'       => $request->price,
    ]);

    return redirect()->route('admin.service.list')
                     ->with('success', 'Service created successfully');
}

  public function getCategories()
    {
        $categories = Category::all();
        return view('categories.list', compact('categories'));
    }

    public function edit($id) {
    $data['getRecord']=Service::getSingle($id);
    $data['getRecord']=Category::getSingle($id);
    if(!empty($data['getRecord'])){
      $data['header_title']= "Edit Service";
      return view('admin.service.edit',$data);
    }
    else{
      abort(404);
    }

  } 
   public function update($id, Request $request){
    request()->validate([
      'category_id'=>'required|category_id'.$id]);

    $services = Service::where('category_id', $id)->get(['id', 'name', 'price']);
        return response()->json($services);
   
  $services->save();
    return redirect('admin/service/list')->with('success',"Service successfully updated");
  }

  

}
