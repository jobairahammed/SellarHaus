<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Home;
use Illuminate\Support\Facades\Storage;

class AdminHomeImageController extends Controller
{
    public function index()
    {
        $images = Home::all();
        return view('admin.homes.index', compact('images'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'display_images' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $path = $request->file('display_images')->store('home_images', 'public');

        Home::create([
            'display_images' => basename($path)
        ]);

        return back()->with('status', '✅ Image uploaded!');
    }

    public function destroy($id)
    {
        $image = Home::findOrFail($id);

        // Delete from storage
        Storage::disk('public')->delete('home_images/' . $image->display_images);

        // Delete from DB
        $image->delete();

        return back()->with('status', '🗑 Image deleted.');
    }
}
