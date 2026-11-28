@extends('layouts.app')

@section('title', 'Velvetcoil Cosmetology')
@section('meta_description', 'Nashville theory blocks, student salon clinics, and board coaching on one stack — students get floor hours, staff get clean kit and tuition tracking.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Velvetcoil<br>Cosmetology</h1>
        <p>Nashville theory blocks, student salon clinics, and board coaching on one stack — students get floor hours, staff get clean kit and tuition tracking.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Tour the campus</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Velvetcoil offers full cosmetology diplomas, esthetics tracks, nail tech programs, board exam coaching, student clinic services, and continuing education workshops across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['cosmetology-diploma','Cosmetology Diploma','Hair, skin, and nails with clinic rotations.','https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80'],
                ['esthetics-track','Esthetics Track','Facials and spa-service practice.','https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1600&q=80'],
                ['board-exam-coaching','Board Exam Coaching','Timed station runs before board day.','https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why students choose Velvetcoil</h2>
        <p class="lede">Cosmetology school that treats clinic appointments like real salon service — with ERP that keeps kits and hours honest.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Clinic floor hours</h3>
                <p>Guest services are scheduled so students log real client work, not busywork.</p>
            </div>
            <div class="panel">
                <h3>Board-ready drills</h3>
                <p>Practical stations mirror exam timing with instructor score sheets.</p>
            </div>
            <div class="panel">
                <h3>Kit inventory that matches</h3>
                <p>Mannequins, tools, and product packs stay tied to each enrollment.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Velvetcoil ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> Active students</div>
                    <div class="metric"><strong>$142k</strong> Pipeline</div>
                    <div class="metric"><strong>96</strong> Clinic kits</div>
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
