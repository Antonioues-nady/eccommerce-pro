<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Proudect;
use Illuminate\Http\Request;

class websiteController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_popular',1)->select('id','name',
'meta_title','meta_description','image','slug')->get();
        $products =Proudect::where('trend',1)->select('id','meta_title',
        'meta_description','price','selling_price','image','slug','category_id')->get();

                return view('web.index',compact('categories','products'));
    }
    public function getcategories()

    {

  $categories = Category::where('is_popular',1)->get();
        return view('web.sections.categories',compact('categories'));
    }

        public function getcategorybyslug($slug)
    {
        if(Category::where('slug',$slug)->exists())
        {
$categories = Category::with('products')->where('slug',$slug)->where('is_popular',1) ->first();
return view('web.catgory',compact('categories'));
        }else{
            return redirect('/')->with('error','Category not found');
        }
        // $category = Category::where('slug',$slug)->first();
        // $products = $category->products()->select('id','meta_title',
        // 'meta_description','price','selling_price','image')->get();
        // return view('web.sections.categories',compact('category','products'));
    }
    public function getproductbyslug($category_slug,$product_slug)
    {
        if(Category::where('slug',$category_slug)->exists()){

        if(Proudect::where('slug',$product_slug)->exists())
        {
            $product = Proudect::with('category')->where('slug',$product_slug)->first();

            return view('web.product',compact('product'));
        }else{
            return redirect('/')->with('error','Product not found');
        }
    }else{
        return redirect('/')->with('error','Category not found');
    }
    }
}
