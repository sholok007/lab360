// Heartbeat viewer using Laravel Reverb (Pusher protocol)
// Requires window.REVERB_WS_URL and calls initHeartbeatReverb(mac)

let hbSocket = null;
let hbLastAt = null;
let hbTimer = null;
let hbChannelName = null;
let hbConnected = false;

function initHeartbeatReverb(mac) {
  const safeMac = (mac || '').replace(/:/g, '').trim();
  const channel = 'machine.' + safeMac;
  hbChannelName = channel;
  const wsUrl = window.REVERB_WS_URL;
  const urlEl = document.getElementById('mqtt-ws-url');
  if (urlEl) urlEl.textContent = 'WS: ' + wsUrl;

  if (!wsUrl) {
    setStatus('WS not configured', 'gray');
    return;
  }

  try {
    hbSocket = new WebSocket(wsUrl);
  } catch (e) {
    setStatus('WS error', 'gray');
    return;
  }

  hbSocket.onopen = () => {
    hbConnected = true;
    setStatus('Connected', 'blue');
  };

  hbSocket.onmessage = (evt) => {
    try {
      const msg = JSON.parse(evt.data);
      // Respond to ping frames to keep connection alive
      if (msg.event === 'pusher:ping') {
        hbSocket.send(JSON.stringify({ event: 'pusher:pong', data: {} }));
        return;
      }
      // Connection established – now subscribe
      if (msg.event === 'pusher:connection_established') {
        const sub = { event: 'pusher:subscribe', data: { channel } };
        hbSocket.send(JSON.stringify(sub));
        return;
      }
      if (msg.event === 'pusher_internal:subscription_succeeded') {
        setStatus('Subscribed', 'blue');
        return;
      }
      if (msg.event === 'device.data') {
        const payload = typeof msg.data === 'string' ? JSON.parse(msg.data) : msg.data;
        hbLastAt = Date.now();
        setStatus('Online', 'green');
        updateLast();
        resetOfflineTimer();
        // Render last payload
        renderPayload(payload);
      }
    } catch (_) {
      // ignore frames we don't understand
    }
  };

  hbSocket.onerror = () => {
    hbConnected = false;
    setStatus('Error', 'gray');
  };
  hbSocket.onclose = () => {
    hbConnected = false;
    setStatus('Disconnected', 'gray');
    hbChannelName = null;
  };
}

function setStatus(text, color) {
  const el = document.getElementById('heartbeat-status');
  if (!el) return;
  el.textContent = text;
  el.style.color = color;
}

function updateLast() {
  const el = document.getElementById('heartbeat-last');
  if (!el) return;
  if (!hbLastAt) { el.textContent = ''; return; }
  const d = new Date(hbLastAt);
  const secs = Math.max(0, Math.floor((Date.now() - hbLastAt) / 1000));
  el.textContent = '(last heartbeat: ' + d.toLocaleTimeString() + `, ${secs}s ago)`;
}

function resetOfflineTimer() {
  if (hbTimer) clearTimeout(hbTimer);
  hbTimer = setTimeout(() => setStatus('Offline', 'red'), 35000);
}

setInterval(updateLast, 5000);

function pickTopic(obj) {
  if (!obj || typeof obj !== 'object') return undefined;
  if (obj.topic && typeof obj.topic === 'string') return obj.topic;
  if (obj.data && typeof obj.data === 'object' && typeof obj.data.topic === 'string') return obj.data.topic;
  if (obj.payload && typeof obj.payload === 'object' && typeof obj.payload.topic === 'string') return obj.payload.topic;
  // Fallback: derive from MAC if present
  const mac = (obj.mac_id || (obj.data && obj.data.mac_id) || '').toString();
  if (mac) {
    const safe = mac.replace(/:/g, '');
    return 'lab360/esp32/' + safe + '/telemetry';
  }
  return undefined;
}

function renderPayload(obj) {
  try {
    const pre = document.getElementById('last-payload');
    if (pre) {
      pre.textContent = JSON.stringify(obj, null, 2);
    }
    const tEl = document.getElementById('payload-time');
    if (tEl) {
      const d = new Date();
      tEl.textContent = 'Time: ' + d.toLocaleString();
    }
    const topic = pickTopic(obj);
    const topicEl = document.getElementById('payload-topic');
    if (topicEl) topicEl.textContent = 'Topic: ' + (topic || '—');
    // If payload explicitly carries a heartbeat flag/status, reflect it
    if (obj && (obj.heartbeat || obj.status === 'heartbeat')) {
      setStatus('Heartbeat', 'green');
      hbLastAt = Date.now();
      updateLast();
      resetOfflineTimer();
    }
  } catch (e) {
    // noop
  }
}

// Clear button handler to reset the payload display
function clearLastPayload() {
  const pre = document.getElementById('last-payload');
  if (pre) pre.textContent = '';
  const tEl = document.getElementById('payload-time');
  if (tEl) tEl.textContent = 'Time: —';
  const topicEl = document.getElementById('payload-topic');
  if (topicEl) topicEl.textContent = 'Topic: —';
  hbLastAt = null;
}

// Wire button click if present
document.addEventListener('DOMContentLoaded', () => {
  const btn = document.getElementById('clear-payload-btn');
  if (btn) btn.addEventListener('click', clearLastPayload);
});
