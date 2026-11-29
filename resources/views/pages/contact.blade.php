@extends('layouts.app')
@section('title', 'Contact Larkwing')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (303) 555-0973, WhatsApp, or send a note — Aurora, CO crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (303) 555-0973</p>
                <p><strong>Email:</strong> hello@larkwingkids.example</p>
                <p><strong>Address:</strong> 13123 E 16th Avenue, Aurora, CO 80045</p>
                <p><strong>Hours:</strong> 24/7 pediatric ED · Mon–Fri specialty clinics 8am–6pm · Family liaison desk always on</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
