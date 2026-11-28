@extends('layouts.app')

@section('title', 'Ventwright Dryer Care')
@section('meta_description', 'Residential and multifamily dryer vent cleaning in Columbus, OH — rotary brushing, camera inspections, booster fans, and exterior cap repairs by Ventwright Dryer Care.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ventwright<br>Dryer Care</h1>
        <p>Residential and multifamily dryer vent cleaning that restores airflow, shortens dry times, and cuts lint fire risk across Columbus and Central Ohio.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a cleaning</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Airflow services</h2>
        <p class="lede">Full-run brushing, camera scoping, and termination repairs — so heat and moisture leave the home instead of baking in the duct.</p>
        <div class="grid-3">
            @foreach([
                ['residential-vent-cleaning','Residential Cleaning','Rotary brushing and HEPA vacuum from dryer to exterior cap.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80'],
                ['camera-inspection','Camera Inspections','Video scoping for crushed ducts, nests, and lint dams.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80'],
                ['multifamily-laundry','Multifamily Stacks','Apartment and condo laundry trunks cleaned on a schedule.','https://images.unsplash.com/photo-1460317440166-cc28afee0d78?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why Ventwright</h2>
        <p class="lede">Central Ohio techs who treat duct length, damper function, and documentation as seriously as the brush pass — because fire risk and dry times depend on the full run.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Full-run cleaning</h3>
                <p>We disconnect safely, brush the transition and rigid run, clear the wall or roof cap, and vacuum lint with HEPA filtration — not a surface wipe at the dryer.</p>
            </div>
            <div class="panel">
                <h3>Camera when it matters</h3>
                <p>Overheating dryers, bird nests, and crushed elbows get video proof and a written report for homeowners and property managers.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Cleanings, inventory, invoices, and appointments live in one ops stack so multifamily managers get clear status and recurring schedules.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ventwright ERP used to schedule cleanings, track brush inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Open jobs</div>
                    <div class="metric"><strong>$42k</strong> Pipeline</div>
                    <div class="metric"><strong>11</strong> This week</div>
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
                    <li>Brush / hose / cap inventory</li>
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
        <p class="lede">Guides for Columbus homeowners and property managers on lint fire risk and dryer airflow.</p>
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
