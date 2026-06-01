<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MQTT Traffic Monitor</title>
  <style>
    body {
      margin: 0;
      padding: 16px;
      background: #0d1117;
      color: #c9d1d9;
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
    }

    .page {
      max-width: 1400px;
      margin: 0 auto;
      background: #161b22;
      border: 1px solid #1f6feb;
      border-radius: 10px;
      box-shadow: 0 0 18px rgba(31, 111, 235, 0.2);
      padding: 16px;
    }

    .top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
      margin-bottom: 12px;
    }

    .title {
      margin: 0;
      font-size: 24px;
      color: #9ecbff;
    }

    .nav {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .btn {
      border: 1px solid #1f6feb;
      background: #1f6feb;
      color: #fff;
      border-radius: 6px;
      padding: 8px 12px;
      cursor: pointer;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
    }

    .btn.gray { background: #30363d; border-color: #30363d; }
    .btn.home { background: #16a34a; border-color: #16a34a; }
    .btn.red { background: #f85149; border-color: #f85149; }
    .btn.purple { background: #6e40c9; border-color: #6e40c9; }
    .btn.orange { background: #d29922; border-color: #d29922; color: #111; }

    .status {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 12px;
      color: #8b949e;
    }

    .ok { color: #3fb950; }
    .bad { color: #f85149; }

    .controls {
      display: grid;
      grid-template-columns: 1fr auto auto auto;
      gap: 8px;
      align-items: center;
      margin-bottom: 12px;
    }

    .filters {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      margin-bottom: 12px;
    }

    input, textarea {
      width: 100%;
      box-sizing: border-box;
      padding: 9px 10px;
      border-radius: 6px;
      border: 1px solid #1f6feb;
      background: #0d1117;
      color: #c9d1d9;
      font-family: inherit;
    }

    .publish-box {
      border: 1px dashed #1f6feb;
      border-radius: 8px;
      padding: 10px;
      margin-bottom: 12px;
      background: #0f1b2f;
    }

    .publish-row {
      display: grid;
      grid-template-columns: 1fr 1fr auto;
      gap: 8px;
      align-items: center;
      margin-bottom: 8px;
    }

    .log {
      background: #000;
      border: 1px solid #1f6feb;
      border-radius: 8px;
      height: calc(100vh - 320px);
      min-height: 300px;
      overflow: auto;
      padding: 10px;
      white-space: pre-wrap;
      word-break: break-word;
      line-height: 1.35;
      font-size: 13px;
    }

    .line-rx { color: #00ffd0; }
    .line-tx { color: #ffd33d; }
    .line-sys { color: #8b949e; }

    @media (max-width: 1000px) {
      .controls { grid-template-columns: 1fr 1fr; }
      .filters { grid-template-columns: 1fr; }
      .publish-row { grid-template-columns: 1fr; }
      .log { height: 60vh; }
    }
  </style>
</head>
<body>
<div class="page">
  <div class="top">
    <h1 class="title">MQTT Traffic Monitor</h1>
    <div class="nav">
      <a class="btn home" href="{{ route('machines.index') }}">Home</a>
      <a class="btn gray" href="{{ route('testing-view.index') }}">Terminal</a>
      <a class="btn gray" href="{{ route('testing-view.diagnostic') }}">Diagnostic</a>
    </div>
  </div>

  <div class="status">
    <span>Connection: <strong id="connState" class="bad">Disconnected</strong></span>
    <span>Subscribed: <strong id="subTopic">#</strong></span>
    <span>Total Messages: <strong id="msgCount">0</strong></span>
  </div>

  <div class="controls">
    <input id="wsUrl" value="{{ config('services.mqtt.ws_url') ?: 'ws://10.0.0.169:9001' }}" placeholder="MQTT WS URL" />
    <button id="connectBtn" class="btn">Connect</button>
    <button id="disconnectBtn" class="btn red">Disconnect</button>
    <button id="clearBtn" class="btn purple">Clear Log</button>
  </div>

  <div class="filters">
    <input id="subInput" value="#" placeholder="Subscribe filter, e.g. # or esp32/#" />
    <input id="searchInput" placeholder="Text filter in topic/payload" />
  </div>

  <div class="publish-box">
    <div style="margin-bottom:8px;color:#9ecbff;font-weight:700;">Publish Tester (optional)</div>
    <div class="publish-row">
      <input id="pubTopic" value="esp32/cmd/test" placeholder="Publish topic" />
      <input id="pubPayload" value='{"ping":true}' placeholder="Publish payload (JSON or text)" />
      <button id="pubBtn" class="btn orange">Publish</button>
    </div>
  </div>

  <div id="logBox" class="log"></div>
</div>

<script src="https://unpkg.com/mqtt/dist/mqtt.min.js"></script>
<script>
  let client = null;
  let messageCount = 0;
  const maxLines = 2000;

  const connStateEl = document.getElementById('connState');
  const subTopicEl = document.getElementById('subTopic');
  const msgCountEl = document.getElementById('msgCount');
  const wsUrlEl = document.getElementById('wsUrl');
  const subInputEl = document.getElementById('subInput');
  const searchInputEl = document.getElementById('searchInput');
  const pubTopicEl = document.getElementById('pubTopic');
  const pubPayloadEl = document.getElementById('pubPayload');
  const logBox = document.getElementById('logBox');

  function nowTime() {
    return new Date().toLocaleTimeString();
  }

  function addLine(kind, text) {
    const line = document.createElement('div');
    line.className = kind === 'RX' ? 'line-rx' : (kind === 'TX' ? 'line-tx' : 'line-sys');
    line.textContent = '[' + nowTime() + '] [' + kind + '] ' + text;
    logBox.appendChild(line);

    while (logBox.childElementCount > maxLines) {
      logBox.removeChild(logBox.firstChild);
    }
    logBox.scrollTop = logBox.scrollHeight;
  }

  function setConnState(connected) {
    connStateEl.textContent = connected ? 'Connected' : 'Disconnected';
    connStateEl.className = connected ? 'ok' : 'bad';
  }

  function getSubFilter() {
    const topic = (subInputEl.value || '#').trim();
    return topic.length ? topic : '#';
  }

  function connectMqtt() {
    const url = (wsUrlEl.value || '').trim();
    if (!url) {
      addLine('SYS', 'MQTT WS URL is required.');
      return;
    }

    if (client) {
      try { client.end(true); } catch (_) {}
      client = null;
    }

    addLine('SYS', 'Connecting to ' + url + ' ...');

    try {
      const connectOptions = { keepalive: 30, reconnectPeriod: 2000 };
      const configUser = "{{ config('services.mqtt.ws_username') ?: '' }}";
      const configPass = "{{ config('services.mqtt.ws_password') ?: '' }}";
      if (configUser) connectOptions.username = configUser;
      if (configPass) connectOptions.password = configPass;

      client = mqtt.connect(url, connectOptions);
    } catch (err) {
      addLine('SYS', 'Connect failed: ' + (err && err.message ? err.message : err));
      setConnState(false);
      return;
    }

    client.on('connect', function () {
      setConnState(true);
      const topic = getSubFilter();
      client.subscribe(topic, { qos: 0 }, function (err) {
        if (err) {
          addLine('SYS', 'Subscribe error: ' + (err.message || err));
          return;
        }
        subTopicEl.textContent = topic;
        addLine('SYS', 'Subscribed to ' + topic);
      });
    });

    client.on('reconnect', function () {
      addLine('SYS', 'Reconnecting...');
    });

    client.on('close', function () {
      setConnState(false);
      addLine('SYS', 'Connection closed.');
    });

    client.on('offline', function () {
      setConnState(false);
      addLine('SYS', 'Client offline.');
    });

    client.on('error', function (err) {
      addLine('SYS', 'Error: ' + (err && err.message ? err.message : err));
    });

    client.on('message', function (topic, payload) {
      const raw = payload ? payload.toString() : '';
      const filter = (searchInputEl.value || '').trim().toLowerCase();
      const text = topic + ' | ' + raw;
      if (filter && text.toLowerCase().indexOf(filter) === -1) {
        return;
      }

      messageCount += 1;
      msgCountEl.textContent = String(messageCount);

      let display = raw;
      try {
        display = JSON.stringify(JSON.parse(raw));
      } catch (_) {
      }
      addLine('RX', topic + ' -> ' + display);
    });
  }

  function disconnectMqtt() {
    if (!client) {
      setConnState(false);
      return;
    }
    try {
      client.end(true);
    } catch (_) {
    }
    client = null;
    setConnState(false);
    addLine('SYS', 'Disconnected by user.');
  }

  function resubscribe() {
    if (!client || !client.connected) {
      subTopicEl.textContent = getSubFilter();
      return;
    }

    const topic = getSubFilter();
    client.subscribe(topic, { qos: 0 }, function (err) {
      if (err) {
        addLine('SYS', 'Re-subscribe error: ' + (err.message || err));
        return;
      }
      subTopicEl.textContent = topic;
      addLine('SYS', 'Re-subscribed to ' + topic);
    });
  }

  function publishTest() {
    if (!client || !client.connected) {
      addLine('SYS', 'Connect first before publish.');
      return;
    }

    const topic = (pubTopicEl.value || '').trim();
    if (!topic) {
      addLine('SYS', 'Publish topic is required.');
      return;
    }

    const raw = (pubPayloadEl.value || '').trim();
    if (!raw) {
      addLine('SYS', 'Publish payload is required.');
      return;
    }

    let payloadToSend = raw;
    try {
      payloadToSend = JSON.stringify(JSON.parse(raw));
    } catch (_) {
    }

    client.publish(topic, payloadToSend, { qos: 0 }, function (err) {
      if (err) {
        addLine('SYS', 'Publish error: ' + (err.message || err));
        return;
      }
      addLine('TX', topic + ' <- ' + payloadToSend);
    });
  }

  document.getElementById('connectBtn').addEventListener('click', connectMqtt);
  document.getElementById('disconnectBtn').addEventListener('click', disconnectMqtt);
  document.getElementById('clearBtn').addEventListener('click', function () {
    logBox.innerHTML = '';
    messageCount = 0;
    msgCountEl.textContent = '0';
  });
  document.getElementById('pubBtn').addEventListener('click', publishTest);

  subInputEl.addEventListener('change', resubscribe);

  addLine('SYS', 'Ready. Click Connect to start monitoring all MQTT topics.');
</script>
</body>
</html>
