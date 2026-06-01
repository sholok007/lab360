<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>ESP32 Heartbeat via MQTT</title>
  <style>
    body { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; background: #0d1117; color: #c9d1d9; margin: 0; }
    header { padding: 16px; background: #161b22; border-bottom: 1px solid #1f6feb; }
    main {
      padding: 16px;
      display: grid;
      grid-template-columns: max-content minmax(360px, 1fr);
      gap: 12px;
      align-items: start;
    }
    .row { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
    input, button { padding: 8px 10px; border-radius: 6px; border: 1px solid #1f6feb; background: #0d1117; color: #c9d1d9; }
    input { min-width: 280px; }
    button { background: #238636; border-color: #238636; cursor: pointer; }
    .card { background: #161b22; border: 1px solid #1f6feb; border-radius: 8px; padding: 12px; margin-top: 12px; }
    main > .card { margin-top: 0; }
    .left-panel { grid-column: 1; grid-row: 1; }
    .right-panel { grid-column: 2; grid-row: 1; min-width: 360px; }
    .label { color: #8b949e; }
    .status { font-weight: 600; }
    .status.ok { color: #3fb950; }
    .status.warn { color: #d29922; }
    .status.bad { color: #f85149; }
    pre { background: #0d1117; border: 1px dashed #1f6feb; border-radius: 6px; padding: 12px; overflow-x: auto; overflow-y: scroll; max-height: 360px; scrollbar-gutter: stable; }
    #last-payload {
      overflow-x: scroll;
      overflow-y: scroll;
      scrollbar-gutter: stable both-edges;
      scrollbar-width: thin;
      scrollbar-color: #1f6feb #0d1117;
    }
    #last-payload::-webkit-scrollbar {
      width: 10px;
      height: 10px;
    }
    #last-payload::-webkit-scrollbar-track {
      background: #0d1117;
      border-radius: 8px;
    }
    #last-payload::-webkit-scrollbar-thumb {
      background: #1f6feb;
      border-radius: 8px;
      border: 2px solid #0d1117;
    }
    .controls { display: flex; gap: 8px; align-items: center; }
    .muted { color: #8b949e; }
    .payload-header { color: #ffd33d; font-weight: 600; }
    .json-input { min-width: 520px; }
    .header-top {
      display: grid;
      grid-template-columns: auto 1fr auto;
      align-items: center;
      gap: 10px;
    }
    .header-left { display: flex; align-items: center; gap: 10px; justify-self: start; }
    .header-title { margin: 0; text-align: center; justify-self: center; }
    .nav-btn { display: inline-block; padding: 8px 10px; border-radius: 6px; border: 1px solid #1f6feb; background: #1f6feb; color: #fff; text-decoration: none; }
    .back-btn {
      display: inline-block;
      padding: 8px 10px;
      border-radius: 6px;
      border: 1px solid #16a34a;
      background: #16a34a;
      color: #fff;
      text-decoration: none;
      font-weight: 600;
    }
    .test-name-btn { user-select: none; }
    .manage-btn { background:#30363d; border-color:#30363d; color:#fff; }
    .manage-btn.warn { background:#d29922; border-color:#d29922; color:#111; }
    .manage-btn.danger { background:#f85149; border-color:#f85149; color:#fff; }
    .repeat-count-input { min-width: 52px; width: 52px; text-align: center; }
    .repeat-delay-input { min-width: 72px; width: 72px; text-align: center; }
    .test-row, .matrix-header { flex-wrap: nowrap; gap: 10px; }
    .matrix-header .col-serial { width: 44px; min-width: 44px; text-align: center; order: 0; }
    .test-row > .serial-no {
      width: 44px;
      min-width: 44px;
      text-align: center;
      color: #8b949e;
      font-weight: 700;
      order: 0;
      user-select: none;
    }
    .matrix-header .col-edit { width: 56px; min-width: 56px; text-align: center; order: 1; }
    .test-row > .edit-name-btn { width: 56px; min-width: 56px; text-align: center; background:#30363d; border-color:#30363d; order: 1; }
    .test-row > .json-input, .matrix-header .col-protocol { width: 500px; min-width: 500px; order: 2; }
    .test-row > .repeat-count-input, .matrix-header .col-loop { width: 52px; min-width: 52px; text-align: center; order: 3; }
    .test-row > .repeat-delay-input, .matrix-header .col-delay { width: 72px; min-width: 72px; text-align: center; order: 4; }
    .matrix-header .col-action { width: 64px; min-width: 64px; text-align: center; order: 5; }
    .test-row > .test-name-btn { width: 64px; min-width: 64px; text-align: center; order: 5; }
    .macro-settings {
      margin-top: 10px;
      padding: 8px;
      border: 1px solid #1f6feb;
      border-radius: 6px;
      background: linear-gradient(180deg, #11233f 0%, #0f1b2f 100%);
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }
    .macro-settings-title { color: #9ecbff; font-weight: 700; margin-right: 8px; }
    .macro-btn { background: #30363d; border-color: #30363d; color: #fff; }
    .macro-option { color: #9ecbff; display: flex; align-items: center; gap: 6px; }
    .macro-option input[type="checkbox"] { accent-color: #1f6feb; }
    .matrix-header {
      margin-top: 10px;
      padding: 6px 8px;
      border: 1px dashed #1f6feb;
      border-radius: 6px;
      color: #8b949e;
      font-weight: 600;
      position: sticky;
      top: 0;
      z-index: 2;
      background: #161b22;
    }
    .macro-list-scroll {
      max-height: calc(100vh - 290px);
      overflow-y: auto;
      overflow-x: hidden;
      padding-right: 6px;
      margin-top: 8px;
      scrollbar-gutter: stable;
      scrollbar-width: thin;
      scrollbar-color: #1f6feb #0d1117;
    }
    .macro-list-scroll::-webkit-scrollbar {
      width: 10px;
    }
    .macro-list-scroll::-webkit-scrollbar-track {
      background: #0d1117;
      border-radius: 8px;
    }
    .macro-list-scroll::-webkit-scrollbar-thumb {
      background: #1f6feb;
      border-radius: 8px;
      border: 2px solid #0d1117;
    }

    @media (max-width: 1200px) {
      main {
        display: block;
      }
      .card {
        margin-top: 12px;
      }
      .macro-list-scroll {
        max-height: none;
        overflow: visible;
        padding-right: 0;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="header-top">
      <div class="header-left">
        <a class="back-btn" href="{{ route('tests.index') }}">Home</a>
      </div>
      <h2 class="header-title">Control and Command Center</h2>
      <div style="display:flex; gap:8px; justify-self:end;">
        <a class="nav-btn" href="{{ route('testing-view.traffic') }}">Traffic</a>
        <a class="nav-btn" href="{{ route('testing-view.diagnostic') }}">Diagnostic</a>
      </div>
    </div>
    <div class="muted">Live heartbeat stream from ESP32 via Mosquitto. No Reverb.</div>
  </header>
  <main>
    <div class="card left-panel">
      <div class="macro-settings">
        <span class="macro-settings-title">Macro Settings</span>
        <button id="macroLoadBtn" class="macro-btn">Load</button>
        <button id="macroSaveBtn" class="macro-btn">Save</button>
        <label class="macro-option">
          <input id="macroOldFormat" type="checkbox" />
          <span>old format</span>
        </label>
        <input id="macroFileInput" type="file" accept=".txt,.json" style="display:none;" />
      </div>
      <div class="row">
        <label>MQTT WS URL</label>
        <input id="wsInput" placeholder="ws://HOST:PORT" value="{{ config('services.mqtt.ws_url') ?: 'ws://10.0.0.169:9001' }}" />
      </div>
      <div class="row" style="margin-top:10px;">
        <label>MAC (no colons)</label>
        <input id="macInput" placeholder="8C4F00AC26EC" value="8C4F00AC26EC" />
        <div class="controls">
          <button id="connectBtn">Connect</button>
          <button id="disconnectBtn" style="background:#f85149;border-color:#f85149;display:none;">Disconnect</button>
          <button id="addTestBtn" class="manage-btn warn" title="Create a new test row">+ New Button</button>
          <button id="deleteTestBtn" class="manage-btn danger" title="Delete any test row by number">Delete Button</button>
        </div>
      </div>
      <div class="macro-list-scroll">
      <div class="row matrix-header">
        <span class="col-serial">No.</span>
        <span class="col-edit">Edit</span>
        <span class="col-protocol">protocal</span>
        <span class="col-loop">loop</span>
        <span class="col-delay">Delay</span>
        <span class="col-action">Action</span>
      </div>
      <div class="row test-row" data-test-index="1" style="margin-top:10px;">
        <button id="test1Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test1</button>
        <button id="editTest1Btn" class="edit-name-btn">Edit</button>
        <input id="test1PayloadInput" class="json-input" value='{"cmd":"X10000 Y-5000 Z0 P20 Q-10"}' />
      </div>
      <div class="row test-row" data-test-index="2" style="margin-top:10px;">
        <button id="test2Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test2</button>
        <button id="editTest2Btn" class="edit-name-btn">Edit</button>
        <input id="test2PayloadInput" class="json-input" value='{"stepper_cmd":"SPEED X200 Y150 Z100 P50 Q75"}' />
      </div>
      <div class="row test-row" data-test-index="3" style="margin-top:10px;">
        <button id="test3Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test3</button>
        <button id="editTest3Btn" class="edit-name-btn">Edit</button>
        <input id="test3PayloadInput" class="json-input" value='{"serial_cmd":"HOME"}' />
      </div>
      <div class="row test-row" data-test-index="4" style="margin-top:10px;">
        <button id="test4Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test4</button>
        <button id="editTest4Btn" class="edit-name-btn">Edit</button>
        <input id="test4PayloadInput" class="json-input" value='{"command":"RESET"}' />
      </div>
      <div class="row test-row" data-test-index="5" style="margin-top:10px;">
        <button id="test5Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test5</button>
        <button id="editTest5Btn" class="edit-name-btn">Edit</button>
        <input id="test5PayloadInput" class="json-input" value='{"stepper_cmd":"DISABLE_STEPPER"}' />
      </div>
      <div class="row test-row" data-test-index="6" style="margin-top:10px;">
        <button id="test6Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test6</button>
        <button id="editTest6Btn" class="edit-name-btn">Edit</button>
        <input id="test6PayloadInput" class="json-input" value='{"stepper_cmd":"ENABLE_STEPPER"}' />
      </div>
      <div class="row test-row" data-test-index="7" style="margin-top:10px;">
        <button id="test7Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test7</button>
        <button id="editTest7Btn" class="edit-name-btn">Edit</button>
        <input id="test7PayloadInput" class="json-input" value='{"io_cmd":"IO144TOGGLE"}' />
      </div>
      <div class="row test-row" data-test-index="8" style="margin-top:10px;">
        <button id="test8Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test8</button>
        <button id="editTest8Btn" class="edit-name-btn">Edit</button>
        <input id="test8PayloadInput" class="json-input" value='{"io_cmd":"IO145TOGGLE"}' />
      </div>
      <div class="row test-row" data-test-index="9" style="margin-top:10px;">
        <button id="test9Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test9</button>
        <button id="editTest9Btn" class="edit-name-btn">Edit</button>
        <input id="test9PayloadInput" class="json-input" value='{"io_cmd":"IO146TOGGLE"}' />
      </div>
      <div class="row test-row" data-test-index="10" style="margin-top:10px;">
        <button id="test10Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test10</button>
        <button id="editTest10Btn" class="edit-name-btn">Edit</button>
        <input id="test10PayloadInput" class="json-input" value='{"io_cmd":"IO147TOGGLE"}' />
      </div>
      <div class="row test-row" data-test-index="11" style="margin-top:10px;">
        <button id="test11Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test11</button>
        <button id="editTest11Btn" class="edit-name-btn">Edit</button>
        <input id="test11PayloadInput" class="json-input" value='{"io_cmd":"IO148TOGGLE"}' />
      </div>
      <div class="row test-row" data-test-index="12" style="margin-top:10px;">
        <button id="test12Btn" class="test-name-btn" style="background:#1f6feb;border-color:#1f6feb;">Test12</button>
        <button id="editTest12Btn" class="edit-name-btn">Edit</button>
        <input id="test12PayloadInput" class="json-input" value='{"io_cmd":"IO144OFF"}' />
      </div>
      <div id="customTestRows"></div>
      <div class="row" style="margin-top:10px;">
        <span class="label">Status:</span>
        <span id="heartbeat-status" class="status">Not connected</span>
        <span id="heartbeat-last" class="muted" style="margin-left:8px;"></span>
      </div>
      <div class="row" style="margin-top:6px;">
        <span id="mqtt-ws-url" class="muted"></span>
      </div>
      </div>
    </div>

    <div class="card right-panel">
      <div class="row" style="margin-bottom:10px;">
        <div class="controls">
          <button id="autoScrollBtn" style="background:#1f6feb;border-color:#1f6feb;">AutoScroll: ON</button>
          <button id="timestampBtn" style="background:#1f6feb;border-color:#1f6feb;">Timestamp: ON</button>
          <button id="clear-payload-btn" style="background:#6e40c9;border-color:#6e40c9;">Clear</button>
        </div>
      </div>
      <div class="row">
        <span id="payload-time" class="label">Time: —</span>
        <span id="payload-topic" class="label" style="margin-left:8px;">Topic: —</span>
      </div>
      <pre id="last-payload"></pre>
    </div>
  </main>

  <!-- mqtt.js via CDN -->
  <script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
  <script>
    const statusEl = document.getElementById('heartbeat-status');
    const lastEl = document.getElementById('heartbeat-last');
    const payloadEl = document.getElementById('last-payload');
    const timeEl = document.getElementById('payload-time');
    const topicEl = document.getElementById('payload-topic');
    const urlEl = document.getElementById('wsInput');
    const macEl = document.getElementById('macInput');
    const urlOutEl = document.getElementById('mqtt-ws-url');
    const connectBtn = document.getElementById('connectBtn');
    const disconnectBtn = document.getElementById('disconnectBtn');
    const addTestBtn = document.getElementById('addTestBtn');
    const deleteTestBtn = document.getElementById('deleteTestBtn');
    const macroLoadBtn = document.getElementById('macroLoadBtn');
    const macroSaveBtn = document.getElementById('macroSaveBtn');
    const macroOldFormat = document.getElementById('macroOldFormat');
    const macroFileInput = document.getElementById('macroFileInput');
    const customTestRowsEl = document.getElementById('customTestRows');
    const autoScrollBtn = document.getElementById('autoScrollBtn');
    const timestampBtn = document.getElementById('timestampBtn');
    const test1PayloadInput = document.getElementById('test1PayloadInput');
    const test2PayloadInput = document.getElementById('test2PayloadInput');
    const test3PayloadInput = document.getElementById('test3PayloadInput');
    const test4PayloadInput = document.getElementById('test4PayloadInput');
    const test5PayloadInput = document.getElementById('test5PayloadInput');
    const test6PayloadInput = document.getElementById('test6PayloadInput');
    const test7PayloadInput = document.getElementById('test7PayloadInput');
    const test8PayloadInput = document.getElementById('test8PayloadInput');
    const test9PayloadInput = document.getElementById('test9PayloadInput');
    const test10PayloadInput = document.getElementById('test10PayloadInput');
    const test11PayloadInput = document.getElementById('test11PayloadInput');
    const test12PayloadInput = document.getElementById('test12PayloadInput');

    const TEST_BUTTON_IDS = [
      'test1Btn', 'test2Btn', 'test3Btn', 'test4Btn', 'test5Btn', 'test6Btn',
      'test7Btn', 'test8Btn', 'test9Btn', 'test10Btn', 'test11Btn', 'test12Btn'
    ];
    const TEST_BUTTON_LABELS_STORAGE_KEY = 'terminal_test_button_labels_v1';
    const TEST_PAYLOADS_STORAGE_KEY = 'terminal_test_payloads_v1';
    const CUSTOM_TEST_ROWS_STORAGE_KEY = 'terminal_custom_test_rows_v1';
    const HIDDEN_TEST_ROWS_STORAGE_KEY = 'terminal_hidden_test_rows_v1';
    const TERMINAL_TOP_SETTINGS_STORAGE_KEY = 'terminal_top_settings_v1';

    let client = null;
    let autoScroll = true;
    let showTimestamp = true;

    function setToggleVisual(btn, enabled, label) {
      btn.textContent = `${label}: ${enabled ? 'ON' : 'OFF'}`;
      const onColor = '#1f6feb';
      const offColor = '#30363d';
      btn.style.background = enabled ? onColor : offColor;
      btn.style.borderColor = enabled ? onColor : offColor;
    }

    function setStatus(text, state) {
      statusEl.textContent = text;
      statusEl.classList.remove('ok', 'warn', 'bad');
      if (state) statusEl.classList.add(state);
    }

    function setButtons(connected) {
      connectBtn.disabled = connected;
      disconnectBtn.style.display = connected ? 'inline-block' : 'none';
    }

    function getAllRowsSorted() {
      return Array.from(document.querySelectorAll('.test-row')).sort((a, b) => {
        const ai = Number(a.dataset.testIndex || 0);
        const bi = Number(b.dataset.testIndex || 0);
        return ai - bi;
      });
    }

    function collectMacroRows() {
      return getAllRowsSorted().map((row) => {
        const index = Number(row.dataset.testIndex || 0);
        const label = (row.querySelector('.test-name-btn')?.textContent || '').trim();
        const payload = row.querySelector('.json-input')?.value || '';
        const repeatCount = row.querySelector('.repeat-count-input')?.value || '1';
        const repeatDelay = row.querySelector('.repeat-delay-input')?.value || '0';
        return { index, label, payload, repeatCount, repeatDelay };
      });
    }

    function applyMacroRows(rows, topSettings = null) {
      if (!Array.isArray(rows) || rows.length === 0) {
        alert('No macro rows found in file.');
        return;
      }

      if (topSettings && typeof topSettings === 'object') {
        if (typeof topSettings.wsUrl === 'string' && topSettings.wsUrl.trim().length > 0) {
          urlEl.value = topSettings.wsUrl;
        }
        if (typeof topSettings.mac === 'string' && topSettings.mac.trim().length > 0) {
          macEl.value = topSettings.mac;
        }
        saveTopSettings({ wsUrl: urlEl.value, mac: macEl.value });
      }

      const normalizedRows = rows
        .map((r) => ({
          index: Number(r.index),
          label: String(r.label ?? ''),
          payload: String(r.payload ?? ''),
          repeatCount: String(r.repeatCount ?? '1'),
          repeatDelay: String(r.repeatDelay ?? '0'),
        }))
        .filter((r) => Number.isFinite(r.index) && r.index > 0)
        .sort((a, b) => a.index - b.index);

      if (normalizedRows.length === 0) {
        alert('No valid macro rows found in file.');
        return;
      }

      const customRows = [];
      const savedLabels = loadSavedTestButtonLabels();
      const savedPayloads = loadSavedTestPayloads();

      Array.from(document.querySelectorAll('.test-row[data-custom="1"]')).forEach((row) => row.remove());

      normalizedRows.forEach((r) => {
        const row = document.querySelector(`.test-row[data-test-index="${r.index}"]`);

        if (row) {
          const btn = row.querySelector('.test-name-btn');
          const input = row.querySelector('.json-input');
          const loop = row.querySelector('.repeat-count-input');
          const delay = row.querySelector('.repeat-delay-input');

          if (btn) {
            btn.textContent = r.label || `Test${r.index}`;
            const btnId = btn.id;
            if (btnId) savedLabels[btnId] = btn.textContent;
          }
          if (input) {
            input.value = r.payload;
            if (input.id) savedPayloads[input.id] = r.payload;
          }
          if (loop) loop.value = r.repeatCount || '1';
          if (delay) delay.value = r.repeatDelay || '0';
        } else {
          const customRow = {
            index: r.index,
            label: r.label || `Test${r.index}`,
            payload: r.payload,
            repeatCount: r.repeatCount || '1',
            repeatDelay: r.repeatDelay || '0',
          };
          createCustomTestRow(customRow);
          customRows.push(customRow);
        }
      });

      saveTestButtonLabels(savedLabels);
      saveTestPayloads(savedPayloads);
      saveJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY, customRows);
      lastEl.textContent = `Loaded ${normalizedRows.length} macro rows`;
    }

    function downloadTextFile(fileName, text) {
      const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
      const link = document.createElement('a');
      link.href = URL.createObjectURL(blob);
      link.download = fileName;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      URL.revokeObjectURL(link.href);
    }

    function parseOldFormatMacroText(text) {
      const lines = text.split(/\r?\n/);
      const rows = [];
      const topSettings = {};
      lines.forEach((line) => {
        const t = line.trim();
        if (!t || t.startsWith('#')) return;
        if (t.startsWith('ws_url=')) {
          topSettings.wsUrl = t.slice('ws_url='.length).trim();
          return;
        }
        if (t.startsWith('mac=')) {
          topSettings.mac = t.slice('mac='.length).trim();
          return;
        }
        const parts = t.split('|');
        if (parts.length < 5) return;
        rows.push({
          index: Number(parts[0].trim()),
          label: parts[1].trim(),
          repeatCount: parts[2].trim(),
          repeatDelay: parts[3].trim(),
          payload: parts.slice(4).join('|').trim(),
        });
      });
      return { rows, topSettings };
    }

    macroSaveBtn.addEventListener('click', () => {
      const rows = collectMacroRows();
      const now = new Date();
      const stamp = `${now.getFullYear()}${String(now.getMonth() + 1).padStart(2, '0')}${String(now.getDate()).padStart(2, '0')}_${String(now.getHours()).padStart(2, '0')}${String(now.getMinutes()).padStart(2, '0')}${String(now.getSeconds()).padStart(2, '0')}`;
      const fileName = `macro_settings_${stamp}.txt`;

      if (macroOldFormat.checked) {
        const text = [
          '# Macro Settings old format',
          `ws_url=${urlEl.value}`,
          `mac=${macEl.value}`,
          '# index|label|loop|delay|payload',
          ...rows.map((r) => `${r.index}|${r.label}|${r.repeatCount}|${r.repeatDelay}|${r.payload}`),
        ].join('\n');
        downloadTextFile(fileName, text);
      } else {
        const text = JSON.stringify({
          format: 'robomacro-v1',
          generatedAt: now.toISOString(),
          topSettings: {
            wsUrl: urlEl.value,
            mac: macEl.value,
          },
          rows,
        }, null, 2);
        downloadTextFile(fileName, text);
      }

      lastEl.textContent = `Macro saved: ${fileName}`;
    });

    macroLoadBtn.addEventListener('click', () => {
      macroFileInput.value = '';
      macroFileInput.click();
    });

    macroFileInput.addEventListener('change', async (event) => {
      const file = event.target.files && event.target.files[0];
      if (!file) return;

      try {
        const text = await file.text();
        let rows = [];
        let topSettings = null;

        if (macroOldFormat.checked) {
          const parsedOld = parseOldFormatMacroText(text);
          rows = parsedOld.rows;
          topSettings = parsedOld.topSettings;
        } else {
          const parsed = JSON.parse(text);
          rows = Array.isArray(parsed?.rows) ? parsed.rows : [];
          topSettings = parsed?.topSettings || null;
        }

        applyMacroRows(rows, topSettings);
      } catch (e) {
        console.error(e);
        alert('Failed to load macro file. Check format and try again.');
      }
    });

    function connectMqtt() {
      const url = urlEl.value.trim();
      const mac = macEl.value.trim();
      if (!url || !mac) {
        alert('Please provide MQTT WS URL and MAC.');
        return;
      }
      urlOutEl.textContent = `MQTT: ${url}`;

      try {
        const connectOptions = { keepalive: 30, reconnectPeriod: 2000 };
        const configUser = "{{ config('services.mqtt.ws_username') ?: '' }}";
        const configPass = "{{ config('services.mqtt.ws_password') ?: '' }}";
        if (configUser) connectOptions.username = configUser;
        if (configPass) connectOptions.password = configPass;

        client = mqtt.connect(url, connectOptions);
      } catch (e) {
        setStatus('Connection error', 'bad');
        console.error(e);
        return;
      }

      const topicHeartbeat = `esp32/heartbeat/${mac}`;
      const topicCmd = `esp32/cmd/${mac}`;
      topicEl.textContent = `Topic: ${topicHeartbeat}, ${topicCmd}`;

      client.on('connect', () => {
        setStatus('Connected', 'ok');
        setButtons(true);
        client.subscribe(topicHeartbeat, { qos: 0 }, (err) => {
          if (err) {
            setStatus('Subscribe failed', 'bad');
            console.error(err);
          }
        });
        client.subscribe(topicCmd, { qos: 0 }, (err) => {
          if (err) console.error(err);
        });
      });

      const escapeHtml = (s) => s
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\"/g, '&quot;')
        .replace(/'/g, '&#39;');

      client.on('message', (t, payload) => {
        const now = new Date();
        timeEl.textContent = showTimestamp ? `Time: ${now.toLocaleTimeString()}` : 'Time: —';
        lastEl.textContent = 'Last payload received';
        let body = payload.toString();
        let pretty = body;
        try {
          const obj = JSON.parse(body);
          const viewObj = showTimestamp
            ? Object.assign({ recv_time: now.toLocaleString() }, obj)
            : obj;
          pretty = JSON.stringify(viewObj, null, 2);
        } catch (_) {
          // non-JSON, leave as-is
        }
        const header = showTimestamp
          ? `[${now.toLocaleTimeString()}] [${t}]`
          : `[${t}]`;
        const headerHtml = `<span class="payload-header">${escapeHtml(header)}</span>`;
        const bodyHtml = escapeHtml(pretty);
        if (payloadEl.innerHTML && payloadEl.innerHTML.length > 0) {
          payloadEl.innerHTML += '<br>';
        }
        payloadEl.innerHTML += headerHtml + '<br>' + bodyHtml + '<br>';
        if (autoScroll) {
          payloadEl.scrollTop = payloadEl.scrollHeight;
        }
      });

      client.on('reconnect', () => setStatus('Reconnecting...', 'warn'));
      client.on('offline', () => setStatus('Offline', 'warn'));
      client.on('close', () => { setStatus('Disconnected', 'bad'); setButtons(false); });
      client.on('error', (err) => { setStatus('Error', 'bad'); console.error(err); });
    }

    document.getElementById('connectBtn').addEventListener('click', connectMqtt);
    disconnectBtn.addEventListener('click', () => {
      try {
        if (client) { client.end(true); client = null; }
      } finally {
        setStatus('Disconnected', 'bad');
        setButtons(false);
      }
    });
    document.getElementById('clear-payload-btn').addEventListener('click', () => {
      payloadEl.innerHTML = '';
      lastEl.textContent = '';
      timeEl.textContent = 'Time: —';
    });

    function sendCustomJsonPayload(inputEl, buttonName, buttonEl = null) {
      try {
        if (!client || !client.connected) {
          alert('Connect MQTT first.');
          return;
        }
        const mac = macEl.value.trim();
        if (!mac) {
          alert('Please provide MAC (no colons).');
          return;
        }

        const raw = (inputEl?.value || '').trim();
        if (!raw) {
          alert(`${buttonName} JSON is empty.`);
          return;
        }

        let parsed;
        try {
          parsed = JSON.parse(raw);
        } catch (e) {
          alert(`${buttonName} JSON is invalid. Please enter valid JSON.`);
          return;
        }

        const topicCmd = `esp32/cmd/${mac}`;
        const payload = JSON.stringify(parsed);
        const rowEl = buttonEl?.closest('.test-row') || inputEl?.closest('.test-row');
        const rowRepeatCountEl = rowEl?.querySelector('.repeat-count-input');
        const rowRepeatDelayEl = rowEl?.querySelector('.repeat-delay-input');

        let repeatTimes = Number.parseInt((rowRepeatCountEl?.value || '1').trim(), 10);
        if (!Number.isFinite(repeatTimes) || repeatTimes < 1) {
          repeatTimes = 1;
          if (rowRepeatCountEl) rowRepeatCountEl.value = '1';
        }

        let repeatDelayMs = Number.parseInt((rowRepeatDelayEl?.value || '0').trim(), 10);
        if (!Number.isFinite(repeatDelayMs) || repeatDelayMs < 0) {
          repeatDelayMs = 0;
          if (rowRepeatDelayEl) rowRepeatDelayEl.value = '0';
        }

        let sent = 0;
        const publishOne = () => {
          client.publish(topicCmd, payload, { qos: 0 }, (err) => {
            if (err) {
              console.error(err);
              alert('Failed to publish MQTT');
              return;
            }

            sent += 1;
            if (sent >= repeatTimes) {
              lastEl.textContent = repeatTimes > 1
                ? `MQTT ${buttonName} JSON sent x${repeatTimes}`
                : `MQTT ${buttonName} JSON sent`;
              return;
            }
            if (repeatDelayMs > 0) {
              setTimeout(publishOne, repeatDelayMs);
            } else {
              publishOne();
            }
          });
        };

        publishOne();
      } catch (e) {
        console.error(e);
        alert('Failed to send MQTT payload');
      }
    }

    function loadSavedTestButtonLabels() {
      try {
        const raw = localStorage.getItem(TEST_BUTTON_LABELS_STORAGE_KEY);
        if (!raw) return {};
        const parsed = JSON.parse(raw);
        if (!parsed || typeof parsed !== 'object') return {};
        return parsed;
      } catch (_) {
        return {};
      }
    }

    function loadTopSettings() {
      try {
        const raw = localStorage.getItem(TERMINAL_TOP_SETTINGS_STORAGE_KEY);
        if (!raw) return {};
        const parsed = JSON.parse(raw);
        if (!parsed || typeof parsed !== 'object') return {};
        return parsed;
      } catch (_) {
        return {};
      }
    }

    function saveTopSettings(settings) {
      try {
        localStorage.setItem(TERMINAL_TOP_SETTINGS_STORAGE_KEY, JSON.stringify(settings));
      } catch (_) {
        // Ignore storage errors to avoid breaking the terminal page.
      }
    }

    function initPersistentTopSettings() {
      const saved = loadTopSettings();

      if (Object.prototype.hasOwnProperty.call(saved, 'wsUrl')) {
        urlEl.value = String(saved.wsUrl);
      }
      if (Object.prototype.hasOwnProperty.call(saved, 'mac')) {
        macEl.value = String(saved.mac);
      }

      const persist = () => {
        saveTopSettings({
          wsUrl: urlEl.value,
          mac: macEl.value,
        });
      };

      urlEl.addEventListener('input', persist);
      macEl.addEventListener('input', persist);
      urlEl.addEventListener('change', persist);
      macEl.addEventListener('change', persist);
    }

    function loadJsonArray(key) {
      try {
        const raw = localStorage.getItem(key);
        if (!raw) return [];
        const parsed = JSON.parse(raw);
        return Array.isArray(parsed) ? parsed : [];
      } catch (_) {
        return [];
      }
    }

    function saveJsonArray(key, value) {
      try {
        localStorage.setItem(key, JSON.stringify(value));
      } catch (_) {
        // Ignore storage errors to avoid breaking the terminal page.
      }
    }

    function saveTestButtonLabels(labelsMap) {
      try {
        localStorage.setItem(TEST_BUTTON_LABELS_STORAGE_KEY, JSON.stringify(labelsMap));
      } catch (_) {
        // Ignore storage errors to avoid breaking the terminal page.
      }
    }

    function loadSavedTestPayloads() {
      try {
        const raw = localStorage.getItem(TEST_PAYLOADS_STORAGE_KEY);
        if (!raw) return {};
        const parsed = JSON.parse(raw);
        if (!parsed || typeof parsed !== 'object') return {};
        return parsed;
      } catch (_) {
        return {};
      }
    }

    function saveTestPayloads(payloadMap) {
      try {
        localStorage.setItem(TEST_PAYLOADS_STORAGE_KEY, JSON.stringify(payloadMap));
      } catch (_) {
        // Ignore storage errors to avoid breaking the terminal page.
      }
    }

    function initPersistentTestPayloadInputs() {
      const inputIds = [
        'test1PayloadInput', 'test2PayloadInput', 'test3PayloadInput', 'test4PayloadInput',
        'test5PayloadInput', 'test6PayloadInput', 'test7PayloadInput', 'test8PayloadInput',
        'test9PayloadInput', 'test10PayloadInput', 'test11PayloadInput', 'test12PayloadInput'
      ];

      const savedPayloads = loadSavedTestPayloads();

      inputIds.forEach((inputId) => {
        const inputEl = document.getElementById(inputId);
        if (!inputEl) return;

        if (Object.prototype.hasOwnProperty.call(savedPayloads, inputId)) {
          inputEl.value = String(savedPayloads[inputId]);
        }

        inputEl.addEventListener('input', () => {
          savedPayloads[inputId] = inputEl.value;
          saveTestPayloads(savedPayloads);
        });
      });
    }

    function initRenamableTestButtons() {
      const savedLabels = loadSavedTestButtonLabels();

      TEST_BUTTON_IDS.forEach((btnId) => {
        const btn = document.getElementById(btnId);
        if (!btn) return;

        if (typeof savedLabels[btnId] === 'string' && savedLabels[btnId].trim().length > 0) {
          btn.textContent = savedLabels[btnId].trim();
        }

        const suffix = btnId.replace(/^test/, '').replace(/Btn$/, '');
        const editBtn = document.getElementById(`editTest${suffix}Btn`);
        if (!editBtn) return;

        editBtn.addEventListener('click', () => {
          const currentText = (btn.textContent || '').trim();
          const renamed = window.prompt('Rename button label', currentText);
          if (renamed === null) return;

          const clean = renamed.trim();
          if (!clean) return;

          btn.textContent = clean;
          savedLabels[btnId] = clean;
          saveTestButtonLabels(savedLabels);
        });
      });
    }

    function getMaxCurrentTestIndex() {
      let maxIndex = 0;
      document.querySelectorAll('.test-row').forEach((row) => {
        const n = Number(row.dataset.testIndex || 0);
        if (Number.isFinite(n) && n > maxIndex) {
          maxIndex = n;
        }
      });
      return maxIndex;
    }

    function bindCustomRowHandlers(rowEl, inputEl, buttonEl, editBtnEl, index) {
      buttonEl.addEventListener('click', () => {
        const label = (buttonEl.textContent || `Test${index}`).trim();
        sendCustomJsonPayload(inputEl, label, buttonEl);
      });

      editBtnEl.addEventListener('click', () => {
        const currentText = (buttonEl.textContent || '').trim();
        const renamed = window.prompt('Rename button label', currentText || `Test${index}`);
        if (renamed === null) return;
        const clean = renamed.trim();
        if (!clean) return;

        buttonEl.textContent = clean;
        const customRows = loadJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY);
        const updated = customRows.map((r) => (Number(r.index) === Number(index) ? { ...r, label: clean } : r));
        saveJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY, updated);
      });

      inputEl.addEventListener('change', () => {
        const raw = inputEl.value;
        const customRows = loadJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY);
        const updated = customRows.map((r) => (Number(r.index) === Number(index) ? { ...r, payload: raw } : r));
        saveJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY, updated);
      });

      inputEl.addEventListener('input', () => {
        const raw = inputEl.value;
        const customRows = loadJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY);
        const updated = customRows.map((r) => (Number(r.index) === Number(index) ? { ...r, payload: raw } : r));
        saveJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY, updated);
      });

      const repeatCountEl = rowEl.querySelector('.repeat-count-input');
      const repeatDelayEl = rowEl.querySelector('.repeat-delay-input');

      if (repeatCountEl) {
        repeatCountEl.addEventListener('input', () => {
          const customRows = loadJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY);
          const updated = customRows.map((r) => (
            Number(r.index) === Number(index)
              ? { ...r, repeatCount: repeatCountEl.value }
              : r
          ));
          saveJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY, updated);
        });
      }

      if (repeatDelayEl) {
        repeatDelayEl.addEventListener('input', () => {
          const customRows = loadJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY);
          const updated = customRows.map((r) => (
            Number(r.index) === Number(index)
              ? { ...r, repeatDelay: repeatDelayEl.value }
              : r
          ));
          saveJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY, updated);
        });
      }
    }

    function ensureRepeatControlsForRow(rowEl, initialCount = '1', initialDelay = '0') {
      if (!rowEl) return;

      let countEl = rowEl.querySelector('.repeat-count-input');
      let delayEl = rowEl.querySelector('.repeat-delay-input');
      const inputEl = rowEl.querySelector('.json-input');

      if (!inputEl) return;

      if (!countEl) {
        countEl = document.createElement('input');
        countEl.className = 'repeat-count-input';
        countEl.type = 'number';
        countEl.min = '1';
        countEl.step = '1';
        countEl.title = 'Repeat count for this row';
        rowEl.insertBefore(countEl, inputEl.nextSibling);
      }

      if (!delayEl) {
        delayEl = document.createElement('input');
        delayEl.className = 'repeat-delay-input';
        delayEl.type = 'number';
        delayEl.min = '0';
        delayEl.step = '10';
        delayEl.title = 'Delay between repeats for this row (ms)';
        rowEl.insertBefore(delayEl, countEl.nextSibling);
      }

      if (!countEl.value) countEl.value = String(initialCount || '1');
      if (!delayEl.value) delayEl.value = String(initialDelay || '0');
    }

    function ensureSerialNoForRow(rowEl) {
      if (!rowEl) return;
      let serialEl = rowEl.querySelector('.serial-no');
      if (!serialEl) {
        serialEl = document.createElement('span');
        serialEl.className = 'serial-no';
        serialEl.textContent = '-';
        rowEl.insertBefore(serialEl, rowEl.firstChild);
      }
    }

    function syncSerialNumbers() {
      const rows = getAllRowsSorted();
      rows.forEach((row, idx) => {
        ensureSerialNoForRow(row);
        const serialEl = row.querySelector('.serial-no');
        if (serialEl) {
          serialEl.textContent = String(idx + 1);
        }
      });
    }

    function createCustomTestRow(rowData) {
      const index = Number(rowData.index);
      if (!Number.isFinite(index) || index <= 0) return;

      const rowEl = document.createElement('div');
      rowEl.className = 'row test-row';
      rowEl.dataset.testIndex = String(index);
      rowEl.dataset.custom = '1';
      rowEl.style.marginTop = '10px';

      const inputEl = document.createElement('input');
      inputEl.className = 'json-input';
      inputEl.value = Object.prototype.hasOwnProperty.call(rowData, 'payload')
        ? String(rowData.payload)
        : '{"command":"RESET"}';

      const buttonEl = document.createElement('button');
      buttonEl.className = 'test-name-btn';
      buttonEl.style.background = '#1f6feb';
      buttonEl.style.borderColor = '#1f6feb';
      buttonEl.textContent = String(rowData.label || `Test${index}`);

      const editBtnEl = document.createElement('button');
      editBtnEl.className = 'edit-name-btn';
      editBtnEl.textContent = 'Edit';

      rowEl.appendChild(buttonEl);
      rowEl.appendChild(editBtnEl);
      rowEl.appendChild(inputEl);
      customTestRowsEl.appendChild(rowEl);

      ensureRepeatControlsForRow(rowEl, rowData.repeatCount || '1', rowData.repeatDelay || '0');
      ensureSerialNoForRow(rowEl);
      syncSerialNumbers();

      bindCustomRowHandlers(rowEl, inputEl, buttonEl, editBtnEl, index);
    }

    function renderCustomRows() {
      customTestRowsEl.innerHTML = '';
      const customRows = loadJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY)
        .filter((r) => Number.isFinite(Number(r.index)))
        .sort((a, b) => Number(a.index) - Number(b.index));

      customRows.forEach((row) => createCustomTestRow(row));
    }

    function applyHiddenRows() {
      const hiddenRows = loadJsonArray(HIDDEN_TEST_ROWS_STORAGE_KEY).map((n) => Number(n));
      hiddenRows.forEach((n) => {
        const row = document.querySelector(`.test-row[data-test-index="${n}"]`);
        if (row) {
          row.remove();
        }
      });
    }

    document.getElementById('test1Btn').addEventListener('click', () => sendCustomJsonPayload(test1PayloadInput, 'Test1', document.getElementById('test1Btn')));
    document.getElementById('test2Btn').addEventListener('click', () => sendCustomJsonPayload(test2PayloadInput, 'Test2', document.getElementById('test2Btn')));
    document.getElementById('test3Btn').addEventListener('click', () => sendCustomJsonPayload(test3PayloadInput, 'Test3', document.getElementById('test3Btn')));
    document.getElementById('test4Btn').addEventListener('click', () => sendCustomJsonPayload(test4PayloadInput, 'Test4', document.getElementById('test4Btn')));
    document.getElementById('test5Btn').addEventListener('click', () => sendCustomJsonPayload(test5PayloadInput, 'Test5', document.getElementById('test5Btn')));
    document.getElementById('test6Btn').addEventListener('click', () => sendCustomJsonPayload(test6PayloadInput, 'Test6', document.getElementById('test6Btn')));
    document.getElementById('test7Btn').addEventListener('click', () => sendCustomJsonPayload(test7PayloadInput, 'Test7', document.getElementById('test7Btn')));
    document.getElementById('test8Btn').addEventListener('click', () => sendCustomJsonPayload(test8PayloadInput, 'Test8', document.getElementById('test8Btn')));
    document.getElementById('test9Btn').addEventListener('click', () => sendCustomJsonPayload(test9PayloadInput, 'Test9', document.getElementById('test9Btn')));
    document.getElementById('test10Btn').addEventListener('click', () => sendCustomJsonPayload(test10PayloadInput, 'Test10', document.getElementById('test10Btn')));
    document.getElementById('test11Btn').addEventListener('click', () => sendCustomJsonPayload(test11PayloadInput, 'Test11', document.getElementById('test11Btn')));
    document.getElementById('test12Btn').addEventListener('click', () => sendCustomJsonPayload(test12PayloadInput, 'Test12', document.getElementById('test12Btn')));

    addTestBtn.addEventListener('click', () => {
      const nextIndex = getMaxCurrentTestIndex() + 1;
      const inputPayload = window.prompt('New button JSON payload', '{"command":"RESET"}');
      if (inputPayload === null) return;
      const payload = inputPayload;

      if (payload.length > 0) {
        try {
          JSON.parse(payload);
        } catch (_) {
          alert('Invalid JSON payload.');
          return;
        }
      }

      const labelInput = window.prompt('New button label', `Test${nextIndex}`);
      if (labelInput === null) return;
      const label = labelInput.trim() || `Test${nextIndex}`;

      const customRows = loadJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY);
      customRows.push({ index: nextIndex, label, payload });
      saveJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY, customRows);

      createCustomTestRow({ index: nextIndex, label, payload });
    });

    deleteTestBtn.addEventListener('click', () => {
      const response = window.prompt('Delete which button number? Example: 7', '');
      if (response === null) return;

      const index = Number(response.trim());
      if (!Number.isFinite(index) || index <= 0) {
        alert('Invalid button number.');
        return;
      }

      const row = document.querySelector(`.test-row[data-test-index="${index}"]`);
      if (!row) {
        alert(`Test${index} not found.`);
        return;
      }

      const isCustom = row.dataset.custom === '1';
      row.remove();

      if (isCustom) {
        const customRows = loadJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY)
          .filter((r) => Number(r.index) !== index);
        saveJsonArray(CUSTOM_TEST_ROWS_STORAGE_KEY, customRows);
      } else {
        const hiddenRows = loadJsonArray(HIDDEN_TEST_ROWS_STORAGE_KEY);
        if (!hiddenRows.includes(index)) {
          hiddenRows.push(index);
          saveJsonArray(HIDDEN_TEST_ROWS_STORAGE_KEY, hiddenRows);
        }
      }

      syncSerialNumbers();
    });

    autoScrollBtn.addEventListener('click', () => {
      autoScroll = !autoScroll;
      setToggleVisual(autoScrollBtn, autoScroll, 'AutoScroll');
    });
    timestampBtn.addEventListener('click', () => {
      showTimestamp = !showTimestamp;
      setToggleVisual(timestampBtn, showTimestamp, 'Timestamp');
      if (!showTimestamp) {
        timeEl.textContent = 'Time: —';
      }
    });

    // Initialize toggle button visuals
    setToggleVisual(autoScrollBtn, autoScroll, 'AutoScroll');
    setToggleVisual(timestampBtn, showTimestamp, 'Timestamp');
    initPersistentTopSettings();
    initPersistentTestPayloadInputs();
    document.querySelectorAll('.test-row').forEach((row) => ensureRepeatControlsForRow(row));
    renderCustomRows();
    applyHiddenRows();
    initRenamableTestButtons();
    syncSerialNumbers();
  </script>
</body>
</html>
