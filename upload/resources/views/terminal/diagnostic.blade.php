<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Reef IoT - Diagnostic</title>
  <style>
    body {
      background-color: #0d1117;
      color: #00ffcc;
      font-family: monospace;
      margin: 0;
      padding: 20px;
    }

    .terminal-container {
      max-width: 1400px;
      margin: auto;
      background-color: #161b22;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 15px rgba(0, 255, 204, 0.2);
      display: grid;
      grid-template-columns: 1fr 420px;
      gap: 0 20px;
    }

    .diag-top-bar  { grid-column: 1 / -1; }
    .diag-title    { grid-column: 1 / -1; }
    .diag-sections { grid-column: 1; }
    .diag-log-panel {
      grid-column: 2;
      grid-row: 3;
      display: flex;
      flex-direction: column;
      position: sticky;
      top: 20px;
      align-self: start;
    }

    @media (max-width: 1000px) {
      .terminal-container { grid-template-columns: 1fr; }
      .diag-sections, .diag-log-panel { grid-column: 1; grid-row: auto; }
    }

    .top-bar {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 8px;
    }

    .back-btn {
      padding: 8px 12px;
      border-radius: 6px;
      border: 1px solid #1f6feb;
      background: #1f6feb;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
    }

    h2 {
      text-align: center;
      border-bottom: 1px solid #00ffcc;
      padding-bottom: 10px;
      margin-top: 0;
    }

    .section {
      margin-top: 20px;
      padding: 10px;
      border: 1px solid #00ffcc33;
      border-radius: 6px;
    }

    .section h3 {
      margin-bottom: 10px;
      color: #00ffaa;
    }

    .row {
      display: flex;
      gap: 8px;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 8px;
    }

    input {
      padding: 8px 10px;
      border-radius: 5px;
      border: 1px solid #00ffcc44;
      background: #0d1117;
      color: #00ffcc;
      min-width: 260px;
      font-family: monospace;
    }

    span {
      font-weight: bold;
    }

    .green {
      color: #00ff88;
    }

    .yellow {
      color: #ffaa00;
    }

    .red {
      color: #ff4444;
    }

    button {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #00ffcc;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-weight: bold;
    }

    button:hover {
      background-color: #00ccaa;
    }

    .action-buttons {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: 12px;
    }

    .action-buttons button {
      margin-top: 0;
    }

    .log-box {
      margin-top: 20px;
      background: #000;
      padding: 10px;
      height: calc(100vh - 160px);
      overflow-y: auto;
      border-radius: 5px;
      font-size: 14px;
      border: 1px solid #00ffcc33;
    }

    .files-box {
      margin-top: 8px;
      background: #0d1117;
      border: 1px solid #00ffcc33;
      border-radius: 5px;
      min-height: 64px;
      max-height: 160px;
      overflow-y: auto;
      padding: 8px;
      white-space: pre-wrap;
      word-break: break-word;
      color: #8bffea;
    }
  </style>
</head>
<body>

<div class="terminal-container">
  <div class="top-bar diag-top-bar">
    <a class="back-btn" href="{{ route('testing-view.index') }}">Back to Terminal</a>
  </div>

  <h2 class="diag-title">Reef IoT - Device Terminal</h2>

  <div class="diag-sections">
  <div class="section">
    <h3>Connection</h3>
    <div class="row">
      <label for="wsUrl">MQTT WS URL</label>
      <input id="wsUrl" value="{{ config('services.mqtt.ws_url') ?: 'ws://10.0.0.169:9001' }}" />
    </div>
    <div class="row">
      <label for="macInput">MAC (no colons)</label>
      <input id="macInput" value="D48AFCE00BCC" />
      <button id="connectBtn" style="margin-top:0;">Connect</button>
      <button id="disconnectBtn" style="margin-top:0; display:none; background:#ff4444; color:#fff;">Disconnect</button>
    </div>
  </div>

  <div class="section">
    <h3>Device Status</h3>
    <div class="action-buttons" style="justify-content:flex-end; margin-top:0; margin-bottom:10px;">
      <button id="deviceInfoTestBtn" style="background:#1f6feb; color:#fff;">RF Test</button>
      <button id="clearDeviceBtn" style="background:#6e40c9; color:#fff;">Clear</button>
    </div>
    <p>WiFi RSSI: <span id="rssi">--</span></p>
    <p>Signal Quality: <span id="signalQuality">--</span></p>
    <p>IP Address: <span id="ip">--</span></p>
    <p>Uptime: <span id="uptime">--</span></p>
    <p>Free Heap: <span id="heap">--</span></p>
  </div>

  <div class="section">
    <h3>MQTT Status</h3>
    <div class="action-buttons" style="justify-content:flex-end; margin-top:0; margin-bottom:10px;">
      <button id="testListenerBtn" style="background:#198754; color:#fff;">Test Listener</button>
      <button id="fixListenerBtn" style="background:#ff8c00; color:#fff;">Fix Listener</button>
      <button id="mqttConnectionBtn" style="background:#1f6feb; color:#fff;">Connection</button>
      <button id="clearMqttBtn" style="background:#6e40c9; color:#fff;">Clear</button>
    </div>
    <p>Status: <span id="mqttStatus">--</span></p>
    <p>Subscribed Topic: <span id="topic">--</span></p>
    <p>Last Publish: <span id="lastPublish">--</span></p>
  </div>

  <div class="section">
    <h3>Server Status</h3>
    <div class="action-buttons" style="justify-content:flex-end; margin-top:0; margin-bottom:10px;">
      <button id="serverTestBtn" style="background:#1f6feb; color:#fff;">Test</button>
      <button id="clearServerBtn" style="background:#6e40c9; color:#fff;">Clear</button>
    </div>
    <p>SQL Server: <span id="sqlStatus">--</span></p>
    <p>API Response Time: <span id="apiTime">--</span></p>
  </div>

  <div class="section">
    <h3>SD Card</h3>
    <div class="action-buttons" style="justify-content:flex-end; margin-top:0; margin-bottom:10px;">
      <button id="sdTestBtn" style="background:#1f6feb; color:#fff;">SD Test</button>
      <button id="sdFormatBtn" style="background:#ff8c00; color:#fff;">Format SD</button>
      <button id="clearSdBtn" style="background:#6e40c9; color:#fff;">Clear</button>
    </div>
    <p>Card Detect: <span id="sdDetected">--</span></p>
    <p>Mount Status: <span id="sdMounted">--</span></p>
    <p>.txt Count: <span id="sdTxtCount">--</span></p>
    <div class="files-box" id="sdTxtFiles">--</div>
  </div>

  </div><!-- /.diag-sections -->

  <div class="diag-log-panel">
    <div class="action-buttons" style="justify-content:flex-start; margin-bottom:8px; margin-top:0;">
      <button id="clearLogBtn" style="background:#6e40c9; color:#fff;">Clear Log</button>
    </div>
    <div class="log-box" id="logBox"></div>
  </div>
</div>

<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
  let mqttClient = null;
  let topicTx = "";
  let topicRx = "";
  let pendingNonce = "";

  const wsUrlEl = document.getElementById("wsUrl");
  const macEl = document.getElementById("macInput");
  const connectBtn = document.getElementById("connectBtn");
  const disconnectBtn = document.getElementById("disconnectBtn");
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  function getSignalQuality(rssi) {
    if (typeof rssi !== "number" || Number.isNaN(rssi)) {
      return { text: "Not Found", class: "red" };
    }
    if (rssi > -60) return { text: "Excellent", class: "green" };
    if (rssi > -75) return { text: "Moderate", class: "yellow" };
    return { text: "Poor", class: "red" };
  }

  function formatUptime(ms) {
    const total = Math.max(0, Math.floor(Number(ms || 0) / 1000));
    const h = Math.floor(total / 3600);
    const m = Math.floor((total % 3600) / 60);
    const s = total % 60;
    return `${h}h ${m}m ${s}s`;
  }

  function updateUI(data) {
    const hasRssi = data.rssi !== undefined && data.rssi !== null && data.rssi !== "";
    const rssiVal = hasRssi ? Number(data.rssi) : NaN;
    document.getElementById("rssi").innerText = Number.isNaN(rssiVal) ? "--" : (rssiVal + " dBm");
    const quality = getSignalQuality(rssiVal);
    const qualitySpan = document.getElementById("signalQuality");
    qualitySpan.innerText = quality.text;
    qualitySpan.className = quality.class;

    document.getElementById("ip").innerText = data.ip || "--";
    document.getElementById("uptime").innerText = formatUptime(data.uptime_ms);
    document.getElementById("heap").innerText = (data.heap ?? "--") + " bytes";

    const mqtt = document.getElementById("mqttStatus");
    mqtt.innerText = data.mqtt_status || "--";
    mqtt.className = data.mqtt_status === "Connected" ? "green" : "red";
    document.getElementById("topic").innerText = data.topic || topicRx || "--";
    document.getElementById("lastPublish").innerText = data.last_publish || "just now";

    updateSdStatus(data);
  }

  function updateSdStatus(data) {
    const detectedEl = document.getElementById("sdDetected");
    const mountedEl = document.getElementById("sdMounted");
    const countEl = document.getElementById("sdTxtCount");
    const filesEl = document.getElementById("sdTxtFiles");

    const mounted = !!data.sd_mounted;
    // Some SD sockets do not provide reliable card-detect signal.
    // If mount succeeds, treat SD as detected.
    const inserted = !!data.sd_inserted || mounted;
    const txtCount = Number(data.txt_count ?? 0);
    const txtFiles = Array.isArray(data.txt_files) ? data.txt_files : [];

    detectedEl.innerText = inserted ? "Found" : "Not Found";
    detectedEl.className = inserted ? "green" : "red";

    mountedEl.innerText = mounted ? "Mounted" : "Not Mounted";
    mountedEl.className = mounted ? "green" : "yellow";

    countEl.innerText = String(txtCount);
    countEl.className = txtCount > 0 ? "green" : "yellow";

    if (!inserted) {
      filesEl.innerText = "No SD card detected.";
      return;
    }

    if (!mounted) {
      filesEl.innerText = "SD detected but mount failed.";
      return;
    }

    if (txtFiles.length === 0) {
      filesEl.innerText = "No .txt files found.";
      return;
    }

    filesEl.innerText = txtFiles.join("\n");
  }

  function markDeviceNotFound() {
    document.getElementById("rssi").innerText = "--";
    const qualitySpan = document.getElementById("signalQuality");
    qualitySpan.innerText = "Not Found";
    qualitySpan.className = "red";
    document.getElementById("ip").innerText = "--";
    document.getElementById("uptime").innerText = "--";
    document.getElementById("heap").innerText = "--";
  }

  function clearDeviceStatus() {
    document.getElementById("rssi").innerText = "--";
    const qualitySpan = document.getElementById("signalQuality");
    qualitySpan.innerText = "--";
    qualitySpan.className = "";
    document.getElementById("ip").innerText = "--";
    document.getElementById("uptime").innerText = "--";
    document.getElementById("heap").innerText = "--";
    addLog("Device status cleared.");
  }

  function refreshMqttStatus() {
    const mqttConnected = !!(mqttClient && mqttClient.connected === true);
    const mqtt = document.getElementById("mqttStatus");
    mqtt.innerText = mqttConnected ? "Connected" : "Disconnected";
    mqtt.className = mqttConnected ? "green" : "red";
    document.getElementById("topic").innerText = topicRx || "--";
    document.getElementById("lastPublish").innerText = new Date().toLocaleTimeString();
    addLog(`MQTT connection check: ${mqttConnected ? "Connected" : "Disconnected"}`);
  }

  function clearMqttStatus() {
    const mqtt = document.getElementById("mqttStatus");
    mqtt.innerText = "--";
    mqtt.className = "";
    document.getElementById("topic").innerText = "--";
    document.getElementById("lastPublish").innerText = "--";
    addLog("MQTT status cleared.");
  }

  function runListenerAction(url, actionLabel) {
    const mac = (macEl.value || '').trim().toUpperCase();
    if (!mac) {
      addLog(`MAC is required for listener ${actionLabel}.`);
      return;
    }

    addLog(`Running MQTT listener ${actionLabel}...`);

    fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify({ mac }),
    })
      .then(async (res) => {
        const data = await res.json().catch(() => ({}));
        if (!res.ok || !data.ok) {
          const details = data?.details ? JSON.stringify(data.details) : '';
          addLog(`Listener ${actionLabel} failed: ${data?.message || 'Unknown error'}`);
          if (details) {
            addLog(`Details: ${details}`);
          }
          return;
        }

        addLog(data.message || `Listener ${actionLabel} completed.`);
        if (data.fixed) {
          addLog('Auto-fix applied and listener is now processing messages.');
        }
        if (data.topic && data.nonce) {
          addLog(`Verified by nonce ${data.nonce} on ${data.topic}`);
        }
      })
      .catch((err) => {
        addLog(`Listener ${actionLabel} request failed: ${err?.message || err}`);
      });
  }

  function runTestListener() {
    runListenerAction('/api/mqtt-listener/test', 'test');
  }

  function runFixListener() {
    runListenerAction('/api/mqtt-listener/fix', 'fix');
  }

  function clearServerStatus() {
    const sql = document.getElementById("sqlStatus");
    sql.innerText = "--";
    sql.className = "";
    document.getElementById("apiTime").innerText = "--";
    addLog("Server status cleared.");
  }

  function clearSdStatus() {
    const detectedEl = document.getElementById("sdDetected");
    const mountedEl = document.getElementById("sdMounted");
    const countEl = document.getElementById("sdTxtCount");
    const filesEl = document.getElementById("sdTxtFiles");

    detectedEl.innerText = "--";
    detectedEl.className = "";
    mountedEl.innerText = "--";
    mountedEl.className = "";
    countEl.innerText = "--";
    countEl.className = "";
    filesEl.innerText = "--";
    addLog("SD status cleared.");
  }

  function runSdTest() {
    if (!mqttClient || mqttClient.connected !== true) {
      addLog("Connect MQTT first.");
      return;
    }

    const nonce = Date.now().toString();
    pendingNonce = nonce;
    const payload = {
      action: "run_diagnostic",
      mac: macEl.value.trim().toUpperCase(),
      nonce: nonce,
    };

    mqttClient.publish(topicTx, JSON.stringify(payload), { qos: 0, retain: false });
    addLog(`SD test requested via ${topicTx}`);
  }

  function runSdFormat() {
    if (!mqttClient || mqttClient.connected !== true) {
      addLog("Connect MQTT first.");
      return;
    }

    const confirmFormat = window.confirm("Format SD card? This will delete all files on SD.");
    if (!confirmFormat) {
      addLog("SD format cancelled.");
      return;
    }

    const payload = { cmd: "FORMAT SD" };
    mqttClient.publish(topicTx, JSON.stringify(payload), { qos: 0, retain: false });
    addLog(`SD format command sent via ${topicTx}`);

    // Give firmware a moment to format, then request fresh diagnostic data.
    setTimeout(() => {
      runSdTest();
    }, 1500);
  }

  function mapHeartbeatToUiData(data) {
    return {
      rssi: data.rssi,
      ip: data.ip,
      uptime_ms: data.uptime_ms,
      heap: data.heap ?? data.heap_free,
      mqtt_status: (mqttClient && mqttClient.connected) ? "Connected" : "Disconnected",
      topic: topicRx,
      last_publish: new Date().toLocaleTimeString(),
      sd_inserted: data.sd_inserted,
      sd_mounted: data.sd_mounted,
      txt_count: data.txt_count,
      txt_files: data.txt_files,
    };
  }

  function addLog(message) {
    const logBox = document.getElementById("logBox");
    const time = new Date().toLocaleTimeString();
    logBox.innerHTML += `[${time}] ${message}<br>`;
    logBox.scrollTop = logBox.scrollHeight;
  }

  function updateServerStatus() {
    const started = performance.now();
    fetch("/api/health", { headers: { "Accept": "application/json" } })
      .then((res) => {
        const ms = Math.round(performance.now() - started);
        const sql = document.getElementById("sqlStatus");
        if (res.ok) {
          sql.innerText = "Connected";
          sql.className = "green";
          document.getElementById("apiTime").innerText = ms + " ms";
        } else {
          sql.innerText = "Disconnected";
          sql.className = "red";
          document.getElementById("apiTime").innerText = "--";
        }
      })
      .catch(() => {
        const sql = document.getElementById("sqlStatus");
        sql.innerText = "Disconnected";
        sql.className = "red";
        document.getElementById("apiTime").innerText = "--";
      });
  }

  function setConnectionUi(connected) {
    connectBtn.style.display = connected ? "none" : "inline-block";
    disconnectBtn.style.display = connected ? "inline-block" : "none";
  }

  function connectMqtt() {
    const wsUrl = wsUrlEl.value.trim();
    const mac = macEl.value.trim().toUpperCase();
    if (!wsUrl || !mac) {
      addLog("Please provide MQTT WS URL and MAC.");
      return;
    }

    topicTx = `esp32/cmd/${mac}`;
    topicRx = `esp32/heartbeat/${mac}`;

    const connectOptions = {
      clientId: "diag-" + mac + "-" + Math.random().toString(16).slice(2),
      clean: true,
      reconnectPeriod: 3000,
    };
    const configUser = "{{ config('services.mqtt.ws_username') ?: '' }}";
    const configPass = "{{ config('services.mqtt.ws_password') ?: '' }}";
    if (configUser) connectOptions.username = configUser;
    if (configPass) connectOptions.password = configPass;

    mqttClient = mqtt.connect(wsUrl, connectOptions);

    mqttClient.on("connect", () => {
      mqttClient.subscribe(topicRx);
      setConnectionUi(true);
      const mqtt = document.getElementById("mqttStatus");
      mqtt.innerText = "Connected";
      mqtt.className = "green";
      document.getElementById("topic").innerText = topicRx;
      document.getElementById("lastPublish").innerText = "--";
      addLog(`Connected. Subscribed: ${topicRx}`);
    });

    mqttClient.on("message", (topic, payload) => {
      if (topic !== topicRx) return;
      const text = payload.toString();
      addLog(`Heartbeat received on ${topic}`);

      try {
        const data = JSON.parse(text);
        const hasDeviceFields = (data.rssi !== undefined) || (data.ip !== undefined) || (data.uptime_ms !== undefined) || (data.heap !== undefined) || (data.heap_free !== undefined);

        // Update screen from normal heartbeat or diagnostic heartbeat.
        if (hasDeviceFields) {
          pendingNonce = "";
          updateUI(mapHeartbeatToUiData(data));
          if (data.event === "diagnostic_status") {
            addLog("Diagnostic payload applied to UI.");
          }
        }
      } catch (_) {
        addLog("Non-JSON heartbeat payload received.");
      }
    });

    mqttClient.on("error", (err) => {
      addLog(`MQTT error: ${err?.message || err}`);
    });

    mqttClient.on("close", () => {
      setConnectionUi(false);
      const mqtt = document.getElementById("mqttStatus");
      mqtt.innerText = "Disconnected";
      mqtt.className = "red";
      addLog("MQTT disconnected.");
    });
  }

  function disconnectMqtt() {
    if (mqttClient) {
      mqttClient.end(true);
      mqttClient = null;
    }
    setConnectionUi(false);
  }

  document.getElementById("deviceInfoTestBtn").addEventListener("click", () => {
    if (!mqttClient || mqttClient.connected !== true) {
      addLog("Connect MQTT first.");
      return;
    }

    const nonce = Date.now().toString();
    pendingNonce = nonce;
    const payload = {
      action: "run_diagnostic",
      mac: macEl.value.trim().toUpperCase(),
      nonce: nonce,
    };

    mqttClient.publish(topicTx, JSON.stringify(payload), { qos: 0, retain: false });
    addLog(`Test CMD sent to ${topicTx}`);

    setTimeout(() => {
      if (pendingNonce === nonce) {
        pendingNonce = "";
        markDeviceNotFound();
        addLog("No diagnostic heartbeat received (timeout).");
      }
    }, 3000);
  });

  document.getElementById("clearDeviceBtn").addEventListener("click", () => {
    clearDeviceStatus();
  });

  document.getElementById("mqttConnectionBtn").addEventListener("click", () => {
    refreshMqttStatus();
  });

  document.getElementById("testListenerBtn").addEventListener("click", () => {
    runTestListener();
  });

  document.getElementById("fixListenerBtn").addEventListener("click", () => {
    runFixListener();
  });

  document.getElementById("clearMqttBtn").addEventListener("click", () => {
    clearMqttStatus();
  });

  document.getElementById("serverTestBtn").addEventListener("click", () => {
    addLog("Server status test requested.");
    updateServerStatus();
  });

  document.getElementById("clearServerBtn").addEventListener("click", () => {
    clearServerStatus();
  });

  document.getElementById("sdTestBtn").addEventListener("click", () => {
    runSdTest();
  });

  document.getElementById("sdFormatBtn").addEventListener("click", () => {
    runSdFormat();
  });

  document.getElementById("clearSdBtn").addEventListener("click", () => {
    clearSdStatus();
  });

  document.getElementById("clearLogBtn").addEventListener("click", () => {
    document.getElementById("logBox").innerHTML = "";
  });

  connectBtn.addEventListener("click", connectMqtt);
  disconnectBtn.addEventListener("click", disconnectMqtt);

  setConnectionUi(false);
  updateServerStatus();
</script>
</body>
</html>
