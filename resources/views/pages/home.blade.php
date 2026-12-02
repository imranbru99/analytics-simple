@extends('layouts.app')

@section('title', 'Simpleanalytics')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Dhaka</p>
        <h1>Simpleanalytics</h1>
        <p>Simpleanalytics stores one number you look at every Monday, with a label and a note.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Analytics</a>
        </div>
        <ul><li><strong>Label</strong> — stored on each Analytics Simple record.</li><li><strong>Week</strong> — stored on each Analytics Simple record.</li><li><strong>Number</strong> — stored on each Analytics Simple record.</li><li><strong>Note</strong> — stored on each Analytics Simple record.</li></ul>
    </div>
</section>
@endsection
