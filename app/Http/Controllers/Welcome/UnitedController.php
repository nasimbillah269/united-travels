<?php

namespace App\Http\Controllers\Welcome;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\JobOpening;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

/**
 * Public pages of the United Travels website and the inquiry form handler.
 * Page copy lives in config/united.php.
 */
class UnitedController extends Controller
{
    private function view(string $name, array $data = [])
    {
        return view(welcomeTheme().'united.'.$name, $data);
    }

    public function about()
    {
        return $this->view('about');
    }

    public function workPermit(?string $region = null)
    {
        if ($region && ! array_key_exists($region, config('united.regions'))) {
            abort(404);
        }

        return $this->view('workPermit', ['activeRegion' => $region]);
    }

    public function country(string $slug)
    {
        $country = config('united.destinations.'.$slug);
        abort_unless($country, 404);

        $jobs = JobOpening::open()->where('destination', $country['name'])->orderByRaw('deadline IS NULL, deadline')->latest()->get();

        return $this->view('country', ['slug' => $slug, 'country' => $country, 'jobs' => $jobs]);
    }

    public function globalCareers()
    {
        return $this->view('globalCareers');
    }

    public function opportunities(Request $r)
    {
        $jobs = JobOpening::open()
            ->when($r->destination, fn ($q) => $q->where('destination', $r->destination))
            ->orderByRaw('deadline IS NULL, deadline')
            ->latest()
            ->get();

        return $this->view('opportunities', compact('jobs'));
    }

    public function visaServices()
    {
        return $this->view('visaServices');
    }

    public function visa(string $slug)
    {
        $visa = config('united.visas.'.$slug);
        abort_unless($visa, 404);

        return $this->view('visa', ['slug' => $slug, 'visa' => $visa]);
    }

    public function airTicketing()
    {
        return $this->view('airTicketing');
    }

    public function hajjUmrah()
    {
        return $this->view('hajjUmrah');
    }

    public function holidays()
    {
        return $this->view('holidays');
    }

    public function successStories()
    {
        return $this->view('successStories');
    }

    public function faq()
    {
        return $this->view('faq');
    }

    public function contact()
    {
        return $this->view('contact');
    }

    public function apply()
    {
        return $this->view('apply');
    }

    public function legal(string $slug)
    {
        abort_unless(in_array($slug, ['refund-policy', 'legal-disclaimer'], true), 404);

        return $this->view('legal', ['slug' => $slug]);
    }

    public function track(Request $r)
    {
        $inquiry = null;
        $searched = false;

        // The confirmation link pre-fills only the reference; search once both are given.
        if ($r->filled('reference') && $r->filled('phone')) {
            $r->validate([
                'reference' => 'string|max:20',
                'phone'     => 'string|max:30',
            ]);
            $searched = true;
            $inquiry = Inquiry::where('reference', strtoupper(trim($r->reference)))->first();

            // Both values must match, so a reference alone reveals nothing.
            if ($inquiry && Inquiry::normalisePhone($inquiry->phone) !== Inquiry::normalisePhone($r->phone)) {
                $inquiry = null;
            }
        }

        return $this->view('track', compact('inquiry', 'searched'));
    }

    public function inquiry(Request $r)
    {
        $types = array_keys(config('united.inquiry_types'));

        $data = $r->validate([
            'type'          => ['required', Rule::in($types)],
            'name'          => 'required|string|max:120',
            'phone'         => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'email'         => 'nullable|email|max:120',
            'service'       => 'nullable|string|max:120',
            'destination'   => 'nullable|required_if:type,assessment,ticket|string|max:120',
            'category'      => 'nullable|required_if:type,assessment|string|max:120',
            'age'           => 'nullable|required_if:type,assessment|integer|min:16|max:80',
            'qualification' => 'nullable|required_if:type,assessment|string|max:120',
            'experience'    => 'nullable|required_if:type,assessment|string|max:120',
            'message'       => 'nullable|string|max:2000',
            'details'       => 'nullable|array|max:12',
            'details.*'     => 'nullable|string|max:200',
            'website'       => 'prohibited', // honeypot
            'agree'         => 'accepted',
        ], [
            'phone.regex'     => 'Please enter a valid mobile / WhatsApp number.',
            'required_if'     => 'Please complete this field.',
            'agree.accepted'  => 'Please confirm that you have read the disclaimer.',
            'website.prohibited' => 'Your request could not be submitted.',
        ]);

        unset($data['website'], $data['agree']);
        $data['details'] = array_filter($data['details'] ?? [], fn ($v) => $v !== null && $v !== '') ?: null;
        $data['ip'] = $r->ip();
        $data['reference'] = 'TMP-'.uniqid();

        $inquiry = Inquiry::create($data);
        $inquiry->update(['reference' => Inquiry::makeReference($inquiry->id)]);

        $this->notifyTeam($inquiry);

        return back()
            ->with('inquiry_success', $inquiry->reference)
            ->withFragment('inquiry-form');
    }

    private function notifyTeam(Inquiry $inquiry): void
    {
        $general = general();
        if (! $general->mail_status || ! $general->mail_from_address) {
            return;
        }

        try {
            sendMail(
                $general->mail_from_address,
                $general->mail_from_name,
                'New '.$inquiry->typeLabel().' — '.$inquiry->reference,
                ['inquiry' => $inquiry],
                'mails.InquiryMail'
            );
        } catch (\Throwable $e) {
            // The inquiry is already saved; a mail failure must not lose it.
            Log::warning('Inquiry mail failed: '.$e->getMessage());
        }
    }
}
