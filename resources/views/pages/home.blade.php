@extends('layouts.app')

@section('title', 'Drykeel Waterproofing')
@section('meta_description', 'Cleveland waterproofing that starts with moisture mapping — interior drains, exterior membranes, crack injection, and sump systems with parts tracked so basements stay dry after the next lake-effect storm.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Drykeel<br>Waterproofing</h1>
        <p>Cleveland waterproofing that starts with moisture mapping — interior drains, exterior membranes, crack injection, and sump systems with parts tracked so basements stay dry after the next lake-effect storm.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a moisture assessment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See waterproofing systems</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Drykeel installs interior drain systems, exterior foundation membranes, crack injection, sump & battery backup, crawlspace encapsulation, and commercial below-grade waterproofing across Cleveland.</p>
        <div class="grid-3">
            @foreach([
                ['interior-drain-system','Interior Drain System','Perimeter drains to sump.','https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1600&q=80'],
                ['exterior-membrane','Exterior Membrane','Excavated wall waterproofing.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80'],
                ['sump-battery-backup','Sump & Battery Backup','Primary plus backup pumps.','https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Northeast Ohio picks Drykeel</h2>
        <p class="lede">Waterproofing crews who publish drain paths, sump capacity, and membrane details before excavation or slab cuts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Moisture mapped first</h3>
                <p>We document entry points before selling a system.</p>
            </div>
            <div class="panel">
                <h3>Parts on the job card</h3>
                <p>Drains, pumps, and membranes pulled from inventory.</p>
            </div>
            <div class="panel">
                <h3>ERP-run warranties</h3>
                <p>Install notes and photos sit next to the invoice.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Drykeel ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>8</strong> Active systems</div>
                    <div class="metric"><strong>$156k</strong> Waterproof pipeline</div>
                    <div class="metric"><strong>3</strong> Excavations open</div>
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
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
