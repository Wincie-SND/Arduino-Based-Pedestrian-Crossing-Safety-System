<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LiveIncidentReportsTest extends TestCase
{
    use RefreshDatabase;

    private const REPORT_HEADERS = ['X-CrossGuard-Reports' => '1'];

    public function test_dashboard_and_reports_include_new_incidents_and_uploaded_evidence(): void
    {
        $user = User::factory()->create();
        $team = $user->currentTeam;
        $dashboard = route('dashboard', ['current_team' => $team]);
        $violations = route('violations.index', ['current_team' => $team]);
        $this->actingAs($user);

        $this->getJson($dashboard, self::REPORT_HEADERS)->assertOk()->assertJsonPath('total', '0');

        $incident = $team->incidents()->create([
            'incident_code' => 'CG-NEW',
            'incident_type' => 'Potential crossing conflict',
            'occurred_at' => now(),
            'status' => 'needs_review',
        ]);

        $dashboardUpdate = $this->getJson($dashboard, self::REPORT_HEADERS)->assertOk()->assertJsonPath('total', '1');
        $this->assertStringContainsString('CG-NEW', $dashboardUpdate->json('recent'));
        $reportsUpdate = $this->getJson($violations, self::REPORT_HEADERS)->assertOk();
        $this->assertStringContainsString('CG-NEW', $reportsUpdate->json('results'));
        $this->assertStringContainsString('All incidents</span><strong>1</strong>', $reportsUpdate->json('summary'));
        $this->assertStringContainsString('Potential crossing conflict', $reportsUpdate->json('types'));
        $this->assertStringNotContainsString('data-evidence-open', $reportsUpdate->json('results'));

        $incident->update(['evidence_path' => 'camera-evidence/snapshot.jpg']);

        $dashboardUpdate = $this->getJson($dashboard, self::REPORT_HEADERS)->assertOk();
        $this->assertStringContainsString('Attached', $dashboardUpdate->json('recent'));
        $reportsUpdate = $this->getJson($violations, self::REPORT_HEADERS)->assertOk();
        $this->assertStringContainsString('data-evidence-open="CG-NEW"', $reportsUpdate->json('results'));
    }

    public function test_report_updates_keep_applied_filters_and_the_current_page(): void
    {
        $user = User::factory()->create();
        $team = $user->currentTeam;
        $this->freezeSecond();

        foreach (range(1, 11) as $number) {
            $team->incidents()->create([
                'incident_code' => 'CG-MATCH-'.$number,
                'incident_type' => 'Potential crossing conflict',
                'occurred_at' => now(),
                'status' => 'needs_review',
            ]);
        }

        $team->incidents()->create([
            'incident_code' => 'CG-MATCH-RESOLVED',
            'incident_type' => 'Potential crossing conflict',
            'occurred_at' => now()->subMinute(),
            'status' => 'resolved',
        ]);

        $url = route('violations.index', ['current_team' => $team, 'search' => 'CG-MATCH', 'status' => 'needs_review', 'page' => 2]);
        $response = $this->actingAs($user)->getJson($url, self::REPORT_HEADERS)->assertOk();
        $results = $response->json('results');

        $this->assertStringContainsString('Showing 11–11 of 11 results', $results);
        $this->assertStringContainsString('>CG-MATCH-1</a>', $results);
        $this->assertStringContainsString('search=CG-MATCH&amp;status=needs_review&amp;page=1', $results);
        $this->assertStringNotContainsString('CG-MATCH-RESOLVED', $results);
        $this->assertStringNotContainsString('CG-MATCH-11', $results);
    }
}
