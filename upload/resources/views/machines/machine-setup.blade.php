@extends('layout.app')
@section('title', 'Lab360::Settings-Machine Setup')

@section('content')

<style>
.machineRadio {
    width: 16px;
    height: 16px;
    accent-color: #007bff;
    cursor: pointer;
}
.form-group label {
    font-weight: 500;
}
.setup-shell {
    max-width: 980px;
    margin: 0 auto;
}
.setup-header-badge {
    display: inline-block;
    background: #121b2f;
    color: #fff;
    font-weight: 700;
    padding: 10px 26px;
    border-radius: 6px;
    margin-top: 8px;
    margin-bottom: 16px;
}
.setup-section-card {
    background: linear-gradient(135deg, #111829 0%, #1a2236 100%);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 10px;
    margin-bottom: 18px;
    overflow: hidden;
}
.setup-section-card .card-body {
    padding: 14px;
}
.setup-section-title {
    font-weight: 700;
    margin-bottom: 8px;
}
.setup-right-panel {
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 8px;
    padding: 10px;
    width: 100%;
    max-width: 270px;
}
.setup-right-col {
    display: flex;
    justify-content: flex-end;
}
.setup-save-btn {
    width: auto;
    min-width: 130px;
}
.setup-round-btn {
    border-radius: 999px;
    font-weight: 700;
}
.setup-compact-table {
    table-layout: fixed;
    margin-bottom: 0;
}
.setup-compact-table th,
.setup-compact-table td {
    padding: 0.38rem 0.45rem;
    font-size: 1rem;
    vertical-align: middle;
}
.setup-compact-table thead th {
    font-size: 1rem;
    white-space: nowrap;
}
.setup-compact-table-3 th:nth-child(1),
.setup-compact-table-3 td:nth-child(1) {
    width: 22%;
}
.setup-compact-table-3 th:nth-child(2),
.setup-compact-table-3 td:nth-child(2) {
    width: 18%;
}
.setup-compact-table-3 th:nth-child(3),
.setup-compact-table-3 td:nth-child(3) {
    width: 60%;
}
.setup-compact-table-4 th:nth-child(1),
.setup-compact-table-4 td:nth-child(1),
.setup-compact-table-4 th:nth-child(2),
.setup-compact-table-4 td:nth-child(2),
.setup-compact-table-4 th:nth-child(3),
.setup-compact-table-4 td:nth-child(3) {
    width: 16%;
}
.setup-compact-table-4 th:nth-child(4),
.setup-compact-table-4 td:nth-child(4) {
    width: 52%;
}
.setup-right-panel .form-group {
    margin-bottom: 0.55rem;
}
.setup-right-panel label {
    margin-bottom: 0.2rem;
}
.setup-right-panel .input-group {
    margin-top: 0.2rem !important;
}
.container-counter-sheet {
    margin-top: 12px;
    width: 100%;
    border-collapse: collapse;
    background: rgba(15, 24, 42, 0.95);
    color: #d7e6ff;
}
.container-counter-sheet th,
.container-counter-sheet td {
    border: 1px solid rgba(78, 117, 186, 0.45);
    padding: 6px 10px;
}
.container-counter-sheet th {
    background: rgba(21, 34, 58, 0.95);
    color: #a8ceff;
    font-size: 1.05rem;
    font-weight: 800;
    text-align: center;
}
.container-counter-sheet td {
    font-size: 1rem;
    background: rgba(11, 20, 36, 0.9);
}
.container-counter-reset-cell {
    text-align: center;
}
.remaining-wrap {
    min-width: 180px;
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
    transition: width 0.2s ease;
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
.counter-reset-btn {
    background: #ffc107;
    border-color: #ffc107;
    color: #1a1a1a;
}
.counter-reset-btn:hover,
.counter-reset-btn:focus {
    background: #ffca2c;
    border-color: #ffca2c;
    color: #111;
}
.setup-bottom-reset-wrap {
    margin-top: 10px;
    display: flex;
    justify-content: center;
}
@media (max-width: 991.98px) {
    .setup-shell {
        max-width: 100%;
    }
    .setup-section-card .card-body {
        padding: 12px;
    }
}
@media (max-width: 767.98px) {
    .setup-header-badge {
        font-size: 0.95rem;
        padding: 8px 18px;
    }
    .setup-compact-table th,
    .setup-compact-table td {
        padding: 0.3rem 0.35rem;
        font-size: 0.95rem;
    }
    .setup-right-panel {
        padding: 8px;
        max-width: 100%;
    }
    .setup-right-panel .form-group {
        margin-bottom: 0.45rem;
    }
    .setup-save-btn {
        margin-top: 0.5rem !important;
    }
    .container-counter-sheet {
        max-width: 100%;
    }
}
</style>

<div class="container-fluid">
    <div class="content-wrapper">
        <div class="setup-shell">
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <h1>Machine Name - {{ $machine->machine_name }}</h1>
                    <div class="setup-header-badge">Machine Setup</div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="setup-section-card">
                <div class="card-body">
                    <h4 class="setup-section-title">Drain Data</h4>
                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center setup-compact-table setup-compact-table-3">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>ML</th>
                                            <th>Created</th>
                                        </tr>
                                    </thead>
                                    <tbody id="drainTableBody">
                                        @forelse($drainRows as $row)
                                            <tr>
                                                <td>{{ ucfirst($row->drain_type ?? '') }}</td>
                                                <td>{{ $row->ml_value ?? '-' }}</td>
                                                <td>{{ $row->created_at }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3">No drain data found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <table class="container-counter-sheet" id="drainCounterWrap" style="display: none;">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Count</th>
                                        <th>Remaining</th>
                                        <th>Last Reset Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $drainCount = (int) ($machine->drain_container_use_count ?? 0);
                                        $drainVolume = $drainRows->first()?->ml_value;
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
                                    <tr>
                                        <td>Drain container</td>
                                        <td id="containerCounterCount">{{ (int) ($machine->drain_container_use_count ?? 0) }}</td>
                                        <td id="containerCounterRemaining" class="remaining-wrap">
                                            <div id="containerCounterRemainingValue" class="remaining-value">{{ $drainRemaining !== null ? $drainRemaining : '-' }}</div>
                                            <div class="remaining-track">
                                                <div id="containerCounterRemainingBar" class="remaining-fill {{ $drainFillClass }}" style="width: {{ $drainPercent !== null ? $drainPercent : 0 }}%;"></div>
                                            </div>
                                        </td>
                                        <td id="containerCounterDate">{{ optional($machine->drain_container_last_reset_at)->format('d M Y H:i') ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="container-counter-reset-cell">
                                            <button type="button" class="btn btn-sm setup-round-btn counter-reset-btn" id="resetContainerCounterBtn">Reset</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-lg-4 setup-right-col">
                            <form id="drainForm" class="setup-right-panel">
                                @csrf
                                <div class="form-group mb-2">
                                    <input type="radio" name="drainOption" id="drainPipe" class="machineRadio toggleable" value="pipe">
                                    <label for="drainPipe" class="ml-1 mb-0">Pipe</label>
                                </div>
                                <div class="form-group mb-2">
                                    <input type="radio" name="drainOption" id="drainContainer" class="machineRadio toggleable" value="container">
                                    <label for="drainContainer" class="ml-1 mb-0">Container</label>
                                </div>
                                <div id="drainMlGroup" style="display: none;">
                                    <div class="input-group mt-2">
                                        <input type="text" class="form-control" name="drain_ml" placeholder="Enter Value">
                                        <div class="input-group-append">
                                            <button class="btn btn-sm btn-facebook" type="button">ml</button>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm mt-3 setup-save-btn" id="saveDrainBtn">Save Drain</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="setup-section-card">
                <div class="card-body">
                    <h4 class="setup-section-title">RODI Data</h4>
                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center setup-compact-table setup-compact-table-3">
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>ML</th>
                                            <th>Created</th>
                                        </tr>
                                    </thead>
                                    <tbody id="rodiTableBody">
                                        @forelse($rodiRows as $row)
                                            <tr>
                                                <td>{{ ucfirst($row->rodi_type ?? '') }}</td>
                                                <td>{{ $row->ml_value ?? '-' }}</td>
                                                <td>{{ $row->created_at }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3">No RODI data found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <table class="container-counter-sheet" id="rodiCounterWrap" style="display: none;">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Count</th>
                                        <th>Remaining</th>
                                        <th>Last Reset Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $rodiCount = (int) ($machine->rodi_container_use_count ?? 0);
                                        $rodiVolume = $rodiRows->first()?->ml_value;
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
                                    <tr>
                                        <td>RODI container</td>
                                        <td id="rodiContainerCounterCount">{{ (int) ($machine->rodi_container_use_count ?? 0) }}</td>
                                        <td id="rodiContainerRemaining" class="remaining-wrap">
                                            <div id="rodiContainerRemainingValue" class="remaining-value">{{ $rodiRemaining !== null ? $rodiRemaining : '-' }}</div>
                                            <div class="remaining-track">
                                                <div id="rodiContainerRemainingBar" class="remaining-fill {{ $rodiFillClass }}" style="width: {{ $rodiPercent !== null ? $rodiPercent : 0 }}%;"></div>
                                            </div>
                                        </td>
                                        <td id="rodiContainerCounterDate">{{ optional($machine->rodi_container_last_reset_at)->format('d M Y H:i') ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="container-counter-reset-cell">
                                            <button type="button" class="btn btn-sm setup-round-btn counter-reset-btn" id="resetRodiCounterBtn">Reset</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-lg-4 setup-right-col">
                            <form id="rodiForm" class="setup-right-panel">
                                @csrf
                                <div class="form-group mb-2">
                                    <input type="radio" name="rodiOption" id="rodiSupply" class="machineRadio toggleable" value="pipe">
                                    <label for="rodiSupply" class="ml-1 mb-0">Supply</label>
                                </div>
                                <div class="form-group mb-2">
                                    <input type="radio" name="rodiOption" id="rodiContainer" class="machineRadio toggleable" value="container">
                                    <label for="rodiContainer" class="ml-1 mb-0">Container</label>
                                </div>
                                <div id="rodiMlGroup" style="display: none;">
                                    <div class="input-group mt-2">
                                        <input type="text" class="form-control" name="rodi_ml" placeholder="Enter Value">
                                        <div class="input-group-append">
                                            <button class="btn btn-sm btn-facebook" type="button">ml</button>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm mt-3 setup-save-btn" id="saveRodiBtn">Save RODI</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="setup-section-card">
                <div class="card-body">
                    <h4 class="setup-section-title">Others Data</h4>
                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped text-center setup-compact-table setup-compact-table-4">
                                    <thead>
                                        <tr>
                                            <th>Clarity</th>
                                            <th>Tem. Test</th>
                                            <th>Alarm</th>
                                            <th>Created</th>
                                        </tr>
                                    </thead>
                                    <tbody id="othersTableBody">
                                        @forelse($otherRows as $row)
                                            <tr>
                                                <td>{{ $row->clarity_test ?? '-' }}</td>
                                                <td>{{ $row->tem_test ?? '-' }}</td>
                                                <td>{{ $row->alarm ?? '-' }}</td>
                                                <td>{{ $row->created_at }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4">No others data found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-4 setup-right-col">
                            <form id="othersForm" class="setup-right-panel">
                                @csrf
                                <div class="form-group mb-2">
                                    <label>Clarity Test</label>
                                    <div class="switch-container text-center">
                                        <label class="switch">
                                            <input type="checkbox" class="toggleSwitch" data-target="claritytest">
                                            <span class="slider"></span>
                                        </label>
                                        <p id="claritytest" class="statusText mt-1 mb-0">OFF</p>
                                    </div>
                                </div>

                                <div class="form-group mb-2">
                                    <label>Tem. Test</label>
                                    <div class="switch-container text-center">
                                        <label class="switch">
                                            <input type="checkbox" class="toggleSwitch" data-target="temtest">
                                            <span class="slider"></span>
                                        </label>
                                        <p id="temtest" class="statusText mt-1 mb-0">OFF</p>
                                    </div>
                                </div>

                                <div class="form-group mb-2">
                                    <label>Alarm</label>
                                    <div class="switch-container text-center">
                                        <label class="switch">
                                            <input type="checkbox" class="toggleSwitch" data-target="alarm">
                                            <span class="slider"></span>
                                        </label>
                                        <p id="alarm" class="statusText mt-1 mb-0">OFF</p>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-primary btn-sm mt-2 setup-save-btn" id="saveOthersBtn">Save Others</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://js.pusher.com/7.2/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>

<script>
$(document).ready(function(){
    const machineId = {{ $machine->id }};
    const macId = "{{ $machine->mac_id }}";
    const macClean = (macId || '').replace(/:/g, '') || 'UNKNOWN';
    const mqttUrl  = "{{ config('services.mqtt.ws_url') ?: 'ws://10.0.0.169:9001' }}";
    const mqttUser = "{{ config('services.mqtt.ws_username') ?: '' }}";
    const mqttPass = "{{ config('services.mqtt.ws_password') ?: '' }}";
    const topicRx = `esp32/heartbeat/${macClean}`;
    const topicTx = `esp32/cmd/${macClean}`;
    const tablesDataUrl = "{{ route('machines.machine-setup.tables-data', $machine->id) }}";
    const resetDrainCounterUrl = "{{ route('machines.container-use.reset-drain', $machine->id) }}";
    const resetRodiCounterUrl = "{{ route('machines.container-use.reset-rodi', $machine->id) }}";
    const reactorCalibrateValue = @json(isset($reactorCalibrate) ? $reactorCalibrate?->value : null);
    const ccCalibrateValue = @json(isset($ccCalibrate) ? $ccCalibrate?->value : null);
    const latestDrain = @json(optional($drainRows->first())->only(['drain_type', 'ml_value']));
    const latestRodi = @json(optional($rodiRows->first())->only(['rodi_type', 'ml_value']));
    const latestOthers = @json(optional($otherRows->first())->only(['clarity_test', 'tem_test', 'alarm']));

    // MQTT client
    let mqttClient;
    try {
        const connectOptions = {
            clientId: `lab360-web-${macClean}-${Math.random().toString(16).slice(2)}`,
            clean: true,
            reconnectPeriod: 3000,
            keepalive: 60,
        };
        if (mqttUser) connectOptions.username = mqttUser;
        if (mqttPass) connectOptions.password = mqttPass;

        mqttClient = mqtt.connect(mqttUrl, connectOptions);
    } catch (e) {
        console.error('MQTT connect error:', e);
    }

    if (mqttClient) {
        mqttClient.on('connect', () => {
            console.log('MQTT connected');
            // Subscribe to heartbeat
            mqttClient.subscribe(topicRx, { qos: 0 }, (err) => {
                if (err) {
                    console.warn('Subscribe error:', err);
                } else {
                    console.log('Subscribed to', topicRx);
                }
            });
        });

        mqttClient.on('reconnect', () => {
            console.log('MQTT reconnecting...');
        });

        mqttClient.on('close', () => {
            console.log('MQTT disconnected');
        });

        mqttClient.on('error', (err) => {
            console.warn('MQTT error:', err?.message || err);
        });

        mqttClient.on('message', (topic, payload) => {
            if (topic === topicRx) {
                const msg = payload ? payload.toString() : '';
                console.log('📥 Heartbeat:', msg);
                // Mark last heartbeat time (used by ack waiters)
                window.__lab360_lastHeartbeatAt = Date.now();
            }
        });
    }


      /* ================= TOGGLEABLE RADIO ================= */
    document.querySelectorAll('.toggleable').forEach(radio => {
        radio.addEventListener('mousedown', function () {
            this.dataset.wasChecked = this.checked ? "true" : "false";
        });

        radio.addEventListener('click', function () {
            if (this.dataset.wasChecked === "true") {
                this.checked = false;
                this.dataset.wasChecked = "false";
                this.dispatchEvent(new Event('change'));
            }
        });
    });

    /* ================= DRAIN ML SHOW/HIDE ================= */
    function updateDrainContainerUI() {
        const group = document.getElementById('drainMlGroup');
        const counterWrap = document.getElementById('drainCounterWrap');
        const selected = document.querySelector('input[name="drainOption"]:checked');
        const isContainer = selected && selected.id === 'drainContainer';

        if (group) {
            group.style.display = isContainer ? 'block' : 'none';
        }
        if (counterWrap) {
            counterWrap.style.display = isContainer ? 'table' : 'none';
        }
    }

    document.querySelectorAll('input[name="drainOption"]').forEach(radio => {
        radio.addEventListener('change', function () {
            updateDrainContainerUI();
        });
    });

    /* ================= RODI ML SHOW/HIDE ================= */
    function updateRodiContainerUI() {
        const group = document.getElementById('rodiMlGroup');
        const counterWrap = document.getElementById('rodiCounterWrap');
        const selected = document.querySelector('input[name="rodiOption"]:checked');
        const isContainer = selected && selected.id === 'rodiContainer';

        if (group) {
            group.style.display = isContainer ? 'block' : 'none';
        }
        if (counterWrap) {
            counterWrap.style.display = isContainer ? 'table' : 'none';
        }
    }

    document.querySelectorAll('input[name="rodiOption"]').forEach(radio => {
        radio.addEventListener('change', function () {
            updateRodiContainerUI();
        });
    });

    function setRemainingVisual(valueElId, barElId, remainingValue, volumeValue) {
        const valueEl = document.getElementById(valueElId);
        const barEl = document.getElementById(barElId);

        if (valueEl) {
            valueEl.textContent = remainingValue === null || remainingValue === undefined ? '-' : String(remainingValue);
        }

        if (!barEl) return;

        const remainingNum = Number(remainingValue);
        const volumeNum = Number(volumeValue);
        if (!Number.isFinite(remainingNum) || !Number.isFinite(volumeNum) || volumeNum <= 0) {
            barEl.style.width = '0%';
            barEl.className = 'remaining-fill is-medium';
            return;
        }

        const pct = Math.max(0, Math.min(100, (remainingNum / volumeNum) * 100));
        barEl.style.width = pct + '%';
        if (pct <= 20) {
            barEl.className = 'remaining-fill is-low';
        } else if (pct <= 50) {
            barEl.className = 'remaining-fill is-medium';
        } else {
            barEl.className = 'remaining-fill is-good';
        }
    }

    function bindCounterResetButton(selector, endpoint, countId, remainingValueId, remainingBarId, dateId, countKey, dateKey, remainingResetValue, volumeValue) {
        $(selector).on('click', function () {
            Swal.fire({
                icon: 'warning',
                title: 'Reset counter?',
                text: 'Are you sure you want to reset container use count?',
                showCancelButton: true,
                confirmButtonText: 'Yes, Reset',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (!result.isConfirmed) return;

                fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                })
                .then((res) => res.json())
                .then((data) => {
                    if (!data || !data.success) {
                        throw new Error('Reset failed');
                    }

                    const countEl = document.getElementById(countId);
                    if (countEl) {
                        countEl.textContent = String(data[countKey] ?? '0');
                    }

                    setRemainingVisual(remainingValueId, remainingBarId, remainingResetValue, volumeValue);

                    const resetDate = data[dateKey]
                        ? new Date(data[dateKey]).toLocaleString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: false,
                        }).replace(',', '')
                        : '-';

                    const dateEl = document.getElementById(dateId);
                    if (dateEl) {
                        dateEl.textContent = resetDate;
                    }

                    Swal.fire({ icon: 'success', title: 'Reset done', text: 'Container counter reset successfully.', timer: 1200, showConfirmButton: false });
                })
                .catch(() => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Could not reset counter.' });
                });
            });
        });
    }

    bindCounterResetButton(
        '#resetContainerCounterBtn',
        resetDrainCounterUrl,
        'containerCounterCount',
        'containerCounterRemainingValue',
        'containerCounterRemainingBar',
        'containerCounterDate',
        'drain_container_use_count',
        'drain_container_last_reset_at',
        latestDrain && latestDrain.ml_value !== undefined ? latestDrain.ml_value : null,
        latestDrain && latestDrain.ml_value !== undefined ? latestDrain.ml_value : null
    );
    bindCounterResetButton(
        '#resetRodiCounterBtn',
        resetRodiCounterUrl,
        'rodiContainerCounterCount',
        'rodiContainerRemainingValue',
        'rodiContainerRemainingBar',
        'rodiContainerCounterDate',
        'rodi_container_use_count',
        'rodi_container_last_reset_at',
        latestRodi && latestRodi.ml_value !== undefined ? latestRodi.ml_value : null,
        latestRodi && latestRodi.ml_value !== undefined ? latestRodi.ml_value : null
    );

    function isOnValue(value) {
        if (typeof value === 'boolean') return value;
        if (typeof value === 'number') return value === 1;
        if (typeof value === 'string') {
            const normalized = value.trim().toLowerCase();
            return normalized === 'on' || normalized === 'true' || normalized === '1';
        }
        return false;
    }

    function updateSwitchStatusText(input) {
        const targetId = input.getAttribute('data-target');
        const status = document.getElementById(targetId);
        if (!status) return;

        if (input.checked) {
            status.textContent = 'ON';
            status.style.color = '#00ff88';
        } else {
            status.textContent = 'OFF';
            status.style.color = '#ff0000';
        }
    }

    function applyInitialValues() {
        if (latestDrain && latestDrain.drain_type) {
            if (String(latestDrain.drain_type).toLowerCase() === 'container') {
                $('#drainContainer').prop('checked', true).trigger('change');
                if (latestDrain.ml_value !== null && latestDrain.ml_value !== undefined) {
                    $('input[name="drain_ml"]').val(latestDrain.ml_value);
                }
            } else if (String(latestDrain.drain_type).toLowerCase() === 'pipe') {
                $('#drainPipe').prop('checked', true).trigger('change');
            }
        }

        if (latestRodi && latestRodi.rodi_type) {
            if (String(latestRodi.rodi_type).toLowerCase() === 'container') {
                $('#rodiContainer').prop('checked', true).trigger('change');
                if (latestRodi.ml_value !== null && latestRodi.ml_value !== undefined) {
                    $('input[name="rodi_ml"]').val(latestRodi.ml_value);
                }
            } else if (String(latestRodi.rodi_type).toLowerCase() === 'pipe') {
                $('#rodiSupply').prop('checked', true).trigger('change');
            }
        }

        const clarityInput = document.querySelector('input[data-target="claritytest"]');
        const temInput = document.querySelector('input[data-target="temtest"]');
        const alarmInput = document.querySelector('input[data-target="alarm"]');

        if (latestOthers && typeof latestOthers === 'object') {
            if (clarityInput) clarityInput.checked = isOnValue(latestOthers.clarity_test);
            if (temInput) temInput.checked = isOnValue(latestOthers.tem_test);
            if (alarmInput) alarmInput.checked = isOnValue(latestOthers.alarm);
        }

        document.querySelectorAll('.toggleSwitch').forEach((input) => {
            updateSwitchStatusText(input);
        });
    }

    document.querySelectorAll('.toggleSwitch').forEach((input) => {
        input.addEventListener('change', function () {
            updateSwitchStatusText(this);
        });
    });

    applyInitialValues();
    updateDrainContainerUI();
    updateRodiContainerUI();


    function safePublish(json) {
        if (!mqttClient || mqttClient.connected !== true) {
            Swal.fire({
                icon: 'error',
                title: 'MQTT not connected',
                text: 'Please wait for MQTT to connect.'
            });
            return;
        }

        mqttClient.publish(topicTx, JSON.stringify(json), { qos: 0, retain: false });
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderDrainRows(rows) {
        const tbody = document.getElementById('drainTableBody');
        if (!tbody) return;

        if (!Array.isArray(rows) || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3">No drain data found.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map((row) => {
            const drainType = escapeHtml((row.drain_type || '').toString());
            const ml = row.ml_value === null || row.ml_value === undefined || row.ml_value === '' ? '-' : escapeHtml(row.ml_value);
            const createdAt = escapeHtml(row.created_at || '');
            return `<tr><td>${drainType ? drainType.charAt(0).toUpperCase() + drainType.slice(1) : ''}</td><td>${ml}</td><td>${createdAt}</td></tr>`;
        }).join('');
    }

    function renderRodiRows(rows) {
        const tbody = document.getElementById('rodiTableBody');
        if (!tbody) return;

        if (!Array.isArray(rows) || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3">No RODI data found.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map((row) => {
            const rodiType = escapeHtml((row.rodi_type || '').toString());
            const ml = row.ml_value === null || row.ml_value === undefined || row.ml_value === '' ? '-' : escapeHtml(row.ml_value);
            const createdAt = escapeHtml(row.created_at || '');
            return `<tr><td>${rodiType ? rodiType.charAt(0).toUpperCase() + rodiType.slice(1) : ''}</td><td>${ml}</td><td>${createdAt}</td></tr>`;
        }).join('');
    }

    function renderOthersRows(rows) {
        const tbody = document.getElementById('othersTableBody');
        if (!tbody) return;

        if (!Array.isArray(rows) || rows.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4">No others data found.</td></tr>';
            return;
        }

        tbody.innerHTML = rows.map((row) => {
            const clarity = escapeHtml(row.clarity_test || '-');
            const tem = escapeHtml(row.tem_test || '-');
            const alarm = escapeHtml(row.alarm || '-');
            const createdAt = escapeHtml(row.created_at || '');
            return `<tr><td>${clarity}</td><td>${tem}</td><td>${alarm}</td><td>${createdAt}</td></tr>`;
        }).join('');
    }

    function refreshThreeTables() {
        fetch(tablesDataUrl, {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        })
        .then((res) => res.json())
        .then((result) => {
            if (result && result.success) {
                renderDrainRows(result.drain_rows || []);
                renderRodiRows(result.rodi_rows || []);
                renderOthersRows(result.other_rows || []);
            }
        })
        .catch(() => {});
    }

    // Wait for a heartbeat message after publishing.
    // Resolves on the next heartbeat within timeout; rejects if none.
    function waitForHeartbeat(timeoutMs = 5000) {
        return new Promise((resolve, reject) => {
            let done = false;

            // If a recent heartbeat already arrived very recently, consider it online
            const recent = window.__lab360_lastHeartbeatAt;
            if (recent && (Date.now() - recent) < 800) {
                done = true; resolve(true); return;
            }

            const handler = (topic, payload) => {
                if (done) return;
                if (topic !== topicRx) return;
                try {
                    // Basic validation: payload exists; treat as ack
                    done = true;
                    mqttClient.removeListener && mqttClient.removeListener('message', handler);
                    resolve(true);
                } catch (_) {
                    // Ignore parse errors and still accept as heartbeat
                    done = true;
                    mqttClient.removeListener && mqttClient.removeListener('message', handler);
                    resolve(true);
                }
            };

            mqttClient.on('message', handler);
            setTimeout(() => {
                if (done) return;
                done = true;
                mqttClient.removeListener && mqttClient.removeListener('message', handler);
                reject(new Error('No heartbeat'));
            }, timeoutMs);
        });
    }

    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function apiPost(url, body) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(body),
        }).then(r => r.json());
    }

    // Save Drain
    $('#saveDrainBtn').click(function () {
        const option = $('input[name="drainOption"]:checked').val();

        if (!option) {
            Swal.fire({ icon: 'warning', title: 'Drain Required', text: 'Please select a Drain option' });
            return;
        }

        let ml_value = null;
        if (option === 'container') {
            const ml = $.trim($('input[name="drain_ml"]').val());
            if (!ml || isNaN(ml) || parseInt(ml) <= 0) {
                Swal.fire({ icon: 'error', title: 'Invalid Value', text: 'Please enter Drain value' });
                return;
            }
            ml_value = parseInt(ml);
        }

        apiPost("{{ route('machines.saveDrain') }}", {
            machine_id: machineId,
            drain_type: option,
            ml_value: ml_value,
        }).then(data => {
            if (data.success) {
                Swal.fire({ icon: 'success', title: 'Saved', text: data.message || 'Drain saved.', timer: 1500, showConfirmButton: false });
                refreshThreeTables();
                // Also notify device via MQTT (fire-and-forget, non-blocking)
                safePublish({ mac: macClean, drain: option === 'pipe' ? { type: 'pipe' } : { type: 'container', ml: ml_value } });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Save failed.' });
            }
        }).catch(() => Swal.fire({ icon: 'error', title: 'Network Error', text: 'Could not reach server.' }));
    });

    // Save RODI
    $('#saveRodiBtn').click(function () {
        const option = $('input[name="rodiOption"]:checked').val();

        if (!option) {
            Swal.fire({ icon: 'warning', title: 'RODI Required', text: 'Please select a RODI option' });
            return;
        }

        let ml_value = null;
        if (option === 'container') {
            const ml = $.trim($('input[name="rodi_ml"]').val());
            if (!ml || isNaN(ml) || parseInt(ml) <= 0) {
                Swal.fire({ icon: 'error', title: 'Invalid Value', text: 'Please enter RODI value' });
                return;
            }
            ml_value = parseInt(ml);
        }

        apiPost("{{ route('machines.saveRodi') }}", {
            machine_id: machineId,
            rodi_type: option,
            ml_value: ml_value,
        }).then(data => {
            if (data.success) {
                Swal.fire({ icon: 'success', title: 'Saved', text: data.message || 'RODI saved.', timer: 1500, showConfirmButton: false });
                refreshThreeTables();
                safePublish({ mac: macClean, rodi: option === 'pipe' ? 'pipe' : { type: 'container', ml: ml_value } });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Save failed.' });
            }
        }).catch(() => Swal.fire({ icon: 'error', title: 'Network Error', text: 'Could not reach server.' }));
    });

    // Save Others
    $('#saveOthersBtn').click(function () {
        const clarity = $('input[data-target="claritytest"]').is(':checked') ? 'ON' : 'OFF';
        const tem     = $('input[data-target="temtest"]').is(':checked')      ? 'ON' : 'OFF';
        const alarm   = $('input[data-target="alarm"]').is(':checked')        ? 'ON' : 'OFF';

        apiPost("{{ route('machines.saveOthers') }}", {
            machine_id: machineId,
            clarity_test: clarity,
            tem_test: tem,
            alarm: alarm,
        }).then(data => {
            if (data.success) {
                Swal.fire({ icon: 'success', title: 'Saved', text: data.message || 'Others saved.', timer: 1500, showConfirmButton: false });
                refreshThreeTables();
                safePublish({ mac: macClean, clarity_test: clarity === 'ON', tem_test: tem === 'ON', alarm: alarm === 'ON' });
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Save failed.' });
            }
        }).catch(() => Swal.fire({ icon: 'error', title: 'Network Error', text: 'Could not reach server.' }));
    });
  });
</script>
@endsection
