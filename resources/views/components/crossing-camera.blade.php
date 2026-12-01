<article @class(['dashboard-panel camera-panel', 'camera-floating' => $floating ?? false]) aria-labelledby="crossing-camera-title" data-crossing-camera data-camera-session="{{ hash('sha256', csrf_token()) }}" data-incidents-url="{{ route('dashboard.camera.incidents', ['current_team' => $team->slug], absolute: false) }}">
    <header class="panel-heading camera-heading">
        <h2 id="crossing-camera-title">{{ ($floating ?? false) ? 'Crossing camera' : 'Camera module' }}</h2>
        <button class="button small camera-toggle" type="button" data-camera-toggle disabled>Start camera</button>
    </header>
    <div class="camera-preview">
        <div class="camera-placeholder" data-camera-placeholder aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M4 7.5h3l1.5-2h7l1.5 2h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg>
        </div>
        <video aria-label="Live crossing camera" data-camera-video autoplay muted playsinline hidden></video>
    </div>
    <p class="camera-status" data-camera-status role="status">Camera is off.</p>
    @unless ($floating ?? false)
        <p class="panel-footnote camera-footnote">Aim the camera at the crossing and keep this tab visible to save incident snapshots.</p>
    @endunless
</article>
