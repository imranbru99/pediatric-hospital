@extends('layouts.app')

@section('title', 'Larkwing Children\'s Hospital')
@section('meta_description', 'Denver admission boards, specialty OR windows, and family status slots — so every pediatric stay has an honest next step parents can see.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Larkwing<br>Children's Hospital</h1>
        <p>Denver admission boards, specialty OR windows, and family status slots — so every pediatric stay has an honest next step parents can see.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Talk to family liaison</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse hospital services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Larkwing provides pediatric ED pathways, inpatient admissions, specialty surgery OR coordination, respiratory care, family liaison updates, and discharge planning across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['pediatric-ed-pathway','Pediatric ED','Triage-to-bed with acuity notes.','https://images.unsplash.com/photo-1558618666-fcd25c85f82e?auto=format&fit=crop&w=1600&q=80'],
                ['inpatient-admission','Inpatient Care','Ward admissions with bed boards.','https://images.unsplash.com/photo-1584467735871-8e8578274891?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-or-coord','Specialty OR','Surgery blocks with clearance labs.','https://images.unsplash.com/photo-1527613426602-eca45ddb3a3b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range families trust Larkwing</h2>
        <p class="lede">A pediatric hospital that treats admissions, OR blocks, and family updates as one board — not hallway rumors after rounds.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admission boards that stick</h3>
                <p>Bed and acuity notes live on the inpatient job.</p>
            </div>
            <div class="panel">
                <h3>OR windows tracked</h3>
                <p>Specialty surgery slots share one file with clearance labs.</p>
            </div>
            <div class="panel">
                <h3>ERP-run hospital ops</h3>
                <p>Referrals, inventory, invoices, and liaison updates stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Larkwing ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>54</strong> Inpatients</div>
                    <div class="metric"><strong>$890k</strong> Pipeline</div>
                    <div class="metric"><strong>31</strong> OR blocks</div>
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
