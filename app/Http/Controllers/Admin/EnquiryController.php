<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EnquiryController extends Controller
{
    /**
     * Display all enquiries with search and filters.
     */
    public function index(Request $request): View
    {
        $query = Enquiry::query();

        // Search by patient name, phone, email or subject.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        // Filter by enquiry status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date.
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $enquiries = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $statistics = [
            'total' => Enquiry::count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'in_progress' => Enquiry::where('status', 'in_progress')->count(),
            'resolved' => Enquiry::whereIn('status', ['resolved', 'closed'])->count(),
        ];

        return view('admin.enquiries.index', compact(
            'enquiries',
            'statistics'
        ));
    }

    /**
     * Display a single enquiry.
     */
    public function show(Enquiry $enquiry): View
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    /**
     * Update enquiry status and internal admin notes.
     */
    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['new', 'in_progress', 'resolved', 'closed']),
            ],
            'admin_notes' => [
                'nullable',
                'string',
                'max:3000',
            ],
        ]);

        $enquiry->update($validated);

        return redirect()
            ->route('admin.enquiries.show', $enquiry)
            ->with('success', 'Enquiry updated successfully.');
    }


    /**
     * Delete an enquiry.
     */
    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('success', 'Enquiry deleted successfully.');
    }

}