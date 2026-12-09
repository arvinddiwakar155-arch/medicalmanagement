<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoriesController extends Controller
{
    // Show Category Form
    public function categories()
    {
        $allcategory = Category::all();
        return view('categories',compact('allcategory'));
    }

    // Store Category Data
    public function categorystore(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'icontype'     => 'required|string|max:100',
            'productcount' => 'required|integer|min:0',
            'stock'        => 'required|integer|min:0',
            'desc'         => 'required|string|max:1000',
        ]);

        // Insert Data
       Category::create([
            'name'         => $validated['name'],
            'icontype'     => $validated['icontype'],
            'productcount' => $validated['productcount'],
            'stock'        => $validated['stock'],
            'desc'  => $validated['desc'],
        ]);

        // Redirect with Success Message
        return back()->with('success', 'Category added successfully!');
       }
     public function categoriesedit($id){
        $category = Category::findorFail($id);
         return view('categoryedit', compact('category'));
     }
      public function categoriesupdate(Request $request,$id){
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'icontype'     => 'required|string|max:100',
            'productcount' => 'required|integer|min:0',
            'stock'        => 'required|integer|min:0',
            'desc'         => 'required|string|max:1000',
        ]);
         $category = Category::findorFail($id);

        $category->update($validated);
          return back()->with('success', 'Category updated successfully!');

     }


           public function categoriesdelete($id){
        $category = Category::findOrFail($id);
        $category->delete();
         return back()->with('success', 'Category deleted successfully!');
    }
}
