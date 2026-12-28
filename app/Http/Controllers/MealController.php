<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Category;
use Illuminate\Http\Request;

class MealController extends Controller
{
    // Display all meals
    public function index()
    {
        $meals = Meal::with('category')->get();

        return view('meals.index', compact('meals'));
    }

    // Show add meal form
    public function create()
    {
        $categories = Category::all();

        return view('meals.create', compact('categories'));
    }

    // Save new meal
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('meals', 'public');
        }

        Meal::create($validated);

        return redirect()->route('meals.index')
            ->with('success', 'Meal added successfully');
    }

    // Show edit meal form
    public function edit(Meal $meal)
    {
        $categories = Category::all();

        return view('meals.edit', compact('meal', 'categories'));
    }

    // Update meal
    public function update(Request $request, Meal $meal)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('meals', 'public');
        }

        $meal->update($validated);

        return redirect()->route('meals.index')
            ->with('success', 'Meal updated successfully');
    }

    // Delete meal
    public function destroy(Meal $meal)
    {
        $meal->delete();

        return redirect()->route('meals.index')
            ->with('success', 'Meal deleted successfully');
    }
}
