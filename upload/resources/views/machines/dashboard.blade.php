@extends('layout.app')
@section('title', 'Lab360::Dashboard')

@section('content')
<style>
    h1 {
  margin-bottom: 20px;
}

.upcoming-card {
  max-width: 520px;
  margin: 12px auto 16px;
  padding: 14px 16px;
  border-radius: 8px;
  background: #e7f5ff;
  border: 1px solid #90caf9;
  text-align: left;
}
.upcoming-card h5 {
  margin: 0 0 6px;
  font-size: 16px;
  font-weight: 700;
  color: #0d47a1;
}
.upcoming-card p {
  margin: 2px 0;
  color: #0b2545;
  font-size: 14px;
}

.setup-status-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    width: 100%;
    max-width: 980px;
    margin: 0 auto 18px;
}

.setup-status-card {
    background: rgba(9, 20, 40, 0.95);
    border: 1px solid rgba(78, 117, 186, 0.45);
    border-radius: 10px;
    padding: 12px;
    text-align: left;
}

.setup-status-card h5 {
    margin: 0 0 10px;
    color: #c9ddff;
    font-weight: 700;
}

.setup-status-table {
    width: 100%;
    border-collapse: collapse;
    color: #d7e6ff;
}

.setup-status-table th,
.setup-status-table td {
    border: 1px solid rgba(78, 117, 186, 0.45);
    padding: 6px 8px;
}

.setup-status-table th {
    background: rgba(21, 34, 58, 0.95);
    color: #a8ceff;
    font-weight: 700;
}

.setup-status-table td {
    background: rgba(11, 20, 36, 0.9);
}

.remaining-wrap {
    min-width: 170px;
}

.remaining-value {
    font-weight: 700;
    color: #d7e6ff;
}

.remaining-track {
    width: 100%;
    height: 8px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
    overflow: hidden;
    margin-top: 6px;
}

.remaining-fill {
    height: 100%;
    border-radius: 999px;
}

.remaining-fill.is-good {
    background: #28a745;
}

.remaining-fill.is-medium {
    background: #ffc107;
}

.remaining-fill.is-low {
    background: #ff4d4f;
}

.setup-status-pill {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 999px;
    font-weight: 700;
    border: 1px solid rgba(78, 117, 186, 0.45);
}

.setup-status-pill.container {
    background: rgba(0, 123, 255, 0.2);
    color: #9ad0ff;
}

.setup-status-pill.pipe {
    background: rgba(40, 167, 69, 0.22);
    color: #9df2b3;
}

@media (max-width: 767.98px) {
    .setup-status-grid {
        grid-template-columns: 1fr;
    }
}

.controls {
  margin-bottom: 15px;
}

input[type="number"] {
  width: 80px;
  padding: 5px;
  font-size: 14px;
  margin-right: 5px;
}

#shadeBar {
  position: relative;
  width: 80%;
  height: 50px;
  margin: 20px auto;
  border-radius: 6px;
  overflow: hidden;
  cursor: pointer;
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

#pointer {
  position: absolute;
  top: -5px;
  width: 10px;
  height: 60px;
  background: black;
  border: 2px solid white;
  border-radius: 3px;
  cursor: grab;
}

#shadeValue {
  font-weight: bold;
}
</style>
<div class="container-fluid">
    <div class="content-wrapper">
        <div class="row justify-content-center">
          
            
            <div class="col-md-12 p-5 text-center">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <h2 class="mb-4">Dashboard</h2>
                <h1>Machine Name - {{ $machine->machine_name }}</h1>

                <div class="upcoming-card">
                    <h5>Next Upcoming Auto Test</h5>
                    @if($upcomingTest)
                        <p><strong>Test:</strong> {{ $upcomingTest['test_name'] }}</p>
                        <p><strong>Slot:</strong> {{ $upcomingTest['day'] }} {{ $upcomingTest['alarm_time'] }}</p>
                        <p><strong>Runs At:</strong> {{ $upcomingTest['display_time'] }}</p>
                    @else
                        <p>No upcoming auto test schedule found.</p>
                    @endif
                </div>

                <div class="setup-status-grid">
                    <div class="setup-status-card">
                        <h5>Drain Status</h5>
                        @php
                            $drainType = strtolower((string) ($drainSetup->drain_type ?? ''));
                        @endphp

                        @if($drainType === 'container')
                            @php
                                $drainCount = (int) ($machine->drain_container_use_count ?? 0);
                                $drainVolume = $drainSetup->ml_value ?? null;
                                $reactorValue = isset($reactorCalibrate) ? $reactorCalibrate?->value : null;
                                $drainRemaining = (is_numeric($drainVolume) && is_numeric($reactorValue))
                                    ? ((float) $drainVolume - ($drainCount * (float) $reactorValue))
                                    : null;
                                $drainPercent = ($drainRemaining !== null && (float) $drainVolume > 0)
                                    ? max(0, min(100, ($drainRemaining / (float) $drainVolume) * 100))
                                    : null;
                                $drainFillClass = $drainPercent === null
                                    ? 'is-medium'
                                    : ($drainPercent <= 20 ? 'is-low' : ($drainPercent <= 50 ? 'is-medium' : 'is-good'));
                            @endphp
                            <table class="setup-status-table">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Count</th>
                                        <th>Remaining</th>
                                        <th>Last Reset Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Drain container</td>
                                        <td>{{ $drainCount }}</td>
                                        <td class="remaining-wrap">
                                            <div class="remaining-value">{{ $drainRemaining !== null ? $drainRemaining : '-' }}</div>
                                            <div class="remaining-track">
                                                <div class="remaining-fill {{ $drainFillClass }}" style="width: {{ $drainPercent !== null ? $drainPercent : 0 }}%;"></div>
                                            </div>
                                        </td>
                                        <td>{{ optional($machine->drain_container_last_reset_at)->format('d M Y H:i') ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        @elseif($drainType === 'pipe')
                            <p class="mb-0">Status: <span class="setup-status-pill pipe">Pipe</span></p>
                        @else
                            <p class="mb-0">Status: <span class="setup-status-pill">Not selected</span></p>
                        @endif
                    </div>

                    <div class="setup-status-card">
                        <h5>RODI Status</h5>
                        @php
                            $rodiType = strtolower((string) ($rodiSetup->rodi_type ?? ''));
                        @endphp

                        @if($rodiType === 'container')
                            @php
                                $rodiCount = (int) ($machine->rodi_container_use_count ?? 0);
                                $rodiVolume = $rodiSetup->ml_value ?? null;
                                $ccValue = isset($ccCalibrate) ? $ccCalibrate?->value : null;
                                $rodiRemaining = (is_numeric($rodiVolume) && is_numeric($ccValue))
                                    ? ((float) $rodiVolume - ($rodiCount * (float) $ccValue))
                                    : null;
                                $rodiPercent = ($rodiRemaining !== null && (float) $rodiVolume > 0)
                                    ? max(0, min(100, ($rodiRemaining / (float) $rodiVolume) * 100))
                                    : null;
                                $rodiFillClass = $rodiPercent === null
                                    ? 'is-medium'
                                    : ($rodiPercent <= 20 ? 'is-low' : ($rodiPercent <= 50 ? 'is-medium' : 'is-good'));
                            @endphp
                            <table class="setup-status-table">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Count</th>
                                        <th>Remaining</th>
                                        <th>Last Reset Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>RODI container</td>
                                        <td>{{ $rodiCount }}</td>
                                        <td class="remaining-wrap">
                                            <div class="remaining-value">{{ $rodiRemaining !== null ? $rodiRemaining : '-' }}</div>
                                            <div class="remaining-track">
                                                <div class="remaining-fill {{ $rodiFillClass }}" style="width: {{ $rodiPercent !== null ? $rodiPercent : 0 }}%;"></div>
                                            </div>
                                        </td>
                                        <td>{{ optional($machine->rodi_container_last_reset_at)->format('d M Y H:i') ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        @elseif($rodiType === 'pipe')
                            <p class="mb-0">Status: <span class="setup-status-pill pipe">Supply</span></p>
                        @else
                            <p class="mb-0">Status: <span class="setup-status-pill">Not selected</span></p>
                        @endif
                    </div>
                </div>

                <div class="controls" style=display:none>">
                    <label>R (0–65535): </label>
                    <input type="number" id="rInput" value="65535" min="0" max="65535">
                    <label>G (0–65535): </label>
                    <input type="number" id="gInput" value="32768" min="0" max="65535">
                    <label>B (0–65535): </label>
                    <input type="number" id="bInput" value="0" min="0" max="65535">
                    <button id="applyColor">Apply</button>
                </div>
                <div id="shadeBar">
                    <div id="pointer"></div>
                </div>
                <p>Selected Shade: <span id="shadeValue">#ff8000</span></p>
            </div>

        </div>



    </div>
</div>



@endsection

@section('script')
    <!-- Make sure Paho MQTT loads first -->
      <script src="{{ asset('js/heartbeat-mqtt.js') }}" onload="runHeartbeatInit()"></script>
    <script src="https://unpkg.com/paho-mqtt@1.1.0/paho-mqtt-min.js"></script>
    <script>
        // Provide MQTT WebSocket URL to the heartbeat client from server config
        (function() {
            var host = @json(config('services.mqtt.host'));
            var wsPort = @json(config('services.mqtt.ws_port'));
            var wsUrl = @json(config('services.mqtt.ws_url'));
            var wsPath = @json(config('services.mqtt.ws_path')) || '';
            var wsUser = @json(config('services.mqtt.ws_username'));
            var wsPass = @json(config('services.mqtt.ws_password'));
            if (!wsUrl && host && wsPort) {
                // Compose URL with optional path (e.g., ws://host:8083/mqtt)
                if (wsPath && wsPath.charAt(0) !== '/') { wsPath = '/' + wsPath; }
                wsUrl = 'ws://' + host + ':' + wsPort + (wsPath || '');
            }
            window.MQTT_WS_URL = wsUrl; // e.g. ws://10.0.0.169:9001
            window.MQTT_WS_USERNAME = wsUser || null;
            window.MQTT_WS_PASSWORD = wsPass || null;
            var urlEl = document.getElementById('mqtt-ws-url');
            if (urlEl) {
                urlEl.textContent = wsUrl ? ('WS: ' + wsUrl) : 'WS: (not configured)';
            }
        })();
    </script>
    <script>
        // Wait for Paho to be available before running custom code
        function runHeartbeatInit() {
            if (typeof Paho !== 'undefined' && Paho.MQTT && Paho.MQTT.Client) {
                var mac = @json(str_replace(':', '', $machine->mac_id ?? $machine->mac ?? ''));
                initHeartbeatMQTT(mac);
            } else {
                setTimeout(runHeartbeatInit, 100);
            }
        }

















        const rInput = document.getElementById("rInput");
        const gInput = document.getElementById("gInput");
        const bInput = document.getElementById("bInput");
        const applyButton = document.getElementById("applyColor");

        const shadeBar = document.getElementById("shadeBar");
        const pointer = document.getElementById("pointer");
        const shadeValue = document.getElementById("shadeValue");

        let shades = [];
        let dragging = false;

        // Convert 16-bit to 8-bit
        function rgb16ToRgb8(r16, g16, b16) {
        return {
            r: Math.round(r16 / 65535 * 255),
            g: Math.round(g16 / 65535 * 255),
            b: Math.round(b16 / 65535 * 255)
        };
        }

        function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = x.toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join("");
        }

        function generateShades(r16, g16, b16, count = 20) {
        const { r, g, b } = rgb16ToRgb8(r16, g16, b16);
        let result = [];

        // lighter shades
        for (let i = count; i >= 1; i--) {
            let factor = i / count;
            let newR = Math.floor(r + (255 - r) * factor);
            let newG = Math.floor(g + (255 - g) * factor);
            let newB = Math.floor(b + (255 - b) * factor);
            result.push(rgbToHex(newR, newG, newB));
        }

        // base color
        result.push(rgbToHex(r, g, b));

        // darker shades
        for (let i = 1; i <= count; i++) {
            let factor = i / count;
            let newR = Math.floor(r * (1 - factor));
            let newG = Math.floor(g * (1 - factor));
            let newB = Math.floor(b * (1 - factor));
            result.push(rgbToHex(newR, newG, newB));
        }

        return result;
        }

        function updateGradient() {
        const r16 = parseInt(rInput.value);
        const g16 = parseInt(gInput.value);
        const b16 = parseInt(bInput.value);

        if ([r16, g16, b16].some(v => isNaN(v) || v < 0 || v > 65535)) {
            alert("Enter valid 16-bit RGB values (0-65535)");
            return;
        }

        shades = generateShades(r16, g16, b16);
        shadeBar.style.background = `linear-gradient(to right, ${shades.join(",")})`;

        // reset pointer to middle
        const middle = shadeBar.offsetWidth / 2;
        pointer.style.left = `${middle - pointer.offsetWidth / 2}px`;
        updateShadeFromPointer();
        }

        function updateShadeFromPointer() {
        const barRect = shadeBar.getBoundingClientRect();
        const pointerRect = pointer.getBoundingClientRect();
        const pointerCenter = pointerRect.left + pointerRect.width / 2;
        const relativeX = Math.max(0, Math.min(barRect.width, pointerCenter - barRect.left));
        const index = Math.round((relativeX / barRect.width) * (shades.length - 1));
        const currentColor = shades[index];
        shadeValue.textContent = currentColor;
        shadeValue.style.color = currentColor;
        }

        // Dragging
        pointer.addEventListener("mousedown", () => dragging = true);
        window.addEventListener("mouseup", () => dragging = false);
        window.addEventListener("mousemove", e => {
        if (!dragging) return;
        const rect = shadeBar.getBoundingClientRect();
        let x = e.clientX - rect.left;
        x = Math.max(0, Math.min(rect.width, x));
        pointer.style.left = `${x - pointer.offsetWidth / 2}px`;
        updateShadeFromPointer();
        });

        // Apply button
        applyButton.addEventListener("click", updateGradient);

        // Initial gradient
        updateGradient();
    </script>
   
@endsection
