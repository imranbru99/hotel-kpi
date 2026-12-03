@extends('layouts.app')
@section('title', 'Goldenmill')
@section('meta_description', 'Open Goldenmill when the hotel in Stockholm needs Hotel KPI handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Stockholm · Hospitality</p>
<h1>Hotel KPI</h1>
<p>Open Goldenmill when the hotel in Stockholm needs Hotel KPI handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldenmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldenmill keeps</h2>
<p class="lede">These six books are the operating record for Hotel KPI. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel KPI</h3><p>Folio, Room, Checked in, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel KPI</h3><p>Guest, Folio, Nights, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenmill</h3><p>Money record, Due, Tax, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Stockholm</h3><p>Person, Hourly rate, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel KPI</h3><p>Supplier, Last cost, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenmill</h3><p>Entry, Location, Closed, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldenmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-kpi.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-kpi.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
