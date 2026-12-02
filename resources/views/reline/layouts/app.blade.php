@php($ut = config('united'))
{{-- United Travels pages need only Bootstrap, AOS, Font Awesome and united.css/js; the old template assets load only on legacy pages (blog, gallery, account). --}}
@php($legacy = !request()->routeIs('index', 'ut.*'))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{csrf_token()}}" />
    <meta name="theme-color" content="#06294D" />
    @hasSection('title')
        @yield('title')
    @else
        <title>{{$ut['seo']['title']}}</title>
    @endif
    <link rel="icon" type="image/jpeg" href="{{asset($ut['brand']['logo'])}}" />
    <link rel="apple-touch-icon" href="{{asset($ut['brand']['logo'])}}" />
    @hasSection('SEO')
        @yield('SEO')
    @else
        <meta name="description" content="{{$ut['seo']['description']}}" />
        <meta name="keywords" content="{{$ut['seo']['keywords']}}" />
        <meta property="og:title" content="{{$ut['seo']['title']}}" />
        <meta property="og:description" content="{{$ut['seo']['description']}}" />
        <meta property="og:image" content="{{asset($ut['brand']['logo'])}}" />
        <meta property="og:url" content="{{url()->current()}}" />
        <link rel="canonical" href="{{url()->current()}}" />
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/bootstrap/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/aos/css/aos.css')}}" />
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/fontawesome/css/all.min.css')}}" />
    @if($legacy)
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/jquery-ui/jquery-ui.css')}}" />
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/jarallax/jarallax.css')}}" />
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.css')}}" />
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/visanet-icons/style.css')}}" />
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/owl-carousel/css/owl.carousel.min.css')}}" />
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/vendors/owl-carousel/css/owl.theme.default.min.css')}}" />
    {{-- Legacy template styles: still used by blog, gallery and account pages --}}
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/css/visanet.css')}}" />
    @endif
    <link rel="stylesheet" href="{{asset(assetLink().'/assets/css/united.css')}}?v={{filemtime(public_path(assetLink().'/assets/css/united.css'))}}" />
    <style>
        .page-content img { max-width: 100%; height: auto; }
        .visanet-pagination { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; list-style: none; padding: 0; margin: 40px 0 0; }
        .visanet-pagination li a, .visanet-pagination li span { display: inline-flex; align-items: center; justify-content: center; min-width: 46px; height: 46px; padding: 0 12px; border-radius: 50%; background: var(--ut-ice); color: var(--ut-navy); font-weight: 700; }
        .visanet-pagination li.active span, .visanet-pagination li a:hover { background: var(--ut-green); color: #fff; }
        .visanet-pagination li.disabled span { opacity: .5; }
        .form-error { color: #C23A3A; font-size: 13px; margin: 4px 0 0; }
    </style>
    <noscript><style>.ut-preloader{display:none}.ut-skel>img,.ut-skel>iframe{opacity:1!important}.ut-skel::before{display:none}</style></noscript>
    @stack('css')
</head>

<body class="ut-body">
    <a class="ut-sr" href="#main">Skip to content</a>
    <div class="ut-progress" aria-hidden="true"></div>

    <div class="ut-preloader" aria-hidden="true">
        <div class="ut-preloader__logo"><img src="{{asset($ut['brand']['logo'])}}" alt="" /></div>
    </div>

    <div class="page-wrapper">
        @include(welcomeTheme().'layouts.header')

        <main id="main">
            @yield('contents')
        </main>

        @include(welcomeTheme().'layouts.footer')
    </div>

    <div class="ut-float">
        <button type="button" class="ut-float__btn ut-float__btn--top" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>
        @if(preg_replace('/\D+/', '', $ut['contact']['whatsapp'] ?? ''))
        <a class="ut-float__btn ut-float__btn--wa" href="https://wa.me/{{preg_replace('/\D+/', '', $ut['contact']['whatsapp'])}}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
            <i class="fab fa-whatsapp"></i>
            <span class="ut-float__label">Chat on WhatsApp</span>
        </a>
        @endif
    </div>

    @if($legacy)
    <script src="{{asset(assetLink().'/assets/vendors/jquery/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/jarallax/jarallax.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/jquery-ui/jquery-ui.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/jquery-appear/jquery.appear.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/jquery-magnific-popup/jquery.magnific-popup.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/jquery-validate/jquery.validate.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/owl-carousel/js/owl.carousel.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/aos/js/aos.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/imagesloaded/imagesloaded.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/isotope/isotope.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/gsap/gsap.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/gsap/scrolltrigger.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/gsap/splittext.min.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/vendors/gsap/visanet-split.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/js/visanet.js')}}"></script>
    <script src="{{asset(assetLink().'/assets/js/united.js')}}?v={{filemtime(public_path(assetLink().'/assets/js/united.js'))}}"></script>
    @else
    {{-- Deferred: the page renders first, scripts run before DOMContentLoaded in this order. --}}
    <script defer src="{{asset(assetLink().'/assets/vendors/jquery/jquery-3.7.1.min.js')}}"></script>
    <script defer src="{{asset(assetLink().'/assets/vendors/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script defer src="{{asset(assetLink().'/assets/vendors/aos/js/aos.js')}}"></script>
    <script defer src="{{asset(assetLink().'/assets/js/united.js')}}?v={{filemtime(public_path(assetLink().'/assets/js/united.js'))}}"></script>
    @endif

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        // Division → district → city selects used by the registration page.
        $("#division").on("change", function () {
            var id = $(this).val();
            if (id == '') {
                $('#district').empty().append('<option value="">No District</option>');
                $('#city').empty().append('<option value="">No City</option>');
            }
            $.get('{{url('geo/filter')}}/' + id, function (data) {
                $('#district').empty().append(data.geoData);
                $('#city').empty().append('<option value="">No City</option>');
            });
        });
        $("#district").on("change", function () {
            var id = $(this).val();
            if (id == '') {
                $('#city').empty().append('<option value="">No City</option>');
            }
            $.get('{{url('geo/filter')}}/' + id, function (data) {
                $('#city').empty().append(data.geoData);
            });
        });
    });
    </script>
    @stack('js')
</body>
</html>
