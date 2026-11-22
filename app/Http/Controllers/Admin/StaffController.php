<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    // Display all staff members.
    public function index()
    {
        $staff = Staff::all();

        return view('admin.staff.index', compact('staff'));
    }

    // Show the form for adding a staff member.
    public function create()
    {
        return view('admin.staff.create');
    }

    // Save a new staff member.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:staff,email',
            'phone' => 'nullable|string|max:30',
            'photo' => 'nullable|image|max:2048',
            'bio' => 'nullable|string|max:2000',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('staff', 'public');
        }

        Staff::create($validated);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member added successfully.');
    }

    // Show the form for editing a staff member.
    public function edit(Staff $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    // Update an existing staff member.
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'department' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:staff,email,' . $staff->id,
            'phone' => 'nullable|string|max:30',
            'photo' => 'nullable|image|max:2048',
            'bio' => 'nullable|string|max:2000',
        ]);

        if ($request->hasFile('photo')) {
            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('staff', 'public');
        }

        $staff->update($validated);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    // Delete a staff member and their photo.
    public function destroy(Staff $staff)
    {
        if ($staff->photo) {
            Storage::disk('public')->delete($staff->photo);
        }

        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}
