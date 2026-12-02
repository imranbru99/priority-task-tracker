@extends('layouts.app')

@section('title', 'Rankdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Rankdesk</h1>
        <p>Rankdesk forces every open task into a rank so only one item can sit at the top.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Rank</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Priority Task Tracker record.</li><li><strong>Rank</strong> — stored on each Priority Task Tracker record.</li><li><strong>Impact</strong> — stored on each Priority Task Tracker record.</li><li><strong>Blocked</strong> — stored on each Priority Task Tracker record.</li><li><strong>Why this rank</strong> — stored on each Priority Task Tracker record.</li></ul>
    </div>
</section>
@endsection
