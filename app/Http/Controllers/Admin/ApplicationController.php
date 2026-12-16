<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::latest()->get();

        return view('admin.applications.index', compact('applications'));
    }

    public function create()
    {
        return view('admin.applications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'developer' => 'required|string|max:150',
            'version' => 'required|string|max:50',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['image'] = $request->file('image')
            ->store('applications', 'public');

        Application::create($validated);

        return redirect()->route('admin.applications.index')
            ->with('success', 'Aplikasi berhasil ditambahkan.');
    }

    public function edit(Application $application)
    {
        return view('admin.applications.edit', compact('application'));
    }

    public function update(Request $request, Application $application)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'developer' => 'required|string|max:150',
            'version' => 'required|string|max:50',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($application->image) {
                Storage::disk('public')->delete($application->image);
            }

            $validated['image'] = $request->file('image')
                ->store('applications', 'public');
        }

        $application->update($validated);

        return redirect()->route('admin.applications.index')
            ->with('success', 'Data aplikasi berhasil diperbarui.');
    }

    public function destroy(Application $application)
    {
        if ($application->image) {
            Storage::disk('public')->delete($application->image);
        }

        $application->delete();

        return redirect()->route('admin.applications.index')
            ->with('success', 'Data aplikasi berhasil dihapus.');
    }
}
