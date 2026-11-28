@extends('layouts.app')

@section('title', 'Harborpack Animal Rescue')
@section('meta_description', 'Foster-first rescue for Western North Carolina — intake notes, medical holds, adoption matches, and donor receipts on one operating ERP built for a working nonprofit.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Harborpack<br>Animal Rescue</h1>
        <p>Foster-first rescue for Western North Carolina — intake notes, medical holds, adoption matches, and donor receipts on one operating ERP built for a working nonprofit.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Meet adoptable animals</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore rescue programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Harborpack runs animal intake, foster placement, adoption matching, medical hold coordination, community spay/neuter vouchers, and donor stewardship across Western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['animal-intake','Animal Intake','Documented photos and medical notes.','https://images.unsplash.com/photo-1548686304-89d188a8000c?auto=format&fit=crop&w=1600&q=80'],
                ['foster-placement','Foster Placement','Supported homes with supply kits.','https://images.unsplash.com/photo-1601758174114-e711c0cbaa69?auto=format&fit=crop&w=1600&q=80'],
                ['adoption-match','Adoption Match','Counseling-led lifestyle fits.','https://images.unsplash.com/photo-1415369629372-26f2fe60c467?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why supporters choose Harborpack</h2>
        <p class="lede">An operating rescue that shows its work — transparent intake, foster support, and adoption counseling without mystery waitlists.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Foster-first capacity</h3>
                <p>We grow capacity through supported fosters, not warehouse overcrowding.</p>
            </div>
            <div class="panel">
                <h3>Honest medical notes</h3>
                <p>Adoption packets include known medical and behavior context.</p>
            </div>
            <div class="panel">
                <h3>ERP-run nonprofit ops</h3>
                <p>Animals, fosters, donations, and appointments stay auditable for the board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Harborpack ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>67</strong> Animals in care</div>
                    <div class="metric"><strong>$95k</strong> Pipeline</div>
                    <div class="metric"><strong>112</strong> Fosters</div>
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
