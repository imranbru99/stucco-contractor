@extends('layouts.app')

@section('title', 'SierraCast Stucco Co.')
@section('meta_description', 'Premium traditional and acrylic stucco installation and repair across Phoenix, Scottsdale, and the East Valley by SierraCast Stucco Co.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>SierraCast<br>Stucco Co.</h1>
        <p>Three-coat systems, acrylic finishes, and precision crack remediation built for Arizona sun, monsoon moisture, and desert dust.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a site visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View stucco systems</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Exterior systems</h2>
        <p class="lede">Purpose-built stucco assemblies for new construction, remodels, and repair — never a one-pass patch over failing substrate.</p>
        <div class="grid-3">
            @foreach([
                ['traditional-three-coat','Traditional 3-Coat','Cementitious scratch, brown, and finish coats with proper lath.','https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80'],
                ['acrylic-finish-systems','Acrylic Finish Systems','Flexible color coats that breathe with desert temperature swings.','https://images.unsplash.com/photo-1600566753086-00fbc71ff6df?auto=format&fit=crop&w=1200&q=80'],
                ['stucco-repair-remediation','Repair & Remediation','Crack stitching, water intrusion fixes, and matched texture work.','https://images.unsplash.com/photo-1600047509807-ba8f99d2b3d9?auto=format&fit=crop&w=1200&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why SierraCast</h2>
        <p class="lede">Phoenix Valley crews that treat substrate, weep screeds, and flashings as non-negotiable — because finishes fail from the wall out.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Wall-first prep</h3>
                <p>Paper, lath, and moisture paths are verified before any finish coat. No cosmetic skim over rot.</p>
            </div>
            <div class="panel">
                <h3>Climate-matched systems</h3>
                <p>Traditional cement for mass and fire resistance; acrylic finishes where flexibility and color range matter.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Quotes, installs, material kits, and invoices live in one operations stack — fewer dropped handoffs.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the SierraCast ERP used to schedule crews, track stucco kits, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Active jobs</div>
                    <div class="metric"><strong>$214k</strong> Pipeline</div>
                    <div class="metric"><strong>22</strong> Site visits</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Jobs & scheduling</li>
                    <li>Lath / base / finish inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the field</h2>
        <p class="lede">Guides and notes for homeowners and property managers in the Valley.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
