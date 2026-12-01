<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    
    <url>
        <loc>{{ route('index') }}</loc>
        <lastmod>{{ Carbon\Carbon::now()->toAtomString() }}</lastmod>
        <priority>1.00</priority>
    </url>
    
    {{-- United Travels pages --}}
    @php($utUrls = array_merge(
        [route('ut.workPermit'), route('ut.careers'), route('ut.about'), route('ut.visas'), route('ut.ticketing'), route('ut.umrah'), route('ut.holidays'), route('ut.stories'), route('ut.faq'), route('ut.contact'), route('ut.apply'), route('ut.opportunities'), route('ut.refund'), route('ut.disclaimer')],
        array_map(fn ($s) => route('ut.country', $s), array_keys(config('united.destinations'))),
        array_map(fn ($s) => route('ut.region', $s), array_keys(config('united.regions'))),
        array_map(fn ($s) => route('ut.visa', $s), array_keys(config('united.visas')))
    ))
    @foreach ($utUrls as $loc)
        <url>
            <loc>{{ $loc }}</loc>
            <lastmod>{{ Carbon\Carbon::now()->startOfMonth()->toAtomString() }}</lastmod>
            <priority>{{ str_contains($loc, 'work-permit') || str_contains($loc, 'global-careers') ? '0.9' : '0.8' }}</priority>
        </url>
    @endforeach

    @foreach ($pages->whereNotIn('slug', ['about-us', 'contact-us', 'home']) as $page)
        <url>
            <loc>{{route('pageView',$page->slug?:'no-title')}}</loc>
            <lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>
            <priority>@if($page->fetured) 0.9 @else 0.8 @endif</priority>
        </url>
    @endforeach
    
    @foreach ($posts as $post)
        <url>
            <loc>{{route('blogView',$post->slug?:'no-title')}}</loc>
            <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
            <priority>@if($post->fetured) 0.7 @else 0.6 @endif</priority>
        </url>
    @endforeach
    
    @foreach ($products as $product)
        <url>
            <loc>{{route('serviceView',$product->slug?:'no-title')}}</loc>
            <lastmod>{{ $product->updated_at->toAtomString() }}</lastmod>
            <priority>@if($product->fetured) 0.5 @else 0.4 @endif</priority>
        </url>
    @endforeach
    
</urlset>