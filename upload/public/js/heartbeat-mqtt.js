// Simple MQTT Heartbeat viewer for Lab360 dashboard
// This script connects to MQTT over WebSocket and listens for heartbeat events for a given MAC

// Usage: Call initHeartbeatMQTT(mac) with the MAC address (no colons)

let mqttClient = null;
let heartbeatTimeout = null;
let lastHeartbeatAt = null;

function initHeartbeatMQTT(mac) {
    // Prefer server-provided WS URL; fallback to common local port 9001
    const wsUrl = (typeof window !== 'undefined' && window.MQTT_WS_URL) ? window.MQTT_WS_URL : 'ws://127.0.0.1:9001';
    console.log('[Heartbeat MQTT] Connecting to', wsUrl);
    const topic = `lab360/esp32/${mac}/telemetry`;
    
    if (typeof Paho === 'undefined') {
        console.error('Paho MQTT client not loaded!');
        return;
    }
    
    mqttClient = new Paho.MQTT.Client(wsUrl, 'dashboard-' + mac + '-' + Math.random().toString(16).substr(2, 8));
    
    mqttClient.onConnectionLost = function(responseObject) {
        setHeartbeatStatus('Disconnected', 'gray');
        setLastHeartbeat(null);
        if (responseObject && responseObject.errorCode) {
            console.warn('[Heartbeat MQTT] Connection lost', responseObject);
        }
    };
    mqttClient.onMessageArrived = function(message) {
        try {
            const data = JSON.parse(message.payloadString);
            if (data.event === 'device.heartbeat') {
                setHeartbeatStatus('Online', 'green');
                setLastHeartbeat(Date.now());
                if (heartbeatTimeout) clearTimeout(heartbeatTimeout);
                heartbeatTimeout = setTimeout(() => setHeartbeatStatus('Offline', 'red'), 35000);
            }
        } catch (e) {
            // Ignore
        }
    };
    
    const opts = {
        timeout: 5,
        keepAliveInterval: 30,
        onSuccess: function() {
            setHeartbeatStatus('Connected', 'blue');
            mqttClient.subscribe(topic);
        },
        onFailure: function() {
            setHeartbeatStatus('Connect Failed', 'gray');
            console.error('[Heartbeat MQTT] WebSocket connect failed to', wsUrl);
        }
    };
    if (wsUrl.startsWith('wss://')) {
        opts.useSSL = true;
    }
    if (typeof window !== 'undefined') {
        if (window.MQTT_WS_USERNAME) opts.userName = window.MQTT_WS_USERNAME;
        if (window.MQTT_WS_PASSWORD) opts.password = window.MQTT_WS_PASSWORD;
    }
    mqttClient.connect(opts);
}

function setHeartbeatStatus(text, color) {
    const el = document.getElementById('heartbeat-status');
    if (el) {
        el.textContent = text;
        el.style.color = color;
    }
}

function setLastHeartbeat(ts) {
    const el = document.getElementById('heartbeat-last');
    if (!el) return;
    if (!ts) {
        el.textContent = '';
        lastHeartbeatAt = null;
        return;
    }
    lastHeartbeatAt = ts;
    const d = new Date(ts);
    el.textContent = '(last heartbeat: ' + d.toLocaleTimeString() + ')';
}

// Optional: keep "last heartbeat Xs ago" fresh
setInterval(() => {
    const el = document.getElementById('heartbeat-last');
    if (!el || !lastHeartbeatAt) return;
    const seconds = Math.max(0, Math.floor((Date.now() - lastHeartbeatAt) / 1000));
    const d = new Date(lastHeartbeatAt);
    el.textContent = '(last heartbeat: ' + d.toLocaleTimeString() + `, ${seconds}s ago)`;
}, 5000);
