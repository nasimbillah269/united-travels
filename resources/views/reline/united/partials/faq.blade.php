{{-- FAQ accordion. @param ?int $limit --}}
@php($faqs = array_slice(config('united.faqs'), 0, $limit ?? null))
<div class="ut-faq">
    @foreach($faqs as $faq)
    <div class="ut-faq__item {{$loop->first ? 'is-open' : ''}}" data-aos="fade-up" data-aos-delay="{{min($loop->index, 4) * 60}}">
        <button type="button" class="ut-faq__q" aria-expanded="{{$loop->first ? 'true' : 'false'}}" aria-controls="faq-{{$loop->index}}">
            <span>{{$faq['q']}}</span><span><i class="fas fa-plus"></i></span>
        </button>
        <div class="ut-faq__a" id="faq-{{$loop->index}}" role="region"><div><p>{{$faq['a']}}</p></div></div>
    </div>
    @endforeach
</div>
{{-- '@'.'context' is split on purpose: Laravel 12 would compile a literal at-context as a Blade directive. --}}
@push('js')
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn ($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']]], $faqs),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush
