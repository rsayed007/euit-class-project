<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
class ProductController extends Controller
{
    public function index(){
        $products = Product::with('category')->get();
        // dd($products);
        return view('admin.product.index', compact('products'));
    }

    public function create(){
        $categories = Category::where('status',1)->get();
        return view('admin.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=> 'required|string|max:200|unique:products,name',
            'description' => 'nullable|max:500',
            'status' => 'required|boolean',
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png,webp',
            'price' => 'required|numeric|min:0',
            'sku' => 'required',
            'sale_price'=> 'nullable|numeric|min:0',
            'stock_qut' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id'
        ]);

        $data['slug'] = Str::slug($request->name);

        unset($data['thumbnail']);

        if($request->hasFile('thumbnail')){
            $data['thumbnail'] = $request->file('thumbnail')->store('product','public');
        }

        if(Product::create($data)){
            return redirect()->route('admin.product.index')->with('success','Product successfully created!');
        };
        return redirect()->back()->with('error','Somthing wrong!');

    }

    public function edit($id){
        $product = Product::where('id',$id)->first();
        $categories = Category::where('status',1)->get();

        return view('admin.product.edit', compact('product','categories'));
    }
    public function update(Request $request){

        $data = $request->validate([
            'name'=> 'required|string|max:200',
            'description' => 'nullable|max:500',
            'status' => 'required|boolean',
            'thumbnail' => 'nullable|mimes:jpg,jpeg,png,webp',
            'price' => 'required|numeric|min:0',
            'sku' => 'required',
            'sale_price'=> 'nullable|numeric|min:0',
            'stock_qut' => 'required|integer|min:0',
            'category_id' => 'required|integer|exists:categories,id'
        ]);

        unset($data['thumbnail']);

        if($request->hasFile('thumbnail')){
            $data['thumbnail'] = $request->file('thumbnail')->store('product','public');
        }

        if(Product::where('id',$request->product_id)->update($data)){
            return redirect()->route('admin.product.index')->with('success','Product successfully created!');
        };
        return redirect()->back()->with('error','Somthing wrong!');

    }
    public function delete(){}
    
}
