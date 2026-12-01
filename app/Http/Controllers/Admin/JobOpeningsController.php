<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobOpening;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Verified job vacancies shown on the public Opportunities and destination pages. */
class JobOpeningsController extends Controller
{
    public function index(Request $r)
    {
        $jobs = JobOpening::latest()
            ->when($r->destination, fn ($q) => $q->where('destination', $r->destination))
            ->when($r->search, fn ($q) => $q->where(fn ($w) => $w->where('title', 'like', '%'.$r->search.'%')->orWhere('employer', 'like', '%'.$r->search.'%')))
            ->paginate(25)
            ->withQueryString();

        return view(adminTheme().'jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view(adminTheme().'jobs.form', ['job' => new JobOpening(['is_published' => true])]);
    }

    public function store(Request $r)
    {
        $job = JobOpening::create($this->validated($r));

        return redirect()->route('admin.jobs')->with('success', '"'.$job->title.'" created');
    }

    public function edit(JobOpening $job)
    {
        return view(adminTheme().'jobs.form', compact('job'));
    }

    public function update(Request $r, JobOpening $job)
    {
        $job->update($this->validated($r));

        return redirect()->route('admin.jobs')->with('success', '"'.$job->title.'" updated');
    }

    public function destroy(JobOpening $job)
    {
        $job->delete();

        return redirect()->route('admin.jobs')->with('success', 'Job opening deleted');
    }

    private function validated(Request $r): array
    {
        $destinations = collect(config('united.destinations'))->pluck('name')->all();

        $data = $r->validate([
            'title'             => 'required|string|max:150',
            'destination'       => ['required', 'string', 'max:120', Rule::in($destinations)],
            'city'              => 'nullable|string|max:120',
            'employer'          => 'required|string|max:150',
            'category'          => 'nullable|string|max:120',
            'salary'            => 'required|string|max:150',
            'working_hours'     => 'nullable|string|max:150',
            'contract_duration' => 'nullable|string|max:150',
            'accommodation'     => 'nullable|string|max:200',
            'experience'        => 'nullable|string|max:200',
            'vacancies'         => 'nullable|integer|min:1|max:10000',
            'deadline'          => 'nullable|date',
            'description'       => 'nullable|string|max:5000',
        ]);
        $data['is_published'] = $r->boolean('is_published');

        return $data;
    }
}
