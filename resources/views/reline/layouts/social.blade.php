{{-- Social links from Admin → Settings → Social. Only networks with a saved link are shown. --}}
@php($socialLinks = collect([
    'facebook_link'  => ['fab fa-facebook-f', 'Facebook'],
    'instagram_link' => ['fab fa-instagram', 'Instagram'],
    'youtube_link'   => ['fab fa-youtube', 'YouTube'],
    'linkedin_link'  => ['fab fa-linkedin-in', 'LinkedIn'],
])->filter(fn ($icon, $field) => !empty(general()->$field)))
@if($socialLinks->isNotEmpty())
<ul class="ut-social">
    @foreach($socialLinks as $field => $icon)
    <li><a href="{{general()->$field}}" target="_blank" rel="noopener" aria-label="{{$icon[1]}}"><i class="{{$icon[0]}}" aria-hidden="true"></i></a></li>
    @endforeach
</ul>
@endif
