@extends('layouts.app')
@section('title', 'Stucco Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">SierraCast installs traditional and acrylic stucco, repairs failing façades, and finishes new construction across the Phoenix Valley.</p>
        <div class="grid-3">
            @foreach([
                ['traditional-three-coat','Traditional 3-Coat Stucco','https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80'],
                ['acrylic-finish-systems','Acrylic Finish Systems','https://images.unsplash.com/photo-1600566753086-00fbc71ff6df?auto=format&fit=crop&w=1200&q=80'],
                ['stucco-repair-remediation','Repair & Remediation','https://images.unsplash.com/photo-1600047509807-ba8f99d2b3d9?auto=format&fit=crop&w=1200&q=80'],
                ['color-coat-recolor','Color Coat & Recolor','https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1200&q=80'],
                ['new-construction-stucco','New Construction Stucco','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80'],
                ['architectural-accents','Architectural Accents','https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1200&q=80'],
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
