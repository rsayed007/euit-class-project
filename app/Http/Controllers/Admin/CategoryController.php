<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::get();
        return view('admin.category.index', compact('categories'));    
    }
    public function create()
    {
        return view('admin.category.create');    
    }

    public function store(Request $request)
    {
        // return $request;
        $data = $request->validate([
            'name'=> 'required|string|max:200|unique:categories,name',
            'description' => 'nullable|max:500',
            'status' => 'required|boolean',
            'photo' => 'nullable|mimes:jpg,jpeg,png,webp'
        ]);

        $data['slug'] = Str::slug($request->name);
        unset($data['photo']);

        if($request->hasFile('photo')){
            $data['photo'] = $request->file('photo')->store('categories','public');
        }

        if (Category::create($data)) {
            return redirect()->route('admin.category.index')
                ->with('success','Category crated successfully');
        }else {
            return redirect()->back()
                ->with('error','Category crated failed!');
        }
    }

    public function edit($slug){
        $category = Category::where('slug', $slug)->first();
        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request){
    
        try {
            $data = $request->validate([
                'name'=> ['required','string','max:200', Rule::unique('categories', 'name')->ignore($request->cat_id)],
                'description' => 'nullable|max:500',
                'status' => 'required|boolean',
                'photo' => 'nullable|mimes:jpg,jpeg,png,webp'
            ]);

            if(Category::where('id',$request->cat_id)->update($data)){
                return redirect()->back()->with('success','Category Update succesfull');
            };
        
        } catch (Exception $ex) {
            return $ex->getMessage();
        }



    }

    public function delete($slug)
    {
        $delete = Category::where('slug', $slug)->delete();
        if ($delete) {
            return redirect()->back()->with('success','Category succesfully deleted.');
        } 
        else{
            return redirect()->back()->with('error','Somthing wrong');
        }   
    }
}
