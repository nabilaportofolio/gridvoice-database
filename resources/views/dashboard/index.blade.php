@extends('layouts.gridvoice')
@section('title', 'Dashboard')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/gridvoice/gridvoice-dashboard-clean.css') }}">
<section class="gvo" id="gvo" aria-labelledby="gvo-title">
  <header class="gvo-heading"><div><h1 id="gvo-title">Dashboard</h1><p>Summary of influencer database and social media accounts.</p></div><label class="gvo-period"><span class="gvo-period-label">Period</span><select id="gvo-period"><option value="all">All Periods</option><option value="3">Last 3 months</option><option value="6">Last 6 months</option></select></label></header>
  <div class="gvo-metrics" aria-live="polite">
    <article class="gvo-card gvo-metric"><span class="gvo-icon"><svg viewBox="0 0 24 24"><path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span><div><h2>Total KOL Records</h2><strong id="gvo-total">—</strong><p>Account records in the selected period</p></div><span class="gvo-sculpture" aria-hidden="true"></span></article>
    <article class="gvo-card gvo-metric"><span class="gvo-icon"><svg viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/></svg></span><div><h2>Active Platforms</h2><strong id="gvo-platform-count">—</strong><p>Platforms with registered accounts</p></div><span class="gvo-sculpture" aria-hidden="true"></span></article>
  </div>
  <div class="gvo-analytics">
    <article class="gvo-card"><h2>Database Growth</h2><p id="gvo-chart-note">KOL records added per month</p><div id="gvo-chart" class="gvo-chart"></div></article>
  </div>
  <section class="gvo-card gvo-recent" aria-labelledby="gvo-recent-title"><div class="gvo-section-head"><div><h2 id="gvo-recent-title">Recently Added KOL Records</h2></div>
    <a class="gvo-link" href="{{ route('database.index') }}">View Database <span aria-hidden="true">→</span></a>
  </div><div class="gvo-table-wrap"><table><thead><tr><th scope="col">Influencer</th><th scope="col">Date Added</th><th scope="col">Platform</th></tr></thead><tbody id="gvo-list"></tbody></table></div></section>
</section>
<script defer src="{{ asset('assets/gridvoice/gridvoice-page-chrome.js') }}"></script>
<script>window.GridVoiceDashboardData = {{ \Illuminate\Support\Js::from($dashboardData) }};</script>
<script defer src="{{ asset('assets/gridvoice/gridvoice-dashboard-overview.js') }}"></script>
@endsection
