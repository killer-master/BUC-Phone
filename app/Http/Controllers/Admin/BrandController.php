<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brands = Brand::all();

        return view('brand.index', compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
            'logo' => 'required|image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        $slug = Str::slug($data['name']);

        $file = $request->file('logo');
        $ext = $file->extension();
        $fileName = Str::random(36).'.'.$ext;
        $file->move(public_path('uploads/brand'), $fileName);

        Brand::create([
            'name' => $data['name'],
            'logo' => $fileName,
            'slug' => $slug,
        ]);

        return back()->with('success', 'Brand saved successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $brand = Brand::where('id', $id)->firstOrFail();

        return view('brand.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $brand = Brand::findOrFail($id);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'name')->ignore($brand->id),
            ],
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:1024',
        ]);

        $slug = Str::slug($data['name']);

        if (Brand::where('slug', $slug)->where('id', '!=', $brand->id)->exists()) {
            throw ValidationException::withMessages([
                'name' => 'The generated brand slug must be unique.',
            ]);
        }

        $oldLogo = $brand->logo;
        $newLogo = null;

        if ($request->hasFile('logo')) {
            $directory = public_path('uploads/brand');

            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $file = $request->file('logo');
            $newLogo = Str::random(36).'.'.$file->extension();
            $file->move($directory, $newLogo);
        }

        $brand->name = $data['name'];
        $brand->slug = $slug;

        if ($newLogo !== null) {
            $brand->logo = $newLogo;
        }

        $brand->save();

        if ($newLogo !== null && $oldLogo) {
            $oldLogoPath = public_path('uploads/brand/'.$oldLogo);

            if (File::exists($oldLogoPath)) {
                File::delete($oldLogoPath);
            }
        }

        return back()->with('success', 'Updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        return back()->with('success', 'Brand deleted successfully!');
    }
}
