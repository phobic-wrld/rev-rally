<?php
// ...existing code...


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BikeController extends Controller
{
    public function index()
    {
        $bikes = Bike::latest()->paginate(15);
        return view('admin.bikes.index', compact('bikes'));
    }

    public function create()
    {
        return view('admin.bikes.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:100',
            'year' => 'nullable|integer',
            'price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('bikes', 'public');
        }

        Bike::create($data);

        return redirect()->route('admin.bikes.index')->with('success', 'Bike created.');
    }

    public function show(Bike $bike)
    {
        return view('admin.bikes.show', compact('bike'));
    }

    public function edit(Bike $bike)
    {
        return view('admin.bikes.edit', compact('bike'));
    }

    public function update(Request $request, Bike $bike)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:100',
            'year' => 'nullable|integer',
            'price' => 'nullable|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if (!empty($bike->image_path)) {
                Storage::disk('public')->delete($bike->image_path);
            }
            $data['image_path'] = $request->file('image')->store('bikes', 'public');
        }

        $bike->update($data);

        return redirect()->route('admin.bikes.index')->with('success', 'Bike updated.');
    }

    public function destroy(Bike $bike)
    {
        if (!empty($bike->image_path)) {
            Storage::disk('public')->delete($bike->image_path);
        }

        $bike->delete();

        return redirect()->route('admin.bikes.index')->with('success', 'Bike deleted.');
    }
}