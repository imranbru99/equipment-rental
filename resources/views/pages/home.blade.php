@extends('layouts.app')

@section('title', 'Rigmark Equipment')
@section('meta_description', 'Houston equipment rental with lifts, generators, and site gear — inspections, deliveries, and invoices on one ERP yard board.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rigmark<br>Equipment</h1>
        <p>Houston equipment rental with lifts, generators, and site gear — inspections, deliveries, and invoices on one ERP yard board.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve rental equipment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse rental catalog</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rigmark rents aerial lifts, generators, compressors, temporary fencing, light towers, and offers delivery plus on-site operator orientation across metro Houston.</p>
        <div class="grid-3">
            @foreach([
                ['aerial-lift-rental','Aerial Lift Rental','Scissors and booms with tagged inspections.','https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80'],
                ['generator-rental','Generator Rental','Quiet and industrial gensets delivered.','https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1600&q=80'],
                ['delivery-pickup','Delivery / Pickup','Site windows with contact notes.','https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Houston crews call Rigmark</h2>
        <p class="lede">A rental yard that treats inspection tags, delivery ETAs, and damage deposits as one system — not a clipboard in the rain.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Units with inspection tags</h3>
                <p>Hours and safety checks stay on the rental ticket.</p>
            </div>
            <div class="panel">
                <h3>Delivery windows that stick</h3>
                <p>Dispatch notes GPS and site contact on the same job.</p>
            </div>
            <div class="panel">
                <h3>ERP yard board</h3>
                <p>Out, due, and service holds share one ops view.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rigmark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>312</strong> Units out</div>
                    <div class="metric"><strong>$96k</strong> Week rentals</div>
                    <div class="metric"><strong>19</strong> Deliveries today</div>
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
