@extends('layout.app')
@section('title', 'MQTT Messages')

@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title">MQTT Messages for <code>{{ $deviceId }}</code></h4>
          <div class="d-flex align-items-center mb-2">
            <button id="clearBtn" class="btn btn-sm btn-outline-secondary mr-2">Clear</button>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="prettyChk">
              <label class="form-check-label" for="prettyChk">Pretty JSON</label>
            </div>
          </div>
          <div class="table-responsive" style="max-height: 400px; overflow:auto;">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Timestamp</th>
                  <th>Topic</th>
                  <th>Payload (JSON)</th>
                </tr>
              </thead>
              <tbody id="msgBody">
                @forelse ($messages as $m)
                  <tr>
                    <td class="align-top">{{ $m['ts'] ? date('Y-m-d H:i:s', $m['ts']) : '' }}</td>
                    <td class="align-top">{{ $m['topic'] ?? '' }}</td>
                    <td class="align-top"><pre style="white-space: pre-wrap;">{{ json_encode($m['payload']) }}</pre></td>
                  </tr>
                @empty
                  <tr><td colspan="3">No messages yet</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('script')
<script>
const deviceId = @json($deviceId);
function fmt(obj, pretty){ try { return pretty ? JSON.stringify(obj, null, 2) : JSON.stringify(obj); } catch(e){ return String(obj); } }
async function refresh(){
  const r = await fetch(`/mqtt/messages/${deviceId}`, { headers: { 'Accept': 'application/json' }});
  const d = await r.json();
  const body = document.getElementById('msgBody');
  const pretty = document.getElementById('prettyChk')?.checked;
  const items = d.messages || [];
  if(items.length === 0){ body.innerHTML = '<tr><td colspan="3">No messages yet</td></tr>'; return; }
  body.innerHTML = items.map(m => {
    const ts = m.ts ? new Date(m.ts*1000).toLocaleString() : '';
    const topic = m.topic || '';
    const payload = typeof m.payload === 'object' ? fmt(m.payload, pretty) : String(m.payload);
    return `<tr><td class="align-top">${ts}</td><td class="align-top">${topic}</td><td class="align-top"><pre style="white-space:pre-wrap;">${payload}</pre></td></tr>`;
  }).join('');
}

document.getElementById('prettyChk')?.addEventListener('change', refresh);

document.getElementById('clearBtn')?.addEventListener('click', async () => {
  const resp = await fetch('/mqtt/messages/clear', { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }});
  if(resp.ok){
    document.getElementById('msgBody').innerHTML = '<tr><td colspan="3">No messages yet</td></tr>';
  } else {
    alert('Failed to clear log');
  }
});

setInterval(refresh, 3000);
</script>
@endsection
