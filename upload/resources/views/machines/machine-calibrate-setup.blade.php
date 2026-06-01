@extends('layout.app')
@section('title', 'Lab360::Settings-Machine Calibrate Setup')
@section('content')
<div class="container-fluid">
    <div class="content-wrapper">

        {{-- Page Heading --}}
        <div class="row justify-content-center mb-3">
            <div class="col-12 text-center">
                <h1 class="mb-2">Machine Name - {{ $machine->machine_name }}</h1>
                <span class="badge bg-dark px-4 py-2" style="font-size:1rem;">Machine Calibrate</span>
            </div>
        </div>

        {{-- Two Calibrate Cards --}}
        <div class="row justify-content-center">

            {{-- Reactor Calibrate Card --}}
            <div class="col-md-6 col-lg-5 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <span class="badge bg-dark px-4 py-2" style="font-size:0.95rem;">Reactor Calibrate</span>
                        </div>

                        <h6 class="fw-bold mb-2">present Status</h6>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Value</th>
                                        <th>Last Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($reactorData)
                                    <tr id="reactorRow-{{ $reactorData->id }}">
                                        <td id="reactorValue">{{ $reactorData->value }}</td>
                                        <td id="reactorDate">{{ $reactorData->updated_at->format('d M, Y H:i') }}</td>
                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="2" class="text-center">No data available</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <form id="reactorCalibrateForm" method="POST" action="{{ route('machines.reactor-calibrate.save', $machine->id) }}">
                            @csrf
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong>Calibration</strong>
                                <button type="button" class="btn btn-danger btn-sm" id="startReactorBtn">Start</button>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <strong>Value</strong>
                                <div class="input-group" style="max-width:220px;">
                                    <input type="text" name="reactor_value" class="form-control" placeholder="Enter Value" aria-label="Reactor Value">
                                    <div class="input-group-append">
                                        <button class="btn btn-sm btn-facebook" type="button">ml</button>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-block">Save Reactor</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- CC Calibrate Card --}}
            <div class="col-md-6 col-lg-5 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <span class="badge bg-dark px-4 py-2" style="font-size:0.95rem;">CC Calibrate</span>
                        </div>

                        <h6 class="fw-bold mb-2">present Status</h6>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Value</th>
                                        <th>Last Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($ccData)
                                    <tr id="ccRow-{{ $ccData->id }}">
                                        <td id="ccValue">{{ $ccData->value }}</td>
                                        <td id="ccDate">{{ $ccData->updated_at->format('d M, Y H:i') }}</td>
                                    </tr>
                                    @else
                                    <tr>
                                        <td colspan="2" class="text-center">No data available</td>
                                    </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <form id="ccCalibrateForm" method="POST" action="{{ route('machines.cc-calibrate.save', $machine->id) }}">
                            @csrf
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong>Calibration</strong>
                                <button type="button" class="btn btn-danger btn-sm" id="startCcBtn">Start</button>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <strong>Value</strong>
                                <div class="input-group" style="max-width:220px;">
                                    <input type="text" name="cc_value" class="form-control" placeholder="Enter Value" aria-label="CC Value">
                                    <div class="input-group-append">
                                        <button class="btn btn-sm btn-facebook" type="button">ml</button>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-block">Save CC</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>

<script>
/* ===========================
   MQTT BASIC SETUP
=========================== */
const macId     = "{{ $machine->mac_id }}";
const deviceId  = macId.replace(/:/g, '');
const mqttUrl  = "{{ config('services.mqtt.ws_url') ?: 'ws://10.0.0.169:9001' }}";
const mqttUser = "{{ config('services.mqtt.ws_username') ?: '' }}";
const mqttPass = "{{ config('services.mqtt.ws_password') ?: '' }}";
const topicCmd  = `esp32/cmd/${deviceId}`;
const topicHb   = `esp32/heartbeat/${deviceId}`;

let mqttClient    = null;
let mqttConnected = false;

try {
    const connectOptions = {
        clientId: `web-calibrate-${deviceId}-${Math.random().toString(16).slice(2)}`,
        clean: true,
        reconnectPeriod: 3000,
        keepalive: 60
    };
    if (mqttUser) connectOptions.username = mqttUser;
    if (mqttPass) connectOptions.password = mqttPass;

    mqttClient = mqtt.connect(mqttUrl, connectOptions);

    mqttClient.on('connect', () => {
        mqttConnected = true;
        console.log('âœ… MQTT Connected');
        mqttClient.subscribe(topicHb, { qos: 0 });
    });

    mqttClient.on('reconnect', () => {
        console.log('ðŸ”„ MQTT Reconnecting...');
    });

    mqttClient.on('close', () => {
        mqttConnected = false;
        console.log('âŒ MQTT Disconnected');
    });

    mqttClient.on('error', (err) => {
        mqttConnected = false;
        console.warn('MQTT Error:', err);
    });

    mqttClient.on('message', (topic) => {
        if (topic === topicHb) {
            window.__lab360_cal_lastHeartbeatAt = Date.now();
        }
    });

} catch (e) {
    mqttConnected = false;
    console.error('MQTT init failed', e);
}
</script>

<script>
/* ===========================
   COMMON MQTT CHECK
=========================== */
function ensureMqttConnected() {
    if (!mqttClient || !mqttConnected) {
        Swal.fire({
            icon: 'warning',
            title: 'Please connect MQTT',
            text: 'MQTT connection is not active'
        });
        return false;
    }
    return true;
}

function waitForHeartbeat(timeoutMs = 3000) {
    return new Promise((resolve, reject) => {
        let done = false;
        const recent = window.__lab360_cal_lastHeartbeatAt;
        if (recent && (Date.now() - recent) < 800) {
            resolve(true);
            return;
        }

        const handler = (topic) => {
            if (done || topic !== topicHb) return;
            done = true;
            mqttClient.removeListener && mqttClient.removeListener('message', handler);
            resolve(true);
        };

        mqttClient.on('message', handler);
        setTimeout(() => {
            if (done) return;
            done = true;
            mqttClient.removeListener && mqttClient.removeListener('message', handler);
            reject(new Error('machine not found , retry'));
        }, timeoutMs);
    });
}
</script>

<script>
/* ===========================
   START REACTOR
=========================== */
$('#startReactorBtn').on('click', function () {

    if (!ensureMqttConnected()) return;

    const payload = {
        type: 'START_REACTOR_CALIBRATE',
        machine_id: "{{ $machine->id }}"
    };

    mqttClient.publish(topicCmd, JSON.stringify(payload), {}, function (err) {
        if (err) {
            Swal.fire('Error', 'Failed to start reactor', 'error');
        } else {
            waitForHeartbeat(3000)
                .then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Reactor Started',
                        timer: 1200,
                        showConfirmButton: false
                    });
                })
                .catch(() => {
                    Swal.fire('Error', 'machine not found , retry', 'error');
                });
        }
    });
});
</script>

<script>
/* ===========================
   START CC
=========================== */
$('#startCcBtn').on('click', function () {

    if (!ensureMqttConnected()) return;

    const payload = {
        type: 'START_CC_CALIBRATE',
        machine_id: "{{ $machine->id }}"
    };

    mqttClient.publish(topicCmd, JSON.stringify(payload), {}, function (err) {
        if (err) {
            Swal.fire('Error', 'Failed to start CC', 'error');
        } else {
            waitForHeartbeat(3000)
                .then(() => {
                    Swal.fire({
                        icon: 'success',
                        title: 'CC Started',
                        timer: 1200,
                        showConfirmButton: false
                    });
                })
                .catch(() => {
                    Swal.fire('Error', 'machine not found , retry', 'error');
                });
        }
    });
});
</script>

<script>
/* ===========================
   SAVE REACTOR VALUE
=========================== */
$('#reactorCalibrateForm').on('submit', function (e) {
    e.preventDefault();

    const value = $('input[name="reactor_value"]').val();
    if (!value) {
        Swal.fire('Error', 'Enter reactor value', 'warning');
        return;
    }

    // Save to DB via AJAX
    $.ajax({
        url: "{{ route('machines.reactor-calibrate.save', $machine->id) }}",
        method: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            reactor_value: value
        },
        success: function (res) {
            // Also publish MQTT if connected
            if (mqttClient && mqttConnected) {
                const payload = {
                    type: 'SAVE_REACTOR_CALIBRATE',
                    machine_id: "{{ $machine->id }}",
                    value: value
                };
                mqttClient.publish(topicCmd, JSON.stringify(payload));
            }
            Swal.fire({
                icon: 'success',
                title: 'Reactor Value Saved',
                timer: 1200,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        },
        error: function (xhr) {
            const msg = xhr.responseJSON?.message || 'Failed to save reactor value';
            Swal.fire('Error', msg, 'error');
        }
    });
});
</script>

<script>
/* ===========================
   SAVE CC VALUE
=========================== */
$('#ccCalibrateForm').on('submit', function (e) {
    e.preventDefault();

    const value = $('input[name="cc_value"]').val();
    if (!value) {
        Swal.fire('Error', 'Enter CC value', 'warning');
        return;
    }

    // Save to DB via AJAX
    $.ajax({
        url: "{{ route('machines.cc-calibrate.save', $machine->id) }}",
        method: 'POST',
        data: {
            _token: "{{ csrf_token() }}",
            cc_value: value
        },
        success: function (res) {
            // Also publish MQTT if connected
            if (mqttClient && mqttConnected) {
                const payload = {
                    type: 'SAVE_CC_CALIBRATE',
                    machine_id: "{{ $machine->id }}",
                    value: value
                };
                mqttClient.publish(topicCmd, JSON.stringify(payload));
            }
            Swal.fire({
                icon: 'success',
                title: 'CC Value Saved',
                timer: 1200,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        },
        error: function (xhr) {
            const msg = xhr.responseJSON?.message || 'Failed to save CC value';
            Swal.fire('Error', msg, 'error');
        }
    });
});
</script>
@endsection




