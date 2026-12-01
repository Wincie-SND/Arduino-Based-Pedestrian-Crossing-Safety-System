@extends('layouts.dashboard')
@section('title', 'Violation Reports')
@section('content')
<div class="reports-page">
    <section class="reports-heading">
        <div>
            <p class="eyebrow">Incident management</p>
            <h1>Violation Reports</h1>
            <p>Review and manage potential crosswalk violations recorded by CrossGuard.</p>
        </div>
        <a class="export-button" style="color: #fff; background-color: #007bff;"  href="{{ route('violations.export', array_merge(['current_team' => $currentTeam->slug], request()->query())) }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5v11M8 10.5l4 4 4-4M4 16v3.5h16V16"/></svg>
            Export CSV
        </a>
    </section>

    <section class="report-summary" data-live-report-section="summary" aria-label="Violation report totals">
        @include('violations.partials.report-summary')
    </section>

    <section class="reports-table-panel" aria-label="Violation reports">
        <form class="report-filters" method="get" action="{{ route('violations.index', ['current_team' => $currentTeam->slug]) }}">
            <label class="report-search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"/><path d="m15.5 15.5 4 4"/></svg>
                <span class="sr-only">Search incident ID or type</span>
                <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Search incident ID or type…">
            </label>
            <label class="filter-select">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5" width="17" height="15" rx="2"/><path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17"/></svg>
                <span class="sr-only">Date range</span>
                <select name="date">
                    <option value="all" @selected($filters['date'] === 'all')>All dates</option>
                    <option value="today" @selected($filters['date'] === 'today')>Today</option>
                    <option value="7_days" @selected($filters['date'] === '7_days')>Last 7 days</option>
                    <option value="30_days" @selected($filters['date'] === '30_days')>Last 30 days</option>
                </select>
            </label>
            <label class="filter-select">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6.2 7.2v5.1l-3.6 1.8v-6.9L4 5Z"/></svg>
                <span class="sr-only">Incident type</span>
                <select name="type" data-live-report-section="types">
                    @include('violations.partials.type-options')
                </select>
            </label>
            <label class="filter-select">
                <span class="sr-only">Verification status</span>
                <select name="status">
                    <option value="all" @selected($filters['status'] === 'all')>All statuses</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <div class="filter-actions"><button class="filter-apply" type="submit">Apply filters</button>@if (request()->query())<a href="{{ route('violations.index', ['current_team' => $currentTeam->slug]) }}">Clear</a>@endif</div>
        </form>

        <div data-live-report-section="results">
            @include('violations.partials.report-results')
        </div>
    </section>
</div>
@include('violations.partials.evidence-viewer')
@endsection
@push('scripts')
<script src="{{ asset('js/live-incident-reports.js') }}?v={{ filemtime(public_path('js/live-incident-reports.js')) }}" defer></script>
@endpush
