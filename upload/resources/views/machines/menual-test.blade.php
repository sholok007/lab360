@extends('layout.app')
@section('title', 'Lab360::Manual Test')

@section('content')
<style>
.manual-card {
  max-width: 920px;
  margin: 0 auto;
}

.manual-section-title {
  margin-bottom: 20px;
}

.protocol-input {
  min-width: 220px;
}
</style>

<div class="container-fluid">
  <div class="content-wrapper">
    <div class="row justify-content-center">
      <div class="col-md-12 text-center manual-section-title">
        <h1>RUN Button Setup</h1>
      </div>

      <div class="col-md-12 grid-margin stretch-card manual-card">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th style="width: 45%;">Test Name</th>
                    <th style="width: 40%;">Run Button Setup</th>
                    <th style="width: 15%;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($tests as $test)
                    <tr>
                      <td>{{ $test->name }}</td>
                      <td>
                        <input
                          type="text"
                          class="form-control protocol-input"
                          id="run_protocol_{{ $test->id }}"
                          value="{{ $protocolRows->get($test->id)?->protocol ?? '' }}"
                          placeholder="Enter run button setup"
                        >
                      </td>
                      <td>
                        <button
                          type="button"
                          class="btn btn-success btn-sm setup-protocol-btn"
                          data-test-id="{{ $test->id }}"
                          data-test-name="{{ $test->name }}"
                          data-protocol-type="run"
                        >
                          Save
                        </button>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="3" class="text-center">No tests found.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-12 text-center manual-section-title">
        <h1>Delete Button Setup</h1>
      </div>

      <div class="col-md-12 grid-margin stretch-card manual-card">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table">
                <thead>
                  <tr>
                    <th style="width: 45%;">Test Name</th>
                    <th style="width: 40%;">Delete Button Setup</th>
                    <th style="width: 15%;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($tests as $test)
                    <tr>
                      <td>{{ $test->name }}</td>
                      <td>
                        <input
                          type="text"
                          class="form-control protocol-input"
                          id="delete_protocol_{{ $test->id }}"
                          value="{{ $protocolRows->get($test->id)?->delete_protocol ?? '' }}"
                          placeholder="Enter delete button setup"
                        >
                      </td>
                      <td>
                        <button
                          type="button"
                          class="btn btn-success btn-sm setup-protocol-btn"
                          data-test-id="{{ $test->id }}"
                          data-test-name="{{ $test->name }}"
                          data-protocol-type="delete"
                        >
                          Save
                        </button>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="3" class="text-center">No tests found.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('script')
<script>
const saveProtocolUrl = "{{ route('machines.menual-test.protocol.save', $machine->id) }}";
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

document.addEventListener('click', function (event) {
  const button = event.target.closest('.setup-protocol-btn');
  if (!button) return;

  const testId = button.getAttribute('data-test-id');
  const testName = button.getAttribute('data-test-name');
  const protocolType = button.getAttribute('data-protocol-type') || 'run';
  const inputEl = document.getElementById(`${protocolType}_protocol_${testId}`);
  const protocolValue = inputEl ? inputEl.value.trim() : '';
  const buttonLabel = protocolType === 'delete' ? 'delete button setup' : 'run button setup';

  if (!protocolValue) {
    alert(`Please enter ${buttonLabel}.`);
    return;
  }

  button.disabled = true;

  fetch(saveProtocolUrl, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': csrfToken,
    },
    body: JSON.stringify({
      test_id: Number(testId),
      protocol: protocolValue,
      protocol_type: protocolType,
    }),
  })
    .then(async (response) => {
      const raw = await response.text();
      let data = {};
      try {
        data = raw ? JSON.parse(raw) : {};
      } catch (e) {
        data = {};
      }
      if (!response.ok || !data.success) {
        throw new Error(data.message || `Save failed (HTTP ${response.status})`);
      }
      alert(`${buttonLabel} saved for ${testName}`);
    })
    .catch((error) => {
      alert(error.message || 'Could not save protocol');
    })
    .finally(() => {
      button.disabled = false;
    });
});
</script>
@endsection
