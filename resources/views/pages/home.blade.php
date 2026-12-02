@extends('layouts.app')
@section('title', 'Grovelane')
@section('meta_description', 'Customer Database Retail is the operating desk Grovelane uses in Johannesburg for retail work: customers, stock, money, and the people on the shop.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Retail</p>
<h1>Customer Database Retail</h1>
<p>Customer Database Retail is the operating desk Grovelane uses in Johannesburg for retail work: customers, stock, money, and the people on the shop.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Grovelane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Grovelane keeps</h2>
<p class="lede">These six books are the operating record for Customer Database Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Database Retail</h3><p>Counter, SKU, Aisle, Sold on</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Database Retail</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Grovelane</h3><p>Money record, Payer, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Person, Role title, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Database Retail</h3><p>Supplier, Supplier SKU, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Grovelane</h3><p>Entry, Time, Owner, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Grovelane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-database-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-database-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
