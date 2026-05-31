<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodController extends Controller
{
    // 1. Ipakita ang lahat ng pagkain na naka-group ayon sa kategorya
    public function index()
    {
       
        $categories = FoodItem::all()->groupBy('category');
        
        return view('food', compact('categories'));
    }

    // 2. Mag-save ng bagong pagkain
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'serving_time' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('food_images', 'public');
            $data['image'] = $path;
        }

        FoodItem::create($data);
        return back()->with('success', 'Food added successfully!');
    }

    // 3. I-update ang pagkain
    public function update(Request $request, $id)
    {
        $food = FoodItem::findOrFail($id);
        
        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            if ($food->image) {
                Storage::disk('public')->delete($food->image);
            }
            $path = $request->file('image')->store('food_images', 'public');
            $data['image'] = $path;
        }

        $food->update($data);
        return back()->with('success', 'Food updated successfully!');
    }

    // 4. I-delete ang pagkain
    public function destroy($id)
    {
        $food = FoodItem::findOrFail($id);
        if ($food->image) {
            Storage::disk('public')->delete($food->image);
        }
        $food->delete();
        return back()->with('success', 'Food deleted successfully!');
    }

    
}