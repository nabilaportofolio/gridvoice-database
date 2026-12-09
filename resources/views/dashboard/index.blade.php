@extends('layouts.gridvoice')
@section('title', 'Dashboard')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/gridvoice/gridvoice-dashboard-clean.css') }}">
@php
    $projectRoute = collect(app('router')->getRoutes()->getRoutes())->first(function ($route) {
        return in_array('GET', $route->methods()) && in_array($route->uri(), ['project', 'projects', 'project-preview', 'projects-preview']);
    });
@endphp
<section class="gvo" id="gvo" aria-labelledby="gvo-title">
  <header class="gvo-heading"><div><h1 id="gvo-title">Dashboard</h1><p>Summary of project activity and platform usage.</p></div><label class="gvo-period"><span class="gvo-period-label">Period</span><select id="gvo-period"><option value="all">All Periods</option><option value="3">Last 3 months</option><option value="6">Last 6 months</option></select></label></header>
  <div class="gvo-metrics" aria-live="polite">
    <article class="gvo-card gvo-metric"><span class="gvo-icon"><svg viewBox="0 0 24 24"><path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg></span><div><h2>Total Projects</h2><strong id="gvo-total">—</strong><p>Projects in selected period</p></div><span class="gvo-sculpture" aria-hidden="true"></span></article>
    <article class="gvo-card gvo-metric"><span class="gvo-icon"><svg viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/></svg></span><div><h2>Platforms Used</h2><strong id="gvo-platform-count">—</strong><p>Platform types in selected period</p></div><span class="gvo-sculpture" aria-hidden="true"></span></article>
  </div>
  <div class="gvo-analytics">
    <article class="gvo-card"><h2>Project Activity</h2><p>Projects created per month</p><div id="gvo-chart" class="gvo-chart"></div></article>
    <article class="gvo-card"><h2>Platform Distribution</h2><p>Unique accounts across projects.</p><div id="gvo-platforms" class="gvo-distribution"></div></article>
  </div>
  <section class="gvo-card gvo-recent" aria-labelledby="gvo-recent-title"><div class="gvo-section-head"><div><h2 id="gvo-recent-title">Recent Projects</h2></div>
    @if($projectRoute)
      <a class="gvo-link" href="{{ url($projectRoute->uri()) }}">View all <span aria-hidden="true">→</span></a>
    @else
      <span class="gvo-unavailable" title="Project route is not available yet">Project module not connected</span>
    @endif
  </div><div class="gvo-table-wrap"><table><thead><tr><th scope="col">Project Name</th><th scope="col">Date</th><th scope="col">Status</th></tr></thead><tbody id="gvo-list"></tbody></table></div></section>
  <p class="gvo-data-note">Sample data</p>
</section>
<script defer src="{{ asset('assets/gridvoice/gridvoice-page-chrome.js') }}"></script>
<script defer src="{{ asset('assets/gridvoice/gridvoice-dashboard-mock.js') }}"></script>
<script defer src="{{ asset('assets/gridvoice/gridvoice-dashboard-overview.js') }}"></script>
@endsection
