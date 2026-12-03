@extends('layouts.app')
@section('title', 'Pioneerhouse')
@section('meta_description', 'In Accra, Pioneerhouse runs Shift Planner Manufacturing as the daily book of the plant, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Manufacturing</p>
<h1>Shift Planner Manufacturing</h1>
<p>In Accra, Pioneerhouse runs Shift Planner Manufacturing as the daily book of the plant, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerhouse keeps</h2>
<p class="lede">These six books are the operating record for Shift Planner Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Shift Planner Manufacturing</h3><p>Work order, Batch, Good quantity, Released</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Shift Planner Manufacturing</h3><p>Account, Contact, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerhouse</h3><p>Payer, Issued, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Role title, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Shift Planner Manufacturing</h3><p>Item, Supplier SKU, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerhouse</h3><p>Next step, Happened, Time, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@shift-planner-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@shift-planner-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
