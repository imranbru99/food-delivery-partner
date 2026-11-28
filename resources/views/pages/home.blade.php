@extends('layouts.app')

@section('title', 'Routecove Delivery')
@section('meta_description', 'Last-mile partners for Austin kitchens — route windows, bag inventory, and partner invoices that keep hot food on time.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Routecove<br>Delivery</h1>
        <p>Last-mile partners for Austin kitchens — route windows, bag inventory, and partner invoices that keep hot food on time.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Become a restaurant partner</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View delivery programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Routecove offers restaurant partner onboarding, last-mile delivery, scheduled catering drops, courier shift staffing, branded bag programs, and route analytics across metro Austin.</p>
        <div class="grid-3">
            @foreach([
                ['partner-onboarding','Partner Onboarding','Zones, menus, and payouts.','https://images.unsplash.com/photo-1576866209830-589e1bfbaa4d?auto=format&fit=crop&w=1600&q=80'],
                ['last-mile-delivery','Last-Mile Delivery','ETA bands kitchens can trust.','https://images.unsplash.com/photo-1556741533-6e6a62bd8b49?auto=format&fit=crop&w=1600&q=80'],
                ['catering-drop','Catering Drops','Timed multi-tray deliveries.','https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin kitchens choose Routecove</h2>
        <p class="lede">A delivery partner that treats route SLAs and bag counts as seriously as the handoff — so tickets stay hot.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Route windows</h3>
                <p>Published pickup and drop ETA bands kitchens can plan against.</p>
            </div>
            <div class="panel">
                <h3>Partner clarity</h3>
                <p>Menus, zones, and payout rates live on one partner job.</p>
            </div>
            <div class="panel">
                <h3>ERP-run ops</h3>
                <p>Bags, coolers, and courier shifts stay visible for dispatch.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Routecove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Active routes</div>
                    <div class="metric"><strong>$188k</strong> Pipeline</div>
                    <div class="metric"><strong>28</strong> Partners</div>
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
