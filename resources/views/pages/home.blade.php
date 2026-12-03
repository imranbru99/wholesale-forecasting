@extends('layouts.app')
@section('title', 'Civicdock')
@section('meta_description', 'In Busan, Civicdock runs Wholesale Forecasting as the daily book of the warehouse, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Wholesale</p>
<h1>Wholesale Forecasting</h1>
<p>In Busan, Civicdock runs Wholesale Forecasting as the daily book of the warehouse, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Forecasting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Forecasting</h3><p>Order number, Account, Channel, Window end</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Forecasting</h3><p>Account, Contact, Location, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicdock</h3><p>Reference, Receipt sent, Currency, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Skill, Review, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Forecasting</h3><p>Tax number, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicdock</h3><p>Owner, Location, What happened, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-forecasting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-forecasting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
