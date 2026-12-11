<?php

namespace App\Http\Controllers\Resource;

use App\Models\Category;
//use App\UserRequests;
use Illuminate\Http\Request;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Controllers\Controller;
use Exception;
use Storage;
//use Setting;
use DB;
use App\Models\LoginActivity;
use Illuminate\Http\Response;
use Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryResource extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {}
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::orderBy('created_at', 'desc')->get();
        //return view('admin.category.index', compact('categories'));
        return view('admin.category.index', [
            'categories'         => $categories,
            'totalCategories'    => Category::count(),
            'activeCategories'   => Category::where('status', 'Active')->count(),
            'inactiveCategories' => Category::where('status', 'Inactive')->count(),
            'featuredCategories' => Category::where('is_featured', true)->count(),
        ]);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.category.create');
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name'        => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order'  => 'required|integer|min:0',
            'status'      => 'required|in:Active,Inactive',
            'is_featured' => 'required|boolean',
        ]);
        try {
            $category = $request->except('image');
            // Generate SEO-friendly slug
            $baseSlug = Str::slug($request->slug ?: $request->name);
            $baseSlug = $baseSlug ?: 'category';
            $slug = $baseSlug;
            $count = 1;
            while (Category::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $count;
                $count++;
            }
            $category['slug'] = $slug;
            // Featured checkbox
            $category['is_featured'] = $request->boolean('is_featured');
            // Upload category image
            if ($request->hasFile('image')) {
                $category['image'] = $request->file('image')->store('categories', 'public');
            }
            // Save category
            Category::create($category);
            return redirect()->route('admin.category.index')->with('flash_success', 'Job Category Saved Successfully');
        } catch (Exception $e) {
            report($e);
            return back()->withInput()->with('flash_error', 'Something went wrong. Please try again later');
        }
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $employee = Donor::findOrFail($id);
            $activities = LoginActivity::where('admin_id', $id)->orderBy('created_at', 'desc')->paginate(15);
            return view('admin.category.details', compact('employee', 'activities'));
        } catch (ModelNotFoundException $e) {
            return $e;
        }
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.category.edit', compact('category'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $this->validate($request, [
            'name'        => 'required|string|max:255',
            'slug'        => ['nullable', 'string', 'max:255', Rule::unique('categories', 'slug')->ignore($category->id),],
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sort_order'  => 'required|integer|min:0',
            'status'      => 'required|in:Active,Inactive',
            'is_featured' => 'required|boolean',
        ]);
        try {
            $data = $request->except(['image', '_token', '_method']);
            // Generate SEO-friendly slug
            $baseSlug = Str::slug($request->slug ?: $request->name);
            $baseSlug = $baseSlug ?: 'category';
            $slug = $baseSlug;
            $count = 1;
            while (
                Category::where('slug', $slug)
                ->where('id', '!=', $category->id)
                ->exists()
            ) {
                $slug = $baseSlug . '-' . $count;
                $count++;
            }
            $data['slug'] = $slug;
            // Featured checkbox
            $data['is_featured'] = $request->boolean('is_featured');
            // Replace image if a new image was uploaded
            if ($request->hasFile('image')) {
                $newImage = $request->file('image')
                    ->store('job_categories', 'public');
                $oldImage = $category->image;
                $data['image'] = $newImage;
            }
            // Update category
            $category->update($data);
            // Delete old image after successful update
            if (isset($newImage) && !empty($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
            return redirect()->route('admin.category.index')->with('flash_success', 'Job Category Updated Successfully');
        } catch (Exception $e) {
            report($e);
            return back()->withInput()->with('flash_error', 'Something went wrong. Please try again later');
        }
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            Category::find($id)->delete();
            return back()->with('message', 'Category deleted successfully');
        } catch (Exception $e) {
            return back()->with('flash_error', 'Category Not Found');
        }
    }
    public function uptStatus($id, $status)
    {
        try {
            $employee = Donor::findOrFail($id);
            $employee->status = $status;
            $employee->save();
            $statusMsg = ($status == '1') ? 'Activated' : 'Inactivated';
            return redirect()->route('admin.category.index')->with('flash_success', 'Donor Status has been ' . $statusMsg);
        } catch (ModelNotFoundException $e) {
            return back()->with('flash_error', 'Donor Not Found');
        }
    }
}
