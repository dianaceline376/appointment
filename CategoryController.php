<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
class CategoryController extends Controller
{
   public function list() {
  $data['getRecord'] = Category::paginate(10);
    $data['header_title']= "Category List";
    return view('admin.category.list',$data);
  }
  public function add() {
    $data['header_title']= "Add New Category";
    return view('admin.category.add',$data);
  }
  public function store(Request $request) {
    $category= new Category;
    $category->name=trim($request->name);
    $category->save();
    return redirect('admin/category/list')->with('success',"Category successfully created");
  }
  public function edit($id) {
    $data['getRecord']=Category::getSingle($id);
    if(!empty($data['getRecord'])){
      $data['header_title']= "Edit Category";
      return view('admin.category.edit',$data);
    }
    else{
      abort(404);
    }

  }
  public function update($id, Request $request){
    request()->validate([
      'name'=>'required|name|unique:name'.$id]);
    $category= Category::getSingle($id);
    $category->name=trim($request->name);
   
  $category->save();
    return redirect('admin/category/list')->with('success',"Category successfully updated");
  }
  public function destroy($id){
      $category= Category::getSingle($id);
      $category->name;
      $category->cascade();
      return redirect('admin/category/list')->with('success',"Category successfully deleted");
  }
}
