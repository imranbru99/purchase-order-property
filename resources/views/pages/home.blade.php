@extends('layouts.app')
@section('title', 'Silvertable')
@section('meta_description', 'Mexico City is where Silvertable put Purchase Order Property. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mexico City · Real estate</p>
<h1>Purchase Order Property</h1>
<p>Mexico City is where Silvertable put Purchase Order Property. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silvertable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silvertable keeps</h2>
<p class="lede">These six books are the operating record for Purchase Order Property. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Purchase Order Property</h3><p>Purchase order number, Vendor, Needed by, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Purchase Order Property</h3><p>Account, Contact, Customer since, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silvertable</h3><p>Currency, Late fee, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Station, Skill, Emergency contact, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Purchase Order Property</h3><p>Supplier contact, Minimum order, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silvertable</h3><p>Witness, Next step, Extra note, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silvertable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@purchase-order-property.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@purchase-order-property.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
