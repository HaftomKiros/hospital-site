@props([
    'label'    => '',
    'title'    => '',
    'subtitle' => '',
])
{{-- ═══ PAGE HERO BANNER ═══ --}}
<div class="relative overflow-hidden text-white text-center"
     style="background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 50%, #2563eb 100%);
            padding: clamp(2.5rem,6vw,4rem) 1rem;">

    {{-- Circle pattern overlay --}}
    <div style="position:absolute;inset:0;pointer-events:none;overflow:hidden;">
        @foreach([
            ['-60px','-60px','240px'],
            ['auto','-80px','300px'],
            ['40%','-40px','180px'],
            ['-40px','auto','200px'],
            ['auto','auto','260px'],
            ['30%','auto','150px'],
        ] as [$left,$top,$size])
        <div style="
            position:absolute;
            {{ $top !== 'auto' ? 'top:'.$top.';' : 'bottom:'.($left === 'auto' ? '-60px' : '-40px').';' }}
            {{ $left !== 'auto' ? 'left:'.$left.';' : 'right:-80px;' }}
            width:{{ $size }};height:{{ $size }};
            border-radius:50%;
            border:1.5px solid rgba(255,255,255,0.12);
            background:transparent;"></div>
        @endforeach
        {{-- Extra inner rings --}}
        <div style="position:absolute;top:-30px;left:-30px;width:160px;height:160px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.08);"></div>
        <div style="position:absolute;bottom:-20px;right:15%;width:120px;height:120px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.1);"></div>
        <div style="position:absolute;top:20%;right:-50px;width:200px;height:200px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.07);"></div>
        <div style="position:absolute;bottom:10%;left:20%;width:100px;height:100px;border-radius:50%;border:1.5px solid rgba(255,255,255,0.09);"></div>
    </div>

    {{-- Content --}}
    <div style="position:relative;z-index:1;">
        @if($label)
        <div style="display:inline-block;
                    background:rgba(255,255,255,0.15);
                    border:1px solid rgba(255,255,255,0.25);
                    color:#fff;
                    font-size:.7rem;font-weight:700;
                    letter-spacing:.12em;text-transform:uppercase;
                    padding:.45rem 1.1rem;border-radius:50px;
                    margin-bottom:1rem;">
            {{ $label }}
        </div>
        @endif

        <h1 style="font-size:clamp(1.6rem,4vw,2.4rem);font-weight:900;
                   color:#fff;line-height:1.2;
                   margin:0 auto .75rem;max-width:700px;">
            {!! $title !!}
        </h1>

        @if($subtitle)
        <p style="font-size:clamp(.85rem,2vw,1rem);color:rgba(191,219,254,0.9);
                  max-width:560px;margin:0 auto;line-height:1.6;">
            {{ $subtitle }}
        </p>
        @endif

        {{ $slot }}
    </div>
</div>
