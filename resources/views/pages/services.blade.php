@extends('layouts.app')
@section('title', 'Clinic Dashboard')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>For healthcare in Santiago, Lanternyard uses Clinic Dashboard instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Dashboard</h3><p>Chart, Clinician, Fee, Note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Dashboard</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lanternyard</h3><p>Reference, Receipt sent, Late fee, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Emergency contact, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Dashboard</h3><p>Supplier SKU, Pack quantity, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lanternyard</h3><p>Location, Follow up, Closed, Visible to the team</p></div></a></div>
</div></section>
@endsection
