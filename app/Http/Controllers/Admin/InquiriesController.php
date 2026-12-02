<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\InquiryUpdate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin list of website inquiries (consultation, assessment, quotes, contact). */
class InquiriesController extends Controller
{
    public function index(Request $r)
    {
        $inquiries = Inquiry::latest()
            ->when($r->type, fn ($q) => $q->where('type', $r->type))
            ->when($r->status, fn ($q) => $q->where('status', $r->status))
            ->when($r->search, function ($q) use ($r) {
                $s = '%'.$r->search.'%';
                $q->where(fn ($w) => $w->where('reference', 'like', $s)
                    ->orWhere('name', 'like', $s)
                    ->orWhere('phone', 'like', $s)
                    ->orWhere('email', 'like', $s));
            })
            ->paginate(25)
            ->withQueryString();

        $counts = Inquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view(adminTheme().'inquiries.index', compact('inquiries', 'counts'));
    }

    public function show(Inquiry $inquiry)
    {
        $inquiry->load('updates');

        return view(adminTheme().'inquiries.show', compact('inquiry'));
    }

    public function update(Request $r, Inquiry $inquiry)
    {
        $data = $r->validate([
            'status'         => ['required', Rule::in(array_keys(config('united.inquiry_statuses')))],
            'client_message' => 'nullable|string|max:1000',
            'admin_note'     => 'nullable|string|max:2000',
        ]);
        $message = trim((string) ($data['client_message'] ?? ''));
        $statusChanged = $inquiry->status !== $data['status'];

        $inquiry->update(['status' => $data['status'], 'admin_note' => $data['admin_note'] ?? null]);

        // A status change or a message for the client becomes a timeline entry on the Track page.
        if ($statusChanged || $message !== '') {
            $inquiry->updates()->create([
                'status'  => $data['status'],
                'message' => $message ?: null,
                'user_id' => auth()->id(),
            ]);
            $inquiry->touch();
        }

        return back()->with('success', 'Inquiry '.$inquiry->reference.' updated.');
    }

    public function destroyUpdate(Inquiry $inquiry, InquiryUpdate $update)
    {
        abort_unless($update->inquiry_id === $inquiry->id, 404);
        $update->delete();

        return back()->with('success', 'Update removed from the client timeline.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries')->with('success', 'Inquiry deleted.');
    }
}
