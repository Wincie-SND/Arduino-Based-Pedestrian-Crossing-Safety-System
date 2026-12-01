<a class="summary-segment" href="{{ route('violations.index', ['current_team' => $currentTeam->slug]) }}">
    <span class="summary-dot summary-all"></span><span>All incidents</span><strong>{{ $totalIncidents }}</strong>
</a>
<a class="summary-segment" href="{{ route('violations.index', ['current_team' => $currentTeam->slug, 'status' => 'needs_review']) }}">
    <span class="summary-dot summary-pending"></span><span>Pending verification</span><strong>{{ $pendingCount }}</strong>
</a>
<a class="summary-segment" href="{{ route('violations.index', ['current_team' => $currentTeam->slug, 'status' => 'verified']) }}">
    <span class="summary-dot summary-verified"></span><span>Verified</span><strong>{{ $verifiedCount }}</strong>
</a>
<a class="summary-segment" href="{{ route('violations.index', ['current_team' => $currentTeam->slug, 'status' => 'resolved']) }}">
    <span class="summary-dot summary-resolved"></span><span>Resolved</span><strong>{{ $resolvedCount }}</strong>
</a>
