@extends('layouts.app')
@section('title', 'Nimbuspoint')
@section('meta_description', 'Business Backup at Nimbuspoint is how a Amsterdam desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Local business</p>
<h1>Business Backup</h1>
<p>Business Backup at Nimbuspoint is how a Amsterdam desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbuspoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbuspoint keeps</h2>
<p class="lede">These six books are the operating record for Business Backup. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Backup</h3><p>Job title, Booked for, Due, Finished</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Backup</h3><p>Account, Phone, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbuspoint</h3><p>Money record, Payer, Issued, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Person, Role title, Hourly rate, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Backup</h3><p>Supplier, Item, Pack quantity, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbuspoint</h3><p>Entry, Happened, Location, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbuspoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-backup.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-backup.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
