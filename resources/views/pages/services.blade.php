@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Uxforge offers UX Research Skills Diagnostic, Wireframe & Prototype Coaching, User Journey Literacy Block, Sand Hill UX Lab, Product Designer Cohort, and Design Director Progress Review across Palo Alto, Menlo Park, Mountain View, Stanford & Silicon Valley.</p>
        <div class="grid-3">
            @foreach([
                ['ux-research-skills-diagnostic','UX Research Skills Diagnostic','https://images.unsplash.com/photo-1581291477902-e4aa1ac7ab25?auto=format&fit=crop&w=1600&q=80'],
                ['wireframe-prototype-coaching','Wireframe & Prototype Coaching','https://images.unsplash.com/photo-1559028055-7268b9b267b1?auto=format&fit=crop&w=1600&q=80'],
                ['user-journey-literacy-block','User Journey Literacy Block','https://images.unsplash.com/photo-1551650975-87deedd9448a?auto=format&fit=crop&w=1600&q=80'],
                ['sand-hill-ux-lab','Sand Hill UX Lab','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['product-designer-cohort','Product Designer Cohort','https://images.unsplash.com/photo-1545235617-9465d2c11e80?auto=format&fit=crop&w=1600&q=80'],
                ['design-director-progress-review','Design Director Progress Review','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
