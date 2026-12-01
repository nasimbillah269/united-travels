{{-- Work permit processing journey (Blueprint section 09) --}}
<div class="ut-head ut-head--center">
    <span class="ut-eyebrow" data-aos="fade-up">Work Permit Processing Journey</span>
    <h2 class="ut-title" data-ut-words>From Ambition to Application — <span class="ut-hl">Professionally Guided.</span></h2>
</div>
<div class="ut-process">
    <div class="ut-process__line" aria-hidden="true"><span></span></div>
    @foreach(config('united.process') as $step)
    <div class="ut-step" data-aos="fade-up" data-aos-delay="{{($loop->index % 4) * 100}}">
        <div class="ut-step__num">{{str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)}}</div>
        <h3>{{$step['title']}}</h3>
        <p>{{$step['text']}}</p>
    </div>
    @endforeach
</div>
