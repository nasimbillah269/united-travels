{{--
    Inquiry form, saved to the `inquiries` table.
    @param string $type   key of config('united.inquiry_types')
    @param string $title, ?string $subtitle
    @param ?string $service      preset service (hidden when $lockService)
    @param ?string $destination  preset destination
    @param bool $lockService
    @param string $submit  button label
--}}
@php($ut = config('united'))
@php($type = $type ?? 'consultation')
@php($service = old('service', $service ?? null))
@php($destination = old('destination', $destination ?? request('destination')))
@php($category = old('category', request('category')))
@php($lockService = $lockService ?? false)
@php($fieldError = fn ($name) => $errors->has($name) ? 'is-invalid' : '')

<div class="ut-form-card" id="inquiry-form">
    <div class="ut-form-card__head">
        <h3>{{$title ?? 'Request a Consultation'}}</h3>
        @if(!empty($subtitle))<p>{{$subtitle}}</p>@endif
    </div>

    @if(session('inquiry_success'))
    <div class="ut-alert ut-alert--success" role="status">
        <i class="fas fa-check-circle"></i>
        <div>
            <strong>Thank you — your request has been received.</strong>
            Our team will contact you shortly. Keep your reference number to track progress:
            <div><span class="ut-ref">{{session('inquiry_success')}}</span></div>
            <a class="ut-link mt-2" href="{{route('ut.track', ['reference' => session('inquiry_success')])}}">Track this request <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
    @endif

    @if($errors->any())
    <div class="ut-alert ut-alert--error" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        <div><strong>Please check the highlighted fields.</strong>{{$errors->first()}}</div>
    </div>
    @endif

    <form action="{{route('ut.inquiry')}}" method="post" data-ut-form novalidate>
        @csrf
        <input type="hidden" name="type" value="{{$type}}" />
        @php($jobTitle = old('details.job', request('job')))
        @if($jobTitle)
        <input type="hidden" name="details[job]" value="{{\Illuminate\Support\Str::limit($jobTitle, 190, '')}}" />
        <div class="ut-note mb-4"><i class="fas fa-briefcase"></i><span>Applying for: <strong>{{$jobTitle}}</strong>@if($destination) — {{$destination}}@endif</span></div>
        @endif
        <div class="ut-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" /></label></div>

        <div class="row">
            <div class="col-md-6 ut-field">
                <label for="f-name">Full Name <span class="req">*</span></label>
                <input id="f-name" type="text" name="name" value="{{old('name')}}" class="ut-input {{$fieldError('name')}}" autocomplete="name" required maxlength="120" />
                @error('name')<p class="ut-error">{{$message}}</p>@enderror
            </div>
            <div class="col-md-6 ut-field">
                <label for="f-phone">Mobile / WhatsApp Number <span class="req">*</span></label>
                <input id="f-phone" type="tel" name="phone" value="{{old('phone')}}" class="ut-input {{$fieldError('phone')}}" autocomplete="tel" placeholder="+880 1XXX XXXXXX" required maxlength="30" />
                @error('phone')<p class="ut-error">{{$message}}</p>@enderror
            </div>

            @if($type === 'assessment')
                <div class="col-md-4 ut-field">
                    <label for="f-age">Age <span class="req">*</span></label>
                    <input id="f-age" type="number" name="age" min="16" max="80" value="{{old('age')}}" class="ut-input {{$fieldError('age')}}" required />
                    @error('age')<p class="ut-error">{{$message}}</p>@enderror
                </div>
                <div class="col-md-8 ut-field">
                    <label for="f-qual">Educational Qualification <span class="req">*</span></label>
                    <select id="f-qual" name="qualification" class="ut-input {{$fieldError('qualification')}}" required>
                        <option value="">Select qualification</option>
                        @foreach($ut['qualifications'] as $q)<option @selected(old('qualification') == $q)>{{$q}}</option>@endforeach
                    </select>
                    @error('qualification')<p class="ut-error">{{$message}}</p>@enderror
                </div>
                <div class="col-md-6 ut-field">
                    <label for="f-exp">Professional Experience <span class="req">*</span></label>
                    <select id="f-exp" name="experience" class="ut-input {{$fieldError('experience')}}" required>
                        <option value="">Select experience</option>
                        @foreach($ut['experience'] as $x)<option @selected(old('experience') == $x)>{{$x}}</option>@endforeach
                    </select>
                    @error('experience')<p class="ut-error">{{$message}}</p>@enderror
                </div>
                <div class="col-md-6 ut-field">
                    <label for="f-cat">Preferred Employment Category <span class="req">*</span></label>
                    <select id="f-cat" name="category" class="ut-input {{$fieldError('category')}}" required>
                        <option value="">Select category</option>
                        @foreach($ut['categories'] as $c)<option @selected($category == $c['name'])>{{$c['name']}}</option>@endforeach
                    </select>
                    @error('category')<p class="ut-error">{{$message}}</p>@enderror
                </div>
                <div class="col-12 ut-field">
                    <label for="f-dest">Preferred Destination <span class="req">*</span></label>
                    <select id="f-dest" name="destination" class="ut-input {{$fieldError('destination')}}" required>
                        <option value="">Select destination</option>
                        @foreach($ut['destinations'] as $d)<option @selected($destination == $d['name'])>{{$d['name']}}</option>@endforeach
                        <option @selected($destination == 'Open to suggestions')>Open to suggestions</option>
                    </select>
                    @error('destination')<p class="ut-error">{{$message}}</p>@enderror
                </div>
                <input type="hidden" name="service" value="Work Permit & Employment Visa" />

            @elseif($type === 'ticket')
                <div class="col-md-6 ut-field">
                    <label for="f-trip">Trip Type</label>
                    <select id="f-trip" name="details[trip_type]" class="ut-input">
                        @foreach(['Domestic — One way', 'Domestic — Return', 'International — One way', 'International — Return', 'Multi-city'] as $o)<option @selected(old('details.trip_type') == $o)>{{$o}}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 ut-field">
                    <label for="f-class">Travel Class</label>
                    <select id="f-class" name="details[travel_class]" class="ut-input">
                        @foreach(['Economy', 'Premium Economy', 'Business', 'First'] as $o)<option @selected(old('details.travel_class') == $o)>{{$o}}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-6 ut-field">
                    <label for="f-from">Origin <span class="req">*</span></label>
                    <input id="f-from" type="text" name="details[origin]" value="{{old('details.origin', 'Dhaka')}}" class="ut-input" required />
                </div>
                <div class="col-md-6 ut-field">
                    <label for="f-to">Destination <span class="req">*</span></label>
                    <input id="f-to" type="text" name="destination" value="{{$destination}}" class="ut-input {{$fieldError('destination')}}" required />
                </div>
                <div class="col-md-4 ut-field">
                    <label for="f-dep">Departure Date</label>
                    <input id="f-dep" type="date" name="details[departure_date]" value="{{old('details.departure_date')}}" min="{{date('Y-m-d')}}" class="ut-input" />
                </div>
                <div class="col-md-4 ut-field">
                    <label for="f-ret">Return Date</label>
                    <input id="f-ret" type="date" name="details[return_date]" value="{{old('details.return_date')}}" min="{{date('Y-m-d')}}" class="ut-input" />
                </div>
                <div class="col-md-4 ut-field">
                    <label for="f-pax">Passengers</label>
                    <input id="f-pax" type="number" name="details[passengers]" min="1" max="50" value="{{old('details.passengers', 1)}}" class="ut-input" />
                </div>
                <input type="hidden" name="service" value="Air Ticketing" />

            @elseif(in_array($type, ['umrah', 'holiday']))
                <div class="col-md-6 ut-field">
                    <label for="f-pkg">{{$type === 'umrah' ? 'Service' : 'Tour Type'}}</label>
                    <select id="f-pkg" name="details[package]" class="ut-input">
                        @foreach($type === 'umrah'
                            ? ['Umrah Visa Assistance', 'Umrah Package — Essential', 'Umrah Package — Premium', 'Umrah Package — Family', 'Umrah Package — Executive', 'Hajj Assistance']
                            : ['International Tour', 'Domestic Tour (Bangladesh)', 'Honeymoon', 'Family Holiday', 'Group / Corporate Tour'] as $o)
                        <option @selected(old('details.package', $package ?? null) == $o)>{{$o}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 ut-field">
                    <label for="f-dest2">{{$type === 'umrah' ? 'Preferred Departure Month' : 'Destination'}}</label>
                    <input id="f-dest2" type="text" name="destination" value="{{$destination}}" class="ut-input" />
                </div>
                <div class="col-md-4 ut-field">
                    <label for="f-date">Travel Date</label>
                    <input id="f-date" type="date" name="details[travel_date]" value="{{old('details.travel_date')}}" min="{{date('Y-m-d')}}" class="ut-input" />
                </div>
                <div class="col-md-4 ut-field">
                    <label for="f-trav">Travellers</label>
                    <input id="f-trav" type="number" name="details[travellers]" min="1" max="100" value="{{old('details.travellers', 1)}}" class="ut-input" />
                </div>
                <div class="col-md-4 ut-field">
                    <label for="f-bud">Budget (optional)</label>
                    <input id="f-bud" type="text" name="details[budget]" value="{{old('details.budget')}}" class="ut-input" />
                </div>
                <input type="hidden" name="service" value="{{$type === 'umrah' ? 'Hajj & Umrah' : 'Holiday Package'}}" />

            @else
                <div class="col-md-6 ut-field">
                    <label for="f-email">Email (optional)</label>
                    <input id="f-email" type="email" name="email" value="{{old('email')}}" class="ut-input {{$fieldError('email')}}" autocomplete="email" maxlength="120" />
                    @error('email')<p class="ut-error">{{$message}}</p>@enderror
                </div>
                @if($lockService)
                    <input type="hidden" name="service" value="{{$service}}" />
                    <div class="col-md-6 ut-field">
                        <label for="f-dest3">Destination Country</label>
                        <input id="f-dest3" type="text" name="destination" value="{{$destination}}" class="ut-input" />
                    </div>
                @else
                    <div class="col-md-6 ut-field">
                        <label for="f-svc">Preferred Service <span class="req">*</span></label>
                        <select id="f-svc" name="service" class="ut-input {{$fieldError('service')}}">
                            @foreach($ut['service_options'] as $o)<option @selected($service == $o)>{{$o}}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-12 ut-field">
                        <label for="f-dest4">Preferred Destination</label>
                        <input id="f-dest4" type="text" name="destination" value="{{$destination}}" list="ut-dest-list" class="ut-input" />
                        <datalist id="ut-dest-list">@foreach($ut['destinations'] as $d)<option value="{{$d['name']}}">@endforeach</datalist>
                    </div>
                @endif
                @if($type === 'visa')
                <div class="col-md-6 ut-field">
                    <label for="f-tdate">Intended Travel Date</label>
                    <input id="f-tdate" type="date" name="details[travel_date]" value="{{old('details.travel_date')}}" min="{{date('Y-m-d')}}" class="ut-input" />
                </div>
                <div class="col-md-6 ut-field">
                    <label for="f-ppl">Number of Applicants</label>
                    <input id="f-ppl" type="number" name="details[applicants]" min="1" max="50" value="{{old('details.applicants', 1)}}" class="ut-input" />
                </div>
                @endif
            @endif

            <div class="col-12 ut-field">
                <label for="f-msg">{{$type === 'assessment' ? 'Anything else we should know? (optional)' : 'Message (optional)'}}</label>
                <textarea id="f-msg" name="message" class="ut-input" maxlength="2000" rows="4">{{old('message')}}</textarea>
            </div>
        </div>

        <label class="ut-agree">
            <input type="checkbox" name="agree" value="1" @checked(old('agree')) required />
            <span>I understand that a {{$type === 'assessment' ? 'preliminary assessment' : 'consultation'}} does not guarantee eligibility, employment or visa approval, and I agree that United Travels may contact me about this request.</span>
        </label>
        @error('agree')<p class="ut-error" style="margin-top:-14px;margin-bottom:16px">{{$message}}</p>@enderror

        <button type="submit" class="ut-btn ut-btn--primary ut-btn--block">{{$submit ?? 'Submit Request'}} <i class="fas fa-paper-plane"></i></button>
    </form>
</div>
