@extends('layout.app')
@section('title','Lab360::Settings-Reagent Setup')
@section('content')

<style>
/* New Dark Theme UI */
.setup-container {
    background: #1a1a1a;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 0 12px #000;
}

.setup-title {
    margin-bottom: 20px;
    font-size: 22px;
    color: #fff;
}

.reagent-list {
    margin-bottom: 20px;
    padding: 15px;
    background: #0f0f0f;
    border-radius: 8px;
}

.reagent-list label {
    margin-right: 25px;
    font-size: 18px;
    color: #fff;
    cursor: pointer;
}

.reagent-list input[type="checkbox"] {
    margin-right: 8px;
    cursor: pointer;
    width: 18px;
    height: 18px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(5, 80px);
    gap: 8px;
    margin-bottom: 25px;
    padding: 20px;
    background: #0f0f0f;
    border-radius: 8px;
    justify-content: center;
}

.cell {
    width: 80px;
    height: 80px;
    background: #222;
    border-radius: 8px;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    border: 2px solid #333;
    cursor: pointer;
    user-select: none;
    transition: 0.2s;
    font-size: 18px;
    color: #bbb;
}

.cell:hover:not(.booked):not(.disabled) {
    background: #333;
}

.cell.active {
    background: #db3b3b;
    color: white;
    border-color: #ff5e5e;
}

.cell.booked {
    background: #520202ff;
    color: #fff;
    font-size: 11px;
    cursor: not-allowed;
}

.cell.disabled {
    cursor: not-allowed;
    opacity: 0.5;
}

.save-btn {
    width: 120px;
    padding: 10px 18px;
    background: #0077ff;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 18px;
    cursor: pointer;
    transition: 0.2s;
}

.save-btn:hover {
    background: #0060cc;
}

.custom-modal-width {
    max-width: 800px; 
    width: 100%; 
}

.form-check-label {
    margin-left: 8px; 
    font-weight: 500;
    font-size: 16px;
    cursor: pointer;
}

/* Modal locations styling */
#modalLocationsBody .location-checkbox:checked + .form-check-label,
#modalLocationsBody .location-checkbox:disabled + .form-check-label {
    background-color: #610808ff;
    color: #fff;
    border-radius: 5px;
    padding: 5px 10px;
    display: inline-block;
}

#modalLocationsBody .location-checkbox:disabled + .form-check-label {
    opacity: 0.7;
}
</style>
<div class="container-fluid">
     <div class="content-wrapper">
        <div class="row">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card setup-container">
                    <div class="card-body">
                    <h2 class="setup-title">Machine Name - {{ $machine->machine_name }}</h2>
                    
                    <h3 class="setup-title">Assign Reagents & Locations</h3>
                    
                    <div class="d-flex justify-content-center bd-highlight mb-3">
                           <div class="p-2 bd-highlight col-md-3">
                @php
                                        $assignedTestNames = $machineData->pluck('test_name')->unique()->map(fn($n) => strtolower(trim($n)))->values()->toArray();
                                    @endphp
                                <select class="form-control" id="chooseTest" style="background: #222; color: #fff; border: 2px solid #333;">
                                    <option value="">Select Test</option>
                                        @foreach($tests as $test)
                                            <option value="{{ $test->id }}"
                                                {{ in_array(strtolower(trim($test->name)), $assignedTestNames) ? 'disabled style=color:#666' : '' }}>
                                                {{ $test->name }}{{ in_array(strtolower(trim($test->name)), $assignedTestNames) ? ' (assigned)' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="p-2 bd-highlight col-md-3">
                                    <select class="form-control" id="selectBrand" style="background: #222; color: #fff; border: 2px solid #333;">
                                        <option value="">Select Brand</option>
                                    </select>
                                </div>
                        </div>

                  <!-- Reagent Selection -->
                  <div style="text-align: center;">
                      <div class="reagent-list" id="reagentList" style="display: none; max-width: 400px; margin: 0 auto;">
                          <!-- Reagents will be dynamically loaded here -->
                      </div>
                  </div>

                  <!-- Location Grid -->

                  <div class="grid" id="locationGrid">
                        @foreach($locations as $location)
                            @if(
                                stripos(trim((string) $location->name), 'test location') !== false ||
                                stripos(trim((string) $location->name), 'tesst location') !== false
                            )
                                @continue
                            @endif
                            @php
                                // check if location is assigned in DB
                                $mapping = $machineData->first(function($data) use ($location) {
                                    return in_array($location->id, [
                                        optional($data->reagentALocation)->id,
                                        optional($data->reagentBLocation)->id,
                                        optional($data->reagentCLocation)->id,
                                        optional($data->reagentDLocation)->id,
                                        optional($data->reagentELocation)->id
                                    ]);
                                });
                            @endphp

                            <div class="cell {{ $mapping ? 'booked' : 'disabled' }}" 
                                 id="cell{{ $location->id }}" 
                                 data-location-id="{{ $location->id }}"
                                   data-location-name="{{ $location->name }}"
                                 data-booked="{{ $mapping ? 1 : 0 }}">
                                @if($mapping)
                                    <div style="text-align:center; font-size:11px; font-weight:normal;">
                                        <div><strong>{{ $location->name }}</strong></div>
                                        <div>{{ $mapping->test_name }}</div>
                                        <div>{{ $mapping->brand->name ?? '' }}</div>
                                        @php
                                            $reagentLabel = '';
                                            if(optional($mapping->reagentALocation)->id == $location->id) $reagentLabel = 'R-A';
                                            elseif(optional($mapping->reagentBLocation)->id == $location->id) $reagentLabel = 'R-B';
                                            elseif(optional($mapping->reagentCLocation)->id == $location->id) $reagentLabel = 'R-C';
                                            elseif(optional($mapping->reagentDLocation)->id == $location->id) $reagentLabel = 'R-D';
                                            elseif(optional($mapping->reagentELocation)->id == $location->id) $reagentLabel = 'R-E';
                                        @endphp
                                        <div>{{ $reagentLabel }}</div>
                                    </div>
                                @else
                                    {{ $location->name }}
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <!-- Save Button -->
                    <div style="text-align: center;">
                        <button id="saveAssignment" class="save-btn" style="display: none;">Save</button>
                    </div>
                  
            </div>    
        </div>   
    </div>     

    <div class="container mt-5">
        <h4 class="mb-3">Machine Data List</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="thead-dark">
                    <tr>
                        <th>Test Name</th>
                        <th>Brand</th>
                        <th>Reagent A</th>
                        <th>Reagent B</th>
                        <th>Reagent C</th>
                        <th>Reagent D</th>
                        <th>Reagent E</th>
                       
                        <th style="display:none">Meta</th>
                        <th>Created</th>
                        <th style="display:none">Updated</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="machineDataTableBody">
                    @if(isset($machineData) && $machineData->count() > 0)
                        @foreach($machineData as $data)
                            <tr id="row-{{ $data->id }}">
                                <td>{{ $data->test_name }}</td>
                                <td>{{ $data->brand->name ?? '' }}</td>
                                <td>{{ $data->reagentALocation->name ?? '' }}</td>
                                <td>{{ $data->reagentBLocation->name ?? '' }}</td>
                                <td>{{ $data->reagentCLocation->name ?? '' }}</td>
                                <td>{{ $data->reagentDLocation->name ?? '' }}</td>
                                <td>{{ $data->reagentELocation->name ?? '' }}</td>
                              
                                <td style="display:none">{{ json_encode($data->meta) }}</td>
                                <td>{{ $data->created_at }}</td>
                                <td style="display:none">{{ $data->updated_at }}</td>
                                <td>
                                   <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $data->id }}" data-test-name="{{ e($data->test_name) }}">Delete </button>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="18">No machine data found.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>   

    </div> 
</div>


<!-- Modal -->
<div class="modal fade" id="addReagentModal" tabindex="-1" aria-labelledby="addReagentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form id="assignReagentsForm">
        <div class="modal-header">
          <h5 class="modal-title" id="addReagentModalLabel">Assign Reagents & Locations</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="modalBrandId" name="brand_id">
          <input type="hidden" id="modalTestName" name="test_name">

          <div id="modalReagentsBody"></div>

          <hr>
          <div id="modalLocationsBody" class="d-flex flex-wrap gap-2">
            @foreach($locations as $location)
              @if(
                  stripos(trim((string) $location->name), 'test location') !== false ||
                  stripos(trim((string) $location->name), 'tesst location') !== false
              )
                  @continue
              @endif
              @php
                $used = $machineData->first(function($data) use ($location) {
                    return in_array($location->id, [
                        optional($data->reagentALocation)->id,
                        optional($data->reagentBLocation)->id,
                        optional($data->reagentCLocation)->id,
                        optional($data->reagentDLocation)->id,
                        optional($data->reagentELocation)->id
                    ]);
                });
              @endphp
              <div class="form-check" style="width:100px; text-align:center;">
                <input class="form-check-input location-checkbox" type="checkbox" 
                       value="{{ $location->id }}" 
                       id="location{{ $location->id }}" 
                       {{ $used ? 'checked disabled' : '' }}>
                <label class="form-check-label" for="location{{ $location->id }}">
                  {{ $location->name }}
                </label>
              </div>
            @endforeach
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

@endsection


@section('script')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const mac_id = "{{ $machine->mac_id }}";
    const testSelect = document.getElementById('chooseTest');
    const brandSelect = document.getElementById('selectBrand');
    const reagentList = document.getElementById('reagentList');
    const saveBtn = document.getElementById('saveAssignment');
    const locationGrid = document.getElementById('locationGrid');
    const machineDataTableBody = document.getElementById('machineDataTableBody');
    const machineDataListUrl = "{{ route('machines.setup.data-list', $machine->id) }}";
    
    let selectedReagents = [];
    let selectedLocations = [];
    let currentMapping = {};
    let availableReagents = [];
    let assignedLocations = [];
    let totalReagentsCount = 0;
    let canSelectLocations = false;



    /* ================= MQTT CONFIG ================= */
    const macClean = "{{ str_replace(':','',$machine->mac_id) }}";
    const mqttUrl  = "{{ config('services.mqtt.ws_url') ?: 'ws://10.0.0.169:9001' }}";
    const mqttUser = "{{ config('services.mqtt.ws_username') ?: '' }}";
    const mqttPass = "{{ config('services.mqtt.ws_password') ?: '' }}";
    const topicTx  = `esp32/cmd/${macClean}`;
    const topicRx  = `esp32/heartbeat/${macClean}`;

    let mqttClient = null;

    try {
        const connectOptions = {
            clientId: 'lab360-' + macClean + '-' + Math.random().toString(16).slice(2),
            clean: true,
            reconnectPeriod: 3000
        };
        if (mqttUser) connectOptions.username = mqttUser;
        if (mqttPass) connectOptions.password = mqttPass;

        mqttClient = mqtt.connect(mqttUrl, connectOptions);
    } catch (e) {
        console.error(e);
    }

    if (mqttClient) {
        mqttClient.on('connect', () => {
            console.log('✅ MQTT connected');
            mqttClient.subscribe(topicRx);
        });

        mqttClient.on('message', (topic, payload) => {
            if (topic === topicRx) {
                window.__lab360_setup_lastHeartbeatAt = Date.now();
            }
            console.log('📥 ESP32 ACK:', payload.toString());
        });
    }

    function safePublish(payload) {
        if (!mqttClient || mqttClient.connected !== true) {
            Swal.fire({
                icon: 'error',
                title: 'MQTT',
                text: 'Please connect mqtt'
            });
            return false;
        }

        mqttClient.publish(topicTx, JSON.stringify(payload), {
            qos: 0,
            retain: false
        });

        return true;
    }

    function waitForHeartbeat(timeoutMs = 5000) {
        return new Promise((resolve, reject) => {
            let done = false;
            const recent = window.__lab360_setup_lastHeartbeatAt;

            if (recent && (Date.now() - recent) < 800) {
                resolve(true);
                return;
            }

            const handler = (topic) => {
                if (done || topic !== topicRx) return;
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

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderMachineDataRows(rows) {
        if (!machineDataTableBody) return;

        if (!Array.isArray(rows) || rows.length === 0) {
            machineDataTableBody.innerHTML = '<tr><td colspan="18">No machine data found.</td></tr>';
            return;
        }

        machineDataTableBody.innerHTML = rows.map((row) => {
            const id = Number(row.id || 0);
            const testName = escapeHtml(row.test_name || '');
            const brandName = escapeHtml(row.brand_name || '');
            const reagentA = escapeHtml(row.reagent_a || '');
            const reagentB = escapeHtml(row.reagent_b || '');
            const reagentC = escapeHtml(row.reagent_c || '');
            const reagentD = escapeHtml(row.reagent_d || '');
            const reagentE = escapeHtml(row.reagent_e || '');
            const createdAt = escapeHtml(row.created_at || '');

            return `
                <tr id="row-${id}">
                    <td>${testName}</td>
                    <td>${brandName}</td>
                    <td>${reagentA}</td>
                    <td>${reagentB}</td>
                    <td>${reagentC}</td>
                    <td>${reagentD}</td>
                    <td>${reagentE}</td>
                    <td style="display:none">{}</td>
                    <td>${createdAt}</td>
                    <td style="display:none"></td>
                    <td>
                        <button class="btn btn-danger btn-sm delete-btn" data-id="${id}" data-test-name="${testName}">Delete</button>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function renderLocationGrid(locationCards) {
        const cards = locationCards && typeof locationCards === 'object' ? locationCards : {};

        document.querySelectorAll('#locationGrid .cell').forEach((cell) => {
            const locationId = Number(cell.dataset.locationId || 0);
            const card = cards[String(locationId)] || cards[locationId];

            if (card) {
                const locationName = escapeHtml(card.location_name || cell.dataset.locationName || String(locationId));
                const testName = escapeHtml(card.test_name || '');
                const brandName = escapeHtml(card.brand_name || '');
                const reagentLabel = escapeHtml(card.reagent_label || '');

                cell.classList.remove('active', 'disabled');
                cell.classList.add('booked');
                cell.dataset.booked = '1';
                cell.innerHTML = `
                    <div style="text-align:center; font-size:11px; font-weight:normal;">
                        <div><strong>${locationName}</strong></div>
                        <div>${testName}</div>
                        <div>${brandName}</div>
                        <div>${reagentLabel}</div>
                    </div>
                `;
                return;
            }

            const label = escapeHtml(cell.dataset.locationName || String(locationId));
            cell.classList.remove('booked');
            cell.dataset.booked = '0';
            cell.innerHTML = label;

            if (canSelectLocations) {
                cell.classList.remove('disabled');
            } else {
                cell.classList.remove('active');
                cell.classList.add('disabled');
            }
        });

        selectedLocations = selectedLocations.filter((id) => !(cards[String(id)] || cards[id]));
        updateSaveButton();
    }

    function syncDisabledTestOptions(rows) {
        const assignedNames = new Set(
            (rows || []).map(r => (r.test_name || '').trim().toLowerCase())
        );
        Array.from(testSelect.options).forEach(opt => {
            if (!opt.value) return; // skip placeholder
            const name = opt.textContent.replace(/\s*\(assigned\)\s*$/, '').trim().toLowerCase();
            const isAssigned = assignedNames.has(name);
            opt.disabled = isAssigned;
            // keep label clean
            if (isAssigned && !opt.textContent.includes('(assigned)')) {
                opt.textContent = opt.textContent.trim() + ' (assigned)';
            } else if (!isAssigned) {
                opt.textContent = opt.textContent.replace(/\s*\(assigned\)\s*$/, '').trim();
            }
            opt.style.color = isAssigned ? '#666' : '';
        });
        // If the currently selected test just became assigned, reset the form
        if (testSelect.value) {
            const selected = testSelect.options[testSelect.selectedIndex];
            if (selected && selected.disabled) {
                resetAssignmentUi();
            }
        }
    }

    function refreshMachineDataList() {
        fetch(machineDataListUrl, {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        })
            .then(res => res.json())
            .then(result => {
                if (result && result.success) {
                    renderMachineDataRows(result.data || []);
                    renderLocationGrid(result.location_cards || {});
                    syncDisabledTestOptions(result.data || []);
                }
            })
            .catch(() => {
            });
    }

    function resetAssignmentUi() {
        testSelect.value = '';
        brandSelect.innerHTML = '<option value="">Select Brand</option>';
        reagentList.innerHTML = '';
        reagentList.style.display = 'none';

        selectedReagents = [];
        selectedLocations = [];
        availableReagents = [];
        assignedLocations = [];
        totalReagentsCount = 0;
        canSelectLocations = false;

        document.querySelectorAll('.cell:not(.booked)').forEach(cell => {
            cell.classList.remove('active');
            cell.classList.add('disabled');
        });

        updateSaveButton();
    }

    // Add click handlers to location cells
    document.querySelectorAll('.cell').forEach(cell => {
        cell.addEventListener('click', function() {
            if (this.dataset.booked === '1') return;
            
            // Prevent selection if test and brand not selected
            if (!canSelectLocations) {
                Swal.fire({
                    icon: 'info',
                    title: 'Select Test & Brand First',
                    text: 'Please select a test and brand before choosing locations.',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Remove disabled class and enable interaction
            if (this.classList.contains('disabled')) {
                this.classList.remove('disabled');
            }
            
            this.classList.toggle('active');
            const locationId = parseInt(this.dataset.locationId);
            
            if (this.classList.contains('active')) {
                if (!selectedLocations.includes(locationId)) {
                    selectedLocations.push(locationId);
                }
            } else {
                selectedLocations = selectedLocations.filter(id => id !== locationId);
            }
            
            updateSaveButton();
        });
    });

    function updateSaveButton() {
        // Save button is active only when ALL reagents are selected AND equal number of locations are selected
        if (totalReagentsCount > 0 && 
            selectedReagents.length === totalReagentsCount && 
            selectedLocations.length === totalReagentsCount) {
            saveBtn.style.display = 'inline-block';
        } else {
            saveBtn.style.display = 'none';
        }
    }

    // Test change → load brands
    testSelect.addEventListener('change', function() {
        const testId = this.value;
        const testName = this.options[this.selectedIndex]?.text || '';
        brandSelect.innerHTML = '<option value="">Select Brand</option>';
        reagentList.innerHTML = '';
        reagentList.style.display = 'none';
        selectedReagents = [];
        selectedLocations = [];
        saveBtn.style.display = 'none';
        canSelectLocations = false;
        
        // Reset all location cells to disabled state
        document.querySelectorAll('.cell:not(.booked)').forEach(cell => {
            cell.classList.remove('active');
            cell.classList.add('disabled');
        });
        
        if (!testId) return;

        fetch(`/machines/brands-by-test/${testId}`, { headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => {
                data.forEach(brand => {
                    const option = document.createElement('option');
                    option.value = brand.id;
                    option.textContent = brand.name;
                    brandSelect.appendChild(option);
                });
            });
    });

    // Brand change → load reagents
    brandSelect.addEventListener('change', function() {
        const brandId = this.value;
        const brandName = this.options[this.selectedIndex]?.text || '';
        const testName = testSelect.options[testSelect.selectedIndex]?.text || '';
        
        selectedReagents = [];
        selectedLocations = [];
        saveBtn.style.display = 'none';
        canSelectLocations = false;
        
        // Reset all location cells
        document.querySelectorAll('.cell:not(.booked)').forEach(cell => {
            cell.classList.remove('active');
            cell.classList.add('disabled');
        });
        
        if (!brandId) {
            reagentList.innerHTML = '';
            reagentList.style.display = 'none';
            return;
        }

        fetch(`/machines/brands/${brandId}/reagents?machine_id={{ $machine->id }}`, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(data => {
            reagentList.innerHTML = '';
            availableReagents = data.reagents || [];
            assignedLocations = (data.assignedLocations || []).map(id => parseInt(id));
            totalReagentsCount = availableReagents.length;
            selectedReagents = [];
            selectedLocations = [];
            
            // Enable location selection now that brand is selected
            canSelectLocations = true;
            
            // Remove disabled class from available cells
            document.querySelectorAll('.cell:not(.booked)').forEach(cell => {
                cell.classList.remove('disabled');
            });

            if (availableReagents.length === 0) {
                reagentList.innerHTML = '<p style="color: #bbb;">No reagents found.</p>';
                reagentList.style.display = 'block';
                canSelectLocations = false;
                return;
            }

            // Create reagent checkboxes
            availableReagents.forEach(r => {
                const label = document.createElement('label');
                
                const input = document.createElement('input');
                input.type = 'checkbox';
                input.className = 'reagent';
                input.value = r.id;
                input.dataset.name = r.name;
                
                input.addEventListener('change', function() {
                    if (this.checked) {
                        selectedReagents.push({id: r.id, name: r.name});
                    } else {
                        selectedReagents = selectedReagents.filter(item => item.id !== r.id);
                    }
                    updateSaveButton();
                });
                
                label.appendChild(input);
                label.appendChild(document.createTextNode(' ' + r.name));
                reagentList.appendChild(label);
            });
            
            reagentList.style.display = 'block';
            updateSaveButton();
        });
    });

    // Save button handler
    saveBtn.addEventListener('click', function() {

        if (selectedReagents.length !== totalReagentsCount) {
            Swal.fire('Warning', 'Please select all reagents', 'warning');
            return;
        }

        if (selectedLocations.length !== totalReagentsCount) {
            Swal.fire('Warning', 'Please select equal number of locations', 'warning');
            return;
        }

        const machineId = {{ $machine->id }};
        const brandId   = parseInt(brandSelect.value);
        // strip any "(assigned)" suffix that may have been added to the option text
        const testName  = (testSelect.options[testSelect.selectedIndex].text || '')
                            .replace(/\s*\(assigned\)\s*$/i, '').trim();

        // build mappings as { reagentId: locationId } expected by the controller
        const mappings = {};
        selectedReagents.forEach((reagent, index) => {
            mappings[reagent.id] = selectedLocations[index];
        });

        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving…';

        fetch('/machines/save-reagent-location', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: JSON.stringify({
                machine_id: machineId,
                test_name: testName,
                brand_id: brandId,
                mappings: mappings,
            }),
        })
        .then(res => res.json())
        .then(data => {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save';
            if (data.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Saved', text: data.message || 'Reagent setup saved.', timer: 1800, showConfirmButton: false });
                resetAssignmentUi();
                refreshMachineDataList();
            } else {
                Swal.fire({ icon: 'error', title: 'Save Failed', text: data.message || 'Could not save. Check inputs.' });
            }
        })
        .catch(() => {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save';
            Swal.fire({ icon: 'error', title: 'Network Error', text: 'Could not reach server. Please try again.' });
        });
    });


    // Delete record
    $(document).on('click', '.delete-btn', function () {
        const id = $(this).data('id');
        const testName = String($(this).data('test-name') || '').trim();

        Swal.fire({
            title: 'Are you sure?',
            text: `Delete "${testName}" mapping?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            confirmButtonColor: '#d33',
        }).then(result => {
            if (!result.isConfirmed) return;

            fetch(`/machines/data/${id}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Deleted', text: data.message || 'Record removed.', timer: 1800, showConfirmButton: false });
                    refreshMachineDataList();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Delete failed.' });
                }
            })
            .catch(() => {
                Swal.fire({ icon: 'error', title: 'Network Error', text: 'Could not reach server. Please try again.' });
            });
        });
    });

    refreshMachineDataList();
    setInterval(refreshMachineDataList, 5000);

});

</script>


@endsection

