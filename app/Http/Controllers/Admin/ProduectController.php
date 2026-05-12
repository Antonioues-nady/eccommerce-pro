<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Proudect;
use App\Http\Requests\UpdateProudectRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProduectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proudects = Proudect::all();
        return view('admin.prodect.prodect', compact('proudects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $proudects = Proudect::all();
        $categories = Category::select('id','name')->get();
        return view('admin.prodect.create',compact('categories'));
      }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UpdateProudectRequest $request)
    {
        try {
            $validate = $request->validated();
            $image = $request->file('image')->store('public/assets/uploads/Category');

            $proudect = Proudect::create([
                'category_id' => $request->category_id,
                'name' => ['ar' => $request->name_ar, 'en' => $request->name_en],
                'slug' => $request->slug,
                'short_description' => ['ar' => $request->short_description_ar, 'en' => $request->short_description_en],
                'description' => ['ar' => $request->description_ar, 'en' => $request->description_en],
                'slug'=>$request->slug,
                'tax' => $request->tax,
                'status' => $request->boolean('status') ? '1' : '0',
                'price' => $request->price,
                'selling_price' => $request->selling_price,
                'qty' => $request->qty,
                'image' => $image,
                'trend' => $request->boolean('trend') ? '1' : '0',
                'meta_title' => $request->meta_title,
                'meta_description' => ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en],
                'meta_keywords' => $request->meta_keywords,
            ]);
$proudect->save();
            toastr()->success(("proudect added"), 'Congrats', ['timeOut' => 5000]);
            return redirect()->route('proudects.index');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $categories = Category::select('id','name')->get();

        $proudect = Proudect::find($id);
        return view('admin.prodect.show',compact('proudect','categories'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $proudect = Proudect::find($id);
        $categories = Category::select('id','name')->get();
        return view('admin.prodect.edit',compact('proudect','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProudectRequest $request,Proudect $proudect)
    {
        try {
            $validate = $request->validated();

$image = $request->image;
if($request->hasFile('image')){
    Storage::delete($image);
    $image = $request->file('image')->store('public/assets/uploads/Category');
}

           $proudect->update([

            'category_id' => $request->category_id,
            'name' => ['ar' => $request->name_ar, 'en' => $request->name_en],
            'slug' => $request->slug,
            'short_description' => ['ar' => $request->short_description_ar, 'en' => $request->short_description_en],
            'description' => ['ar' => $request->description_ar, 'en' => $request->description_en],
            'slug'=>$request->slug,
            'tax' => $request->tax,
            'status' => $request->boolean('status') ? '1' : '0',
            'price' => $request->price,
            'selling_price' => $request->selling_price,
            'qty' => $request->qty,
            'image' => $image,
            'trend' => $request->boolean('trend') ? '1' : '0',
            'meta_title' => $request->meta_title,
            'meta_description' => ['ar' => $request->meta_description_ar, 'en' => $request->meta_description_en],
            'meta_keywords' => $request->meta_keywords,
]);



            // Display a success toast with no title

return redirect()->route('proudects.index')->with('success', 'Category updated');
        } catch(\Exception $e){
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $id = Proudect::find($id);
        $id->delete();
        toastr()->success("proudect deleted", 'Congrats', ['timeOut' => 5000]);
        return redirect()->route('proudects.index');
    }
}
