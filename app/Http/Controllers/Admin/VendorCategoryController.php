<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorCategory;
use Illuminate\Http\Request;

class VendorCategoryController extends Controller
{
    public function index()
    {
        $categories = VendorCategory::latest()->paginate(10);
        return view('admin.vendor_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.vendor_categories.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:vendor_categories,name',
            'description' => 'nullable|string',
        ]);

        VendorCategory::create($request->only('name', 'description'));

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully!');
    }

    public function edit(VendorCategory $vendorCategory)
    {
        return view('admin.vendor_categories.form', compact('vendorCategory'));
    }

    public function update(Request $request, VendorCategory $vendorCategory)
    {
        $request->validate([
            'name' => 'required|unique:vendor_categories,name,' . $vendorCategory->id,
            'description' => 'nullable|string',
        ]);

        $vendorCategory->update($request->only('name', 'description'));

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully!');
    }

    public function destroy(VendorCategory $vendorCategory)
    {
        $vendorCategory->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully!');
    }

    public function checkDuplicate(Request $request)
    {
        $query = VendorCategory::where('name', $request->name);

        // If editing, exclude the current category
        if ($request->id) {
            $query->where('id', '!=', $request->id);
        }

        $exists = $query->exists();

        return response()->json(!$exists); // must return true/false for jQuery Validation
}

}