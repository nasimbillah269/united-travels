{{-- Final conversion banner (Blueprint section 19) --}}
<section class="ut-cta">
    <div class="ut-cta__bg" data-bg="{{asset('reline/assets/images/backgrounds/hero-slider-bg-3-1.jpg')}}" data-ut-parallax="0.08"></div>
    <div class="container">
        <div class="ut-cta__eyebrow" data-aos="fade-up">The Future Belongs to the Ambitious</div>
        <h2 data-ut-words>Your Next Destination Could Change Everything.</h2>
        <p data-aos="fade-up" data-aos-delay="150">A new career. A new country. A new perspective. A world of possibilities awaits those who are prepared to take the next step.</p>
        <strong class="ut-cta__line" data-aos="fade-up" data-aos-delay="250">Make Your Ambition Your Destination.</strong>
        <div class="d-flex flex-wrap justify-content-center" style="gap:14px" data-aos="fade-up" data-aos-delay="350">
            <a href="{{route('ut.careers')}}#eligibility" class="ut-btn ut-btn--gold">Begin Your Global Career Journey <i class="fas fa-arrow-right"></i></a>
            <a href="tel:{{preg_replace('/\s+/', '', config('united.contact.hotline'))}}" class="ut-btn ut-btn--ghost"><i class="fas fa-phone-alt"></i> {{config('united.contact.hotline')}}</a>
        </div>
        <div class="ut-cta__brand">UNITED TRAVELS — EXPLORE • DISCOVER • TOGETHER</div>
    </div>
</section>
