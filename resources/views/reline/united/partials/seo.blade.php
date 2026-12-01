{{-- @param string $title, string $description --}}
<meta name="description" content="{{$description}}" />
<meta name="keywords" content="{{config('united.seo.keywords')}}" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="United Travels" />
<meta property="og:title" content="{{$title}}" />
<meta property="og:description" content="{{$description}}" />
<meta property="og:image" content="{{asset(config('united.brand.logo'))}}" />
<meta property="og:url" content="{{url()->current()}}" />
<link rel="canonical" href="{{url()->current()}}" />
