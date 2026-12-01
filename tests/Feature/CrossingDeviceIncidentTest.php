<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CrossingDeviceIncidentTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_report_sent_during_the_cooldown_can_be_retried(): void
    {
        $this->freezeSecond();

        $team = User::factory()->create()->currentTeam;
        $token = Str::random(64);
        $otherToken = Str::random(64);

        foreach ([$token, $otherToken] as $index => $deviceToken) {
            $team->devices()->forceCreate([
                'name' => 'Arduino control board '.($index + 1),
                'category' => 'controller',
                'api_token_hash' => hash('sha256', $deviceToken),
            ]);
        }

        $url = route('api.device.incidents.store');
        $headers = ['Authorization' => 'Bearer '.$token];
        $first = $this->postJson($url, [
            'event_id' => 'group-1-first',
            'occurred_at' => now()->subMinute()->toISOString(),
        ], $headers)
            ->assertCreated()
            ->assertJsonPath('created', true);

        $this->travel(4999)->milliseconds();

        $this->postJson($url, ['event_id' => 'group-1-first'], $headers)
            ->assertOk()
            ->assertJsonPath('incident_code', $first->json('incident_code'))
            ->assertJsonPath('created', false);

        $pendingReport = ['event_id' => 'group-2-pending'];
        $this->postJson($url, $pendingReport, $headers)
            ->assertTooManyRequests()
            ->assertHeader('Retry-After', '5')
            ->assertJsonPath('status', 'cooldown')
            ->assertJsonPath('created', false);
        $this->assertDatabaseCount('crossing_incidents', 1);

        $this->postJson($url, ['event_id' => 'group-1-first'], ['Authorization' => 'Bearer '.$otherToken])
            ->assertCreated();

        $this->travel(1)->milliseconds();

        $this->postJson($url, $pendingReport, $headers)
            ->assertCreated();
        $this->assertDatabaseCount('crossing_incidents', 3);
    }
}
