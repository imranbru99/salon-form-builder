@extends('layouts.app')
@section('title', 'Copperloft')
@section('meta_description', 'Copperloft keeps Salon Form Builder on one screen so a salon and wellness team in Madrid can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Salon and wellness</p>
<h1>Salon Form Builder</h1>
<p>Copperloft keeps Salon Form Builder on one screen so a salon and wellness team in Madrid can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperloft keeps</h2>
<p class="lede">These six books are the operating record for Salon Form Builder. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Form Builder</h3><p>Service, Stylist, Retail added, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Form Builder</h3><p>Account, Contact, Opened, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperloft</h3><p>Payer, Net, Tax, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Role title, Phone, Hours this week, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Form Builder</h3><p>Item, Last cost, Minimum order, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperloft</h3><p>Witness, File reference, Cost impact, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-form-builder.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-form-builder.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
