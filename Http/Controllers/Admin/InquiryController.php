<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Inquiry::query();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->priority) {
            $query->where('priority', $request->priority);
        }

        if ($request->service_type) {
            $query->where('service_type', $request->service_type);
        }

        $inquiries = $query->latest()->paginate(20);
        $users = User::where('role', 'admin')->get();

        return view('admin.inquiries.index', compact('inquiries', 'users'));
    }

    public function show(Inquiry $inquiry)
    {
        $users = User::where('role', 'admin')->get();
        return view('admin.inquiries.show', compact('inquiry', 'users'));
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,in_progress,closed',
            'priority' => 'required|in:hot,medium,cold',
            'admin_notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $inquiry->update($validated);

        return redirect()->route('admin.inquiries.show', $inquiry)
            ->with('success', 'Inquiry updated successfully.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('success', 'Inquiry deleted successfully.');
    }
}

