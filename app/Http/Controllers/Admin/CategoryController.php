<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\updateCategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create' );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storeCategoryRequest  $request)
    {

        try {
            $validate = $request->validated();


            $image = $request->file('image')->store('public/assets/uploads/Category');
            $category = Category::create([

   'name' => ['ar' => $request->name_ar, 'en' => $request->name_en],
'slug' => $request->slug,
'description' => ['ar' => $request->description_ar, 'en' => $request->description_en],
'is_showing' => $request->is_showing ? '1' : '0',
'is_popular' => $request->is_popular ? '1' : '0',
'meta_title' => ['ar' => $request->meta_title_ar, 'en' => $request->meta_title_en],
'meta_description' => ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en],
'meta_keywords' => $request->meta_keywords,
'image' => $image,
]);
$category->save();
toastr()->success(("Category added"), 'Congrats', ['timeOut' => 5000]);


            // Display a success toast with no title

return redirect()->route('categories.index');
        } catch(\Exception $e){
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
           $category = Category::find($id);

        return view('admin.category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $category = Category::find($id);

        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(updateCategoryRequest $request ,Category $category)
    {
        try {
            $validate = $request->validated();

$image = $request->image;
if($request->hasFile('image')){
    Storage::delete($image);
    $image = $request->file('image')->store('public/assets/uploads/Category');
}

           $category->update([

                'name' => ['ar' => $request->name_ar, 'en' => $request->name_en],
                'slug' => $request->slug,
                'description' => ['ar' => $request->description_ar, 'en' => $request->description_en],
                'is_showing' => $request->is_showing ? '1' : '0',
                'is_popular' => $request->is_popular ? '1' : '0',
                'meta_title' => ['ar' => $request->meta_title_ar, 'en' => $request->meta_title_en],
                'meta_description' => ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en],
                'meta_keywords' => $request->meta_keywords,
                'image' => $image,
]);



            // Display a success toast with no title

return redirect()->route('categories.index')->with('success', 'Category updated');
        } catch(\Exception $e){
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        Storage::delete($category->image);
        $category->delete();
        return redirect()->route('categories.index')->with('success','Category deleted');
    }
}
