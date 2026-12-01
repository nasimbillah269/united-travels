<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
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
        return view(adminTheme().'inquiries.show', compact('inquiry'));
    }

    public function update(Request $r, Inquiry $inquiry)
    {
        $data = $r->validate([
            'status'     => ['required', Rule::in(array_keys(config('united.inquiry_statuses')))],
            'admin_note' => 'nullable|string|max:2000',
        ]);
        $inquiry->update($data);

        return back()->with('success', 'Inquiry '.$inquiry->reference.' updated.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries')->with('success', 'Inquiry deleted.');
    }
}
