@extends('layouts.gridvoice')
@section('title', 'Entry Data')
@push('page-styles')
    <link rel="stylesheet" href="{{ asset('assets/gridvoice/gridvoice-entry.css') }}">
@endpush
@section('content')
<div class="gv-heading"><div><p class="gv-eyebrow">Your workspace / Entry</p><h1>Entry data</h1><p>Add talent, then add their social media platforms.</p></div></div>

<section class="gv-panel ge-panel">
    <div class="ge-tabs" role="tablist">
        <button type="button" role="tab" data-tab="active" aria-selected="true">Active <span id="ge-count-active">0</span></button>
        <button type="button" role="tab" data-tab="inactive" aria-selected="false">Inactive <span id="ge-count-inactive">0</span></button>
    </div>
    <div class="ge-tools">
        <button type="button" class="gv-primary" id="ge-new">+ Create new entry</button>
        <div class="ge-search">
        <input type="search" id="ge-search" placeholder="Search by name" aria-label="Search by name">
        <select id="ge-filter" aria-label="Filter talent type"><option value="">All talent types</option><option>KOL</option><option>KOS</option><option>Affiliate</option><option>Buzzer</option><option>Celebrity</option></select>
        </div>
    </div>
    <div class="gv-table-wrap"><table class="ge-table">
        <thead><tr><th><button type="button" data-sort="name">Name <span class="ge-arrow"></span></button></th><th>Talent type</th><th><button type="button" data-sort="created">Created date <span class="ge-arrow"></span></button></th><th><button type="button" data-sort="updated">Last update <span class="ge-arrow"></span></button></th><th class="ge-right">Action</th></tr></thead>
        <tbody id="ge-rows"></tbody>
    </table></div>
    <div class="ge-foot"><span><span id="ge-info"></span><label class="ge-per">Rows per page <select id="ge-per" aria-label="Rows per page"><option>10</option><option>25</option><option>50</option></select></label></span><nav id="ge-pages" aria-label="Pagination"></nav></div>
</section>

{{-- Popup: basic entry (create & edit) --}}
<dialog id="ge-entry" class="ge-dialog"><form method="dialog" id="ge-entry-form" novalidate>
    <header><h2 id="ge-entry-title">Create new entry</h2><button type="button" class="ge-x" data-close aria-label="Close">×</button></header>
    <div class="ge-grid">
        <label class="ge-full">Name<b class="ge-req" aria-hidden="true">*</b><input name="name" required></label>
        <label>Date of birth<b class="ge-req" aria-hidden="true">*</b><input name="dob" type="date" required></label>
        <label>Gender<b class="ge-req" aria-hidden="true">*</b><select name="gender" required><option>Laki-laki</option><option>Perempuan</option></select></label>
        <label>Country<b class="ge-req" aria-hidden="true">*</b><select name="country" id="ge-country" required></select></label>
        <label>Province<b class="ge-req" aria-hidden="true">*</b><select name="province" id="ge-province" required></select></label>
        <label>City<select name="city" id="ge-city"></select></label>
        <label>Talent type<b class="ge-req" aria-hidden="true">*</b><select name="type" required><option>KOL</option><option>KOS</option><option>Affiliate</option><option>Buzzer</option><option>Celebrity</option></select></label>
        <label>CP name<input name="cpName"></label>
        <label>CP phone<input name="cpPhone" type="tel" inputmode="numeric"></label>
        <label class="ge-full">CP email<input name="cpEmail" type="email"></label>
        <label>Category I<b class="ge-req" aria-hidden="true">*</b><select name="cat1" data-cat="sub1" required></select></label>
        <label>Subcategory I<b class="ge-req" aria-hidden="true">*</b><select name="sub1" required></select></label>
        <label>Category II<select name="cat2" data-cat="sub2"></select></label>
        <label>Subcategory II<select name="sub2"></select></label>
    </div>
    <footer><button type="button" class="gv-secondary" data-close>Cancel</button><button class="gv-primary" value="save">Submit</button></footer>
</form></dialog>

{{-- Popup: platform (add & edit) --}}
<dialog id="ge-platform" class="ge-dialog"><form method="dialog" id="ge-platform-form" novalidate>
    <header><h2 id="ge-platform-title">Add platform</h2><button type="button" class="ge-x" data-close aria-label="Close">×</button></header>
    <p class="ge-sub" id="ge-platform-who"></p>
    <div class="ge-grid">
        <label>Platform<b class="ge-req" aria-hidden="true">*</b><select name="platform" id="ge-platform-select" required></select></label>
        <label>Username<b class="ge-req" aria-hidden="true">*</b><input name="username" required placeholder="@username"></label>
        <label>Followers<b class="ge-req" aria-hidden="true">*</b><input name="followers" id="ge-followers" type="number" min="0" required></label>
        <label>Tier <small>(automatic)</small><input id="ge-tier" readonly tabindex="-1"></label>
    </div>
    <h3>Ratecard <small>(Rp)</small></h3>
    <div class="ge-grid" id="ge-ratecard"></div>
    <div class="ge-grid"><label class="ge-full">Notes <small>(optional)</small><textarea name="notes" rows="3" maxlength="500" placeholder="Add a note"></textarea></label></div>
    <footer><button type="button" class="gv-secondary" data-close>Cancel</button><button class="gv-primary" value="save">Submit</button></footer>
</form></dialog>

<dialog id="ge-confirm" class="gv-dialog ge-confirm"><h2 id="ge-confirm-title"></h2><p class="mt-2 text-stone-600" id="ge-confirm-text"></p>
    <div class="flex justify-end gap-2 mt-6"><button type="button" class="gv-secondary" data-close>Cancel</button><button type="button" class="gv-primary" id="ge-confirm-ok">Yes</button></div></dialog>
@endsection
@push('page-scripts')
<script defer src="{{ asset('assets/gridvoice/gridvoice-entry.js') }}"></script>
@endpush
