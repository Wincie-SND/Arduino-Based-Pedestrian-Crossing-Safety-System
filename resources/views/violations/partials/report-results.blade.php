<div class="table-wrap report-table-wrap">
    <table class="report-table">
        <thead><tr><th scope="col">Incident ID</th><th scope="col">Date &amp; time</th><th scope="col">Incident type</th><th scope="col">Evidence</th><th scope="col">Verification status</th><th scope="col">Assigned enforcer</th><th scope="col">Details</th></tr></thead>
        <tbody>
            @forelse ($incidents as $incident)
                @php($occurredAt = $incident->occurred_at->copy()->setTimezone(config()->string('app.display_timezone')))
                <tr class="clickable-incident-row" data-detail-url="{{ route('violations.show', ['current_team' => $currentTeam->slug, 'incident' => $incident->id]) }}" tabindex="0" aria-label="Open incident {{ $incident->incident_code }}">
                    <td data-label="Incident ID"><a class="incident-id-link" href="{{ route('violations.show', ['current_team' => $currentTeam->slug, 'incident' => $incident->id]) }}">{{ $incident->incident_code }}</a></td>
                    <td data-label="Date &amp; time"><time datetime="{{ $occurredAt->toIso8601String() }}">{{ $occurredAt->format('M j, Y') }}<small>{{ $occurredAt->format('g:i A') }}</small></time></td>
                    <td data-label="Incident type">{{ $incident->incident_type }}</td>
                    <td data-label="Evidence">
                        @if ($incident->evidence_path)
                            <a class="evidence-link" href="{{ route('violations.evidence', ['current_team' => $currentTeam->slug, 'incident' => $incident->id]) }}" data-evidence-open="{{ $incident->incident_code }}" aria-haspopup="dialog" aria-controls="evidence-viewer" aria-label="View evidence for incident {{ $incident->incident_code }}">View evidence</a>
                        @else
                            <span class="table-muted">Not attached</span>
                        @endif
                    </td>
                    <td data-label="Verification status"><span @class(['report-status', 'status-pending' => $incident->status === 'needs_review', 'status-verified' => $incident->status === 'verified', 'status-resolved' => $incident->status === 'resolved', 'status-rejected' => $incident->status === 'rejected'])>{{ $statusLabels[$incident->status] ?? ucfirst(str_replace('_', ' ', $incident->status)) }}</span></td>
                    <td data-label="Assigned enforcer">{{ $incident->assignedEnforcer?->name ?? 'Unassigned' }}</td>
                    <td data-label="Details"><a class="details-action" href="{{ route('violations.show', ['current_team' => $currentTeam->slug, 'incident' => $incident->id]) }}" aria-label="Open {{ $incident->incident_code }} details"><span aria-hidden="true">•••</span></a></td>
                </tr>
            @empty
                <tr class="report-empty-row"><td colspan="7"><div class="report-empty"><span class="empty-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 4.5h14v15H5zM8 8h8M8 11.5h8M8 15h5"/></svg></span><strong>No violation reports found</strong><span>Try changing your filters, or wait for a crossing incident to be recorded.</span></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<footer class="report-table-footer">
    <span>Showing {{ $incidents->firstItem() ?? 0 }}–{{ $incidents->lastItem() ?? 0 }} of {{ $incidents->total() }} results</span>
    @if ($incidents->hasPages())
        <nav class="report-pagination" aria-label="Violation report pages">
            @if ($incidents->onFirstPage())<span class="page-control disabled">Previous</span>@else<a class="page-control" href="{{ $incidents->previousPageUrl() }}">Previous</a>@endif
            @foreach ($incidents->getUrlRange(max(1, $incidents->currentPage() - 2), min($incidents->lastPage(), $incidents->currentPage() + 2)) as $page => $url)
                <a @class(['page-number', 'current' => $incidents->currentPage() === $page]) href="{{ $url }}" @if ($incidents->currentPage() === $page) aria-current="page" @endif>{{ $page }}</a>
            @endforeach
            @if ($incidents->hasMorePages())<a class="page-control" href="{{ $incidents->nextPageUrl() }}">Next</a>@else<span class="page-control disabled">Next</span>@endif
        </nav>
    @endif
</footer>
