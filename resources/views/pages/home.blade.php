@extends('layouts.app')

@section('title', 'Hearthmatch Nanny Agency')
@section('meta_description', 'Match Boston families with vetted nannies — intake profiles, trial days, and ERP-tracked placements from first consult to start-date paperwork.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Hearthmatch<br>Nanny Agency</h1>
        <p>Match Boston families with vetted nannies — intake profiles, trial days, and ERP-tracked placements from first consult to start-date paperwork.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a nanny search</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View placement services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hearthmatch provides full-time nanny search, part-time matching, newborn specialist placement, trial day coordination, backup nanny pools, and replacement guarantees across Greater Boston.</p>
        <div class="grid-3">
            @foreach([
                ['full-time-search','Full-Time Search','Screened shortlists for weekday coverage.','https://images.unsplash.com/photo-1476703993599-0035a21b17a9?auto=format&fit=crop&w=1600&q=80'],
                ['newborn-specialist','Newborn Specialist','Early-weeks and overnight specialists.','https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1600&q=80'],
                ['trial-day-coord','Trial Day Coordination','Paid trials with structured feedback.','https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why families choose Hearthmatch</h2>
        <p class="lede">Placement advisors who treat schedules, temperament, and backup plans as one brief — not a résumé dump.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Profile-first matching</h3>
                <p>We align hours, ages, and household culture before introductions.</p>
            </div>
            <div class="panel">
                <h3>Trial day structure</h3>
                <p>Paid trials with feedback forms reduce week-one surprises.</p>
            </div>
            <div class="panel">
                <h3>ERP-run placements</h3>
                <p>Candidates, invoices, and start dates stay visible for advisors and parents.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Hearthmatch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>42</strong> Open searches</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>95</strong> Active candidates</div>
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
