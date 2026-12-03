<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Http\Requests\StaffRequest;
use Illuminate\Support\Facades\Storage;

class AdminStaffController extends Controller
{
    // Display all staff members
    public function index()
    {
        return view('portal.admin.staff', [
            'staff' => Staff::all()
        ]);
    }

    // Add a new staff member
    public function store(StaffRequest $request)
    {
        $data = $request->validated();

        $data['photo'] = $request->file('photo')
            ->store('staff', 'public');

        try {
            Staff::create($data);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($data['photo']);
            throw $e;
        }

        return back()->with('status', 'Staff added successfully.');
    }

    // Open the edit staff page
    public function edit(Staff $staff)
    {
        return view('portal.admin.staff-edit', [
            'staff' => $staff
        ]);
    }

    // Update an existing staff member
    public function update(StaffRequest $request, Staff $staff)
    {
        $data = $request->validated();
        $oldPhoto = $staff->photo;
        $newPhoto = null;

        // Replace the photo only if a new one is uploaded
        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')
                ->store('staff', 'public');

            $data['photo'] = $newPhoto;
        } else {
            unset($data['photo']);
        }

        try {
            $staff->update($data);
        } catch (\Throwable $e) {
            if ($newPhoto) {
                Storage::disk('public')->delete($newPhoto);
            }

            throw $e;
        }

        // Remove the old photo after a successful update
        if ($newPhoto && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect('/admin/staff')
            ->with('status', 'Staff updated successfully.');
    }

    // Delete a staff member and their photo
    public function destroy(Staff $staff)
    {
        $photo = $staff->photo;

        $staff->delete();

        Storage::disk('public')->delete($photo);

        return back()->with('status', 'Staff deleted successfully.');
    }
}

