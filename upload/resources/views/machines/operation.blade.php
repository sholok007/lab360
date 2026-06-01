@extends('layout.app')
@section('title', 'Lab360::Machine Operation-Auto Test Schedule')

@section('content')
<style>
.schedule-container {
  background: #fff;
  border-radius: 10px;
  padding: 25px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.schedule-container h2 {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 20px;
  text-align: center;
}
.scheduled-history-title {
  color: #007bff;
}
.form-row {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
  margin-bottom: 20px;
}
.manual-test-card,
.auto-test-card {
  width: 100%;
  max-width: 520px;
  margin: 0 auto;
  border: 0;
  box-shadow: none;
}
.manual-test-card .form-row,
.auto-test-card .form-row {
  padding: 20px 10px !important;
}
.manual-test-form {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 14px;
  width: 100%;
}
.manual-test-select-wrap,
.manual-test-button-wrap {
  width: 100%;
  display: flex;
  justify-content: center;
}
.manual-test-card select,
.auto-test-card select {
  width: 100%;
  max-width: 360px;
}
.manual-test-form .btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
}
.manual-test-card button,
.auto-test-card button {
  align-self: center;
}
.days {
  justify-content: center;
  width: 100%;
  max-width: 500px;
  gap: 8px 12px;
}
.days label {
  margin-right: 0;
  font-size: 14px;
}
.days input {
  margin-right: 4px;
}
.schedule-time-input {
  width: 150px;
}
.daily-scheduler-title {
  margin: 4px 0 0;
  font-size: 18px;
  font-weight: 700;
  color: #ffffff;
  text-align: center;
}
.daily-scheduler-wrap {
  width: 100%;
  max-width: 780px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}
.daily-scheduler {
  width: 100%;
  max-width: 780px;
  height: 280px;
  margin: 0 auto;
  background: #ffffff;
  border: 1px solid #ccc;
  overflow-y: auto;
  overflow-x: auto;
  border-radius: 8px;
}
.ds-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
}
.ds-table thead {
  position: sticky;
  top: 0;
  z-index: 2;
  background: #2b7de9;
  color: #fff;
}
.ds-th {
  padding: 6px 8px;
  text-align: center;
  font-weight: 600;
  border: 1px solid #1a5cbf;
  white-space: nowrap;
}
.ds-th:first-child {
  min-width: 60px;
  text-align: left;
  padding-left: 10px;
}
.ds-td {
  padding: 4px 6px;
  border: 1px solid #e0e0e0;
  text-align: center;
  height: 34px;
}
.ds-td-time {
  font-weight: 600;
  min-width: 56px;
  color: #212529;
  white-space: nowrap;
  text-align: left;
  padding-left: 10px;
}
.ds-day-cell {
  cursor: pointer;
  min-width: 38px;
  transition: background 0.12s;
}
.ds-day-cell:hover {
  background: #ddeeff;
}
.ds-day-cell.active {
  background: #3498db;
}
.ds-day-cell.booked {
  background: #28a745;
  color: #fff;
  font-size: 10px;
  font-weight: 600;
  white-space: normal;
  word-break: break-word;
  cursor: default;
  line-height: 1.2;
  padding: 2px 4px;
}
.ds-day-cell.pending {
  background: #ffc107;
  color: #212529;
  font-weight: 700;
  box-shadow: inset 0 0 0 2px #e0a800;
}
.ds-td-actions {
  white-space: nowrap;
  min-width: 110px;
}
.ds-row.active .ds-td-time {
  color: #2b7de9;
  font-weight: 700;
}
.slot-btn {
  border: none;
  border-radius: 4px;
  color: #fff;
  font-size: 11px;
  padding: 2px 7px;
  cursor: pointer;
  line-height: 1.4;
  margin: 0 2px;
}
.slot-btn-edit {
  background: #2b7de9;
}
.slot-btn-delete {
  background: #dc3545;
}
#saveBtn {
  display: block;
  margin: 0 auto;
  padding: 10px 30px;
  font-size: 16px;
  border: none;
  background: #2ecc71;
  color: white;
  border-radius: 6px;
  cursor: pointer;
}
#saveBtn:hover {
  background: #27ae60;
}
.schedule-history-wrap {
  width: 100%;
  max-width: 420px;
  margin: 0 auto;
}
#alarmList li, #historyList li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: #f8f9fa;
  border-radius: 6px;
  padding: 10px;
  margin-bottom: 8px;
  color: #212529 !important;
}
#alarmList li *, #historyList li * {
  color: #212529 !important;
}
.scheduled-title {
  color: #0d6efd !important;
  font-weight: 600;
}
#alarmList button {
  border: none;
  background: #dc3545;
  color: white;
  border-radius: 4px;
  padding: 4px 10px;
  cursor: pointer;
}
@media (max-width: 576px) {
  .days {
    max-width: 100%;
  }

  .daily-scheduler {
    max-width: 100%;
    height: 240px;
  }

  .schedule-history-wrap {
    max-width: 100%;
  }
}
</style>

<div class="container-fluid">
  <div class="content-wrapper">
    <div class="row justify-content-center">
      <div class="col-md-12 text-center">
        <h1>Machine Name - {{ $machine->machine_name }}</h1>
      </div>

      <!-- Manual Test -->
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body d-flex justify-content-center">
            @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card col-md-6 manual-test-card">
              <h2>Manual Test</h2>
              <div class="form-row p-5 manual-test-form">
                <div class="manual-test-select-wrap">
                  <select id="manualTestSelect" class="form-control col-md-12">
                    <option value="">Select Test Name</option>
                    @foreach($tests as $test)
                      <option value="{{ $test->id }}" data-name="{{ $test->name }}">{{ $test->name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="manual-test-button-wrap">
                  <button class="btn btn-success" id="runTestBtn" type="button">Run</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Auto Test Schedule -->
      <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            @if(session('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="col-md-12 auto-test-card">
              <h2>Auto Test Schedule</h2>

              <div class="form-row p-5">
                <select id="scheduleTestName" class="form-control col-md-3">
                  <option value="">Select Test Name</option>
                  @foreach($tests as $test)
                    <option value="{{ $test->name }}">{{ $test->name }}</option>
                  @endforeach
                </select>

                <div class="days d-flex flex-wrap">
                  <label><input type="checkbox" value="Sun"> Sun</label>
                  <label><input type="checkbox" value="Mon"> Mon</label>
                  <label><input type="checkbox" value="Tue"> Tue</label>
                  <label><input type="checkbox" value="Wed"> Wed</label>
                  <label><input type="checkbox" value="Thu"> Thu</label>
                  <label><input type="checkbox" value="Fri"> Fri</label>
                  <label><input type="checkbox" value="Sat"> Sat</label>
                </div>

                <input type="time" id="alarmTime" class="form-control schedule-time-input">

                <div class="daily-scheduler-wrap">
                  <h3 class="daily-scheduler-title">Daily Scheduler</h3>
                  <div class="daily-scheduler">
                    <table class="ds-table">
                      <thead>
                        <tr>
                          <th class="ds-th">Time</th>
                          <th class="ds-th">Sun</th>
                          <th class="ds-th">Mon</th>
                          <th class="ds-th">Tue</th>
                          <th class="ds-th">Wed</th>
                          <th class="ds-th">Thu</th>
                          <th class="ds-th">Fri</th>
                          <th class="ds-th">Sat</th>
                          <th class="ds-th">Actions</th>
                        </tr>
                      </thead>
                      <tbody id="timeline"></tbody>
                    </table>
                  </div>
                  <button id="saveBtn" type="button">Save Schedule</button>
                </div>

                <button class="btn btn-success btn-sm" onclick="addAlarm()">Add Test</button>
              </div>

              <div class="col-md-12 text-center schedule-history-wrap">
                <h4 class="mt-4 scheduled-history-title">Scheduled Tests <br/>History</h4>
                <ul id="historyList"></ul>
              </div>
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
<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>

<script>
// ================= MQTT Setup =================
const macId    = "{{ $machine->mac_id }}";
const deviceId = macId.replace(/:/g, '');
const mqttUrl  = "{{ config('services.mqtt.ws_url') ?: 'ws://10.0.0.169:9001' }}";
const mqttUser = "{{ config('services.mqtt.ws_username') ?: '' }}";
const mqttPass = "{{ config('services.mqtt.ws_password') ?: '' }}";
const topicCmd = `esp32/cmd/${deviceId}`;
const topicHb  = `esp32/heartbeat/${deviceId}`;
const scheduleIndexUrl = "{{ route('autoTest.index', $machine->id) }}";
const containerUseIncrementUrl = "{{ route('machines.container-use.increment', $machine->id) }}";

let mqttClient = null;
let mqttReady  = false;

try {
    const connectOptions = {
        clientId: `web-operation-${deviceId}-${Math.random().toString(16).slice(2)}`,
        clean: true,
        reconnectPeriod: 3000
    };
    if (mqttUser) connectOptions.username = mqttUser;
    if (mqttPass) connectOptions.password = mqttPass;

    mqttClient = mqtt.connect(mqttUrl, connectOptions);

    mqttClient.on('connect', () => {
      mqttReady = true;
      mqttClient.subscribe(topicHb, { qos: 0 });
      console.log('✅ MQTT Connected');
    });
    mqttClient.on('close', () => { 
        mqttReady = false; 
        console.log('❌ MQTT Disconnected'); 
    });
    mqttClient.on('error', () => {
      mqttReady = false;
    });

    mqttClient.on('message', (topic) => {
      if (topic === topicHb) {
        window.__lab360_operation_lastHeartbeatAt = Date.now();
      }
    });

} catch(e) { mqttReady = false; }

function ensureMqtt() {
    if (!mqttClient || !mqttReady) {
        Swal.fire({ icon:'warning', title:'Please connect MQTT', text:'MQTT connection is not active' });
        return false;
    }
    return true;
}

function waitForHeartbeat(timeoutMs = 3000) {
  return new Promise((resolve, reject) => {
    let done = false;
    const recent = window.__lab360_operation_lastHeartbeatAt;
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

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function formatScheduleTime(timeValue) {
  const raw = String(timeValue ?? '').trim();
  if (!raw) return '';
  return raw.length >= 5 ? raw.slice(0, 5) : raw;
}

function renderScheduleList(items) {
  const list = document.getElementById('historyList');
  if (!list) return;

  if (!Array.isArray(items) || items.length === 0) {
    list.innerHTML = '<li><div><small>No schedule found</small></div></li>';
    refreshSchedulerFromDB([]);
    return;
  }

  const groupedMap = new Map();
  items.forEach((item) => {
    const testNameRaw = String(item.test_name || 'N/A');
    const alarmTimeRaw = formatScheduleTime(item.alarm_time);
    const key = `${testNameRaw}||${alarmTimeRaw}`;

    if (!groupedMap.has(key)) {
      groupedMap.set(key, {
        test_name: testNameRaw,
        alarm_time: alarmTimeRaw,
        ids: [],
        days: new Set(),
      });
    }

    const group = groupedMap.get(key);
    const scheduleId = Number(item.id || 0);
    if (scheduleId) {
      group.ids.push(scheduleId);
    }

    if (Array.isArray(item.days)) {
      item.days.forEach((day) => group.days.add(String(day)));
    }
  });

  const dayOrder = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  const groupedItems = Array.from(groupedMap.values());

  list.innerHTML = groupedItems.map((group) => {
    const testName = escapeHtml(group.test_name || 'N/A');
    const alarmTime = escapeHtml(group.alarm_time || 'N/A');
    const sortedDays = dayOrder.filter((day) => group.days.has(day));
    const daysText = escapeHtml(sortedDays.length ? sortedDays.join(', ') : 'N/A');
    const idsText = group.ids.join(',');

    return `
      <li data-ids="${idsText}">
        <div>
          <strong>${testName}</strong> - ${alarmTime}<br>
          <small>${daysText}</small>
        </div>
        <button type="button" class="btn btn-danger btn-sm delete-schedule-btn"
          data-ids="${idsText}"
          data-test-name="${testName}"
          data-alarm-time="${alarmTime}">Delete</button>
      </li>
    `;
  }).join('');
  refreshSchedulerFromDB(items);
}

function refreshSchedulerFromDB(items) {
  // Clear all existing booked highlights
  document.querySelectorAll('#timeline .ds-day-cell.booked').forEach(function (td) {
    td.classList.remove('booked');
    td.innerText = '';
    td.title = '';
  });

  // Clear pending selection when grid refreshes from server
  document.querySelectorAll('#timeline .ds-day-cell.pending').forEach(function (td) {
    td.classList.remove('pending');
  });

  if (!Array.isArray(items)) return;

  items.forEach(function (item) {
    const time = formatScheduleTime(item.alarm_time);
    const days = Array.isArray(item.days) ? item.days : [];
    const testName = String(item.test_name || '');

    const row = document.querySelector('#timeline .ds-row[data-time="' + time + '"]');
    if (!row) return;

    days.forEach(function (day) {
      const dayCell = row.querySelector('.ds-day-cell[data-day="' + day + '"]');
      if (!dayCell) return;
      dayCell.classList.remove('active');
      dayCell.classList.add('booked');
      dayCell.innerText = testName;
      dayCell.title = testName;
    });
  });
}

function loadScheduleList() {
  fetch(scheduleIndexUrl, {
    method: 'GET',
    headers: { 'Accept': 'application/json' }
  })
    .then((response) => response.json())
    .then((result) => {
      if (result && result.success) {
        renderScheduleList(result.data || []);
      } else {
        renderScheduleList([]);
      }
    })
    .catch(() => {
      renderScheduleList([]);
    });
}

function updateSelectionInputsFromPending() {
  const pendingCells = Array.from(document.querySelectorAll('#timeline .ds-day-cell.pending'));
  const alarmTimeInput = document.getElementById('alarmTime');

  if (!pendingCells.length) {
    if (alarmTimeInput) {
      alarmTimeInput.value = '';
    }
    document.querySelectorAll('.days input').forEach(function (checkbox) {
      checkbox.checked = false;
    });
    return;
  }

  const latestCell = pendingCells[pendingCells.length - 1];
  const latestRow = latestCell.closest('.ds-row');
  const time = latestRow ? latestRow.dataset.time || '' : '';
  const day = latestCell.dataset.day || '';

  if (alarmTimeInput) {
    alarmTimeInput.value = time;
  }

  document.querySelectorAll('.days input').forEach(function (checkbox) {
    checkbox.checked = checkbox.value === day;
  });
}

(function initializeDailyScheduler() {
  const tbody = document.getElementById('timeline');
  const saveBtn = document.getElementById('saveBtn');

  if (!tbody || !saveBtn) return;

  const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
  const totalSlots = 96;

  if (!tbody.children.length) {
    for (let i = 0; i < totalSlots; i++) {
      const hour = Math.floor(i / 4);
      const min = (i % 4) * 15;
      const time = String(hour).padStart(2, '0') + ':' + String(min).padStart(2, '0');

      const tr = document.createElement('tr');
      tr.className = 'ds-row';
      tr.dataset.time = time;
      tr.dataset.task = '';

      // Time cell
      const tdTime = document.createElement('td');
      tdTime.className = 'ds-td ds-td-time';
      tdTime.innerText = time;
      tr.appendChild(tdTime);

      // 7 day cells
      dayNames.forEach(function (day) {
        const tdDay = document.createElement('td');
        tdDay.className = 'ds-td ds-day-cell';
        tdDay.dataset.day = day;
        tdDay.addEventListener('click', function () {
          if (tdDay.classList.contains('booked')) return;

          if (tdDay.classList.contains('pending')) {
            tdDay.classList.remove('pending');
          } else {
            tdDay.classList.add('pending');
          }

          updateSelectionInputsFromPending();
        });
        tr.appendChild(tdDay);
      });

      // Actions cell
      const tdActions = document.createElement('td');
      tdActions.className = 'ds-td ds-td-actions';

      const editBtn = document.createElement('button');
      editBtn.type = 'button';
      editBtn.className = 'slot-btn slot-btn-edit';
      editBtn.innerText = 'Edit';
      editBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        const name = prompt('Task for ' + time, tr.dataset.task || '');
        if (name === null) return;
        const normalized = String(name).trim();
        tr.dataset.task = normalized;
        if (normalized) {
          tr.classList.add('active');
          tdTime.title = normalized;
        } else {
          tr.classList.remove('active');
          tdTime.title = '';
        }
      });

      const deleteBtn = document.createElement('button');
      deleteBtn.type = 'button';
      deleteBtn.className = 'slot-btn slot-btn-delete';
      deleteBtn.innerText = 'Delete';
      deleteBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        tr.dataset.task = '';
        tr.classList.remove('active');
        tr.querySelectorAll('.ds-day-cell.active').forEach(function (td) {
          td.classList.remove('active');
        });
        tdTime.title = '';
      });

      tdActions.appendChild(editBtn);
      tdActions.appendChild(deleteBtn);
      tr.appendChild(tdActions);

      tbody.appendChild(tr);
    }
  }

  saveBtn.onclick = function () {
    const rows = document.querySelectorAll('#timeline .ds-row');
    const schedule = [];

    rows.forEach(function (row) {
      const activeDays = [];
      row.querySelectorAll('.ds-day-cell.active').forEach(function (td) {
        activeDays.push(td.dataset.day);
      });
      if (activeDays.length > 0 || row.dataset.task) {
        schedule.push({
          time: row.dataset.time || '',
          task: row.dataset.task || '',
          days: activeDays,
        });
      }
    });

    console.log(schedule);
    alert('Schedule saved! Check console.');
  };
})();

// ================= Manual Test =================
$('#runTestBtn').on('click', function () {
    const selectEl = document.getElementById('manualTestSelect');
    const testId   = selectEl ? selectEl.value : '';
    const testName = selectEl ? (selectEl.options[selectEl.selectedIndex]?.getAttribute('data-name') || '') : '';

    if (!testId) {
        Swal.fire('Error','Select Test Name','warning'); 
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('{{ route("machines.menual-test.run", $machine->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            test_id: testId,
            test_name: testName
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.ok) {
            Swal.fire('Success', 'Manual Test sent to ESP32', 'success');
      } else if (result.code === 'COUNTER_RESET_REQUIRED') {
        Swal.fire({
          icon: 'warning',
          title: 'Reset Required',
          text: result.error || 'Remaining volume is empty. Please reset counter.',
          confirmButtonText: 'OK'
        });
        } else {
            Swal.fire('Error', result.error || 'Failed to send test command', 'error');
        }
    })
    .catch(() => {
        Swal.fire('Error', 'Request failed. Please try again.', 'error');
    });
});

// ================= Auto Test Schedule =================
function addAlarm() {
    const testName  = document.getElementById('scheduleTestName').value;
    const pendingCells = Array.from(document.querySelectorAll('#timeline .ds-day-cell.pending'));

    if (!testName) {
        Swal.fire('Error','Select Test Name','warning');
        return;
    }

    if (pendingCells.length === 0) {
        Swal.fire('Error','Select at least one empty slot from Daily Scheduler','warning');
        return;
    }

    const slotPayloads = [];
    const uniqueKeys = new Set();
    let hasBookedConflict = false;

    pendingCells.forEach((cell) => {
      if (cell.classList.contains('booked')) {
        hasBookedConflict = true;
        return;
      }

      const row = cell.closest('.ds-row');
      const time = row ? row.dataset.time || '' : '';
      const day = cell.dataset.day || '';
      const key = `${time}|${day}`;

      if (!time || !day || uniqueKeys.has(key)) {
        return;
      }

      uniqueKeys.add(key);
      slotPayloads.push({
        alarm_time: time,
        days: [day],
      });
    });

    if (hasBookedConflict) {
      Swal.fire('Error', 'One or more selected slots are already booked.', 'warning');
      return;
    }

    if (!slotPayloads.length) {
      Swal.fire('Error', 'No valid slots selected.', 'warning');
      return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Promise.all(slotPayloads.map((slot) => {
      return fetch('{{ route("autoTest.store") }}', {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': csrfToken
          },
          body: JSON.stringify({
              machine_id: {{ $machine->id }},
              test_name: testName,
              alarm_time: slot.alarm_time,
              days: slot.days
          })
      }).then(res => res.json());
    }))
    .then((results) => {
        const failed = results.filter((result) => !result || !result.success);
        const successCount = slotPayloads.length - failed.length;
        if (failed.length === 0) {
            Swal.fire('Success', `Created ${slotPayloads.length} schedule slot(s)`, 'success');
        } else {
            Swal.fire('Warning', `Created ${slotPayloads.length - failed.length} slot(s), ${failed.length} failed`, 'warning');
        }

        if (successCount > 0) {
          fetch(containerUseIncrementUrl, {
            method: 'POST',
            headers: {
              'Accept': 'application/json',
              'X-CSRF-TOKEN': csrfToken
            }
          }).catch(() => {});
        }

        loadScheduleList();
        document.getElementById('scheduleTestName').value = '';
        document.getElementById('alarmTime').value = '';
        document.querySelectorAll('.days input:checked').forEach(el => el.checked = false);
        document.querySelectorAll('#timeline .ds-day-cell.pending').forEach(function (cell) {
          cell.classList.remove('pending');
        });
        updateSelectionInputsFromPending();
    })
    .catch(() => {
        Swal.fire('Error', 'Request failed. Please try again.', 'error');
    });
}

// ================= Delete from UI + ESP32 =================
function deleteSchedule(scheduleId, testName = '', alarmTime = ''){
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/auto-test-schedule/${scheduleId}`, {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        }
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            Swal.fire('Success', result.message || 'Schedule deleted', 'success');
            loadScheduleList();
        } else {
            Swal.fire('Error', result.message || 'Failed to delete schedule', 'error');
        }
    })
    .catch(() => {
        Swal.fire('Error', 'Delete request failed. Please try again.', 'error');
    });
}

function deleteScheduleBatch(scheduleIds, testName = '', alarmTime = '') {
    const ids = Array.isArray(scheduleIds) ? scheduleIds.filter((id) => Number(id) > 0) : [];
    if (!ids.length) {
      Swal.fire('Error', 'No valid schedules to delete.', 'warning');
      return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    Promise.all(ids.map((id) => {
      return fetch(`/auto-test-schedule/${id}`, {
          method: 'DELETE',
          headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': csrfToken
          }
      }).then((res) => res.json());
    }))
    .then((results) => {
      const failed = results.filter((result) => !result || !result.success);
      if (failed.length === 0) {
          Swal.fire('Success', 'Schedules deleted', 'success');
      } else {
          Swal.fire('Warning', `${ids.length - failed.length} deleted, ${failed.length} failed`, 'warning');
      }
      loadScheduleList();
    })
    .catch(() => {
      Swal.fire('Error', 'Delete request failed. Please try again.', 'error');
    });
}

document.getElementById('historyList').addEventListener('click', function (event) {
  const button = event.target.closest('.delete-schedule-btn');
  if (!button) return;

  const scheduleIds = (button.getAttribute('data-ids') || '')
    .split(',')
    .map((id) => Number(id.trim()))
    .filter((id) => Number.isFinite(id) && id > 0);
  const testName = button.getAttribute('data-test-name') || '';
  const alarmTime = button.getAttribute('data-alarm-time') || '';
  if (!scheduleIds.length) return;

  Swal.fire({
    title: 'Delete schedule?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Yes, delete'
  }).then((result) => {
    if (result.isConfirmed) {
      deleteScheduleBatch(scheduleIds, testName, alarmTime);
    }
  });
});

loadScheduleList();
</script>
@endsection

