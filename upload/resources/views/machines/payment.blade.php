@extends('layout.app')
@section('title', 'Lab360::Payment Gateway')

@section('content')
<div class="container-fluid py-4">
    <div class="content-wrapper">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7 col-xl-5">
                <div class="prepaid-card mb-4">
                    <h2>Service Status</h2>

                    <p class="prepaid-due"><strong>Payment Due Date:</strong><span id="dueDate"></span></p>

                    <p id="statusText" class="prepaid-status"></p>

                    <p id="daysLeft" class="prepaid-days"></p>

                    <div class="prepaid-progress-container">
                        <div id="progressBar" class="prepaid-progress-bar"></div>
                    </div>

                    <p id="warningMsg" class="prepaid-warning"></p>

                    <div class="prepaid-actions">
                        <button type="button" id="renewBtn" class="btn prepaid-renew-btn">Renew</button>
                        <div class="auto-renew-switch-wrap">
                            <span id="autoRenewLabel" class="auto-renew-switch-label">Auto Renew: Off</span>
                            <label class="auto-renew-switch" for="autoRenewToggle">
                                <input type="checkbox" id="autoRenewToggle">
                                <span class="auto-renew-slider"></span>
                            </label>
                        </div>
                    </div>

                    <div id="autoRenewPanel" class="auto-renew-panel" style="display: none;">
                        <h5>Auto Renew Payment Info</h5>

                        <div class="auto-renew-methods">
                            <label><input type="radio" name="autoRenewMethod" id="arMethodCard" value="card" checked> Bank Card</label>
                            <label><input type="radio" name="autoRenewMethod" id="arMethodPaypal" value="paypal"> PayPal</label>
                        </div>

                        <div id="autoRenewCardFields" class="auto-renew-fields">
                            <input type="text" id="arCardName" class="form-control mb-2" placeholder="Cardholder Name">
                            <input type="text" id="arCardNumber" class="form-control mb-2" placeholder="1234 5678 9012 3456" maxlength="19">
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="text" id="arExpiry" class="form-control" placeholder="MM/YY" maxlength="5">
                                </div>
                                <div class="col-6">
                                    <input type="text" id="arCvv" class="form-control" placeholder="CVV" maxlength="3">
                                </div>
                            </div>
                        </div>

                        <div id="autoRenewPaypalFields" class="auto-renew-fields" style="display: none;">
                            <input type="email" id="arPaypalEmail" class="form-control" placeholder="PayPal Email">
                        </div>

                        <button type="button" id="saveAutoRenewBtn" class="btn prepaid-save-btn mt-3">Save Auto Renew</button>
                        <p id="autoRenewMsg" class="auto-renew-msg"></p>
                    </div>
                </div>

                <div id="paymentGatewaySection" class="payment-shell" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="{{ route('machines.index') }}" class="btn btn-sm btn-secondary">Back</a>
                        <span class="machine-pill">Machine: {{ $machine->machine_name }}</span>
                    </div>

                    <h2 class="payment-title">Payment Gateway</h2>

                    <form id="paymentForm" novalidate>
                        <div class="form-group mb-3">
                            <label for="cardName" class="form-label">Cardholder Name</label>
                            <input type="text" id="cardName" class="form-control" placeholder="John Doe" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="cardNumber" class="form-label">Card Number</label>
                            <input type="text" id="cardNumber" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19" required>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <label for="expiry" class="form-label">Expiry Date</label>
                                <input type="text" id="expiry" class="form-control" placeholder="MM/YY" maxlength="5" required>
                            </div>
                            <div class="col-6">
                                <label for="cvv" class="form-label">CVV</label>
                                <input type="text" id="cvv" class="form-control" placeholder="123" maxlength="3" required>
                            </div>
                        </div>

                        <button type="submit" class="btn pay-btn w-100 mt-4">Pay with Card</button>
                    </form>

                    <div class="divider"><span>OR</span></div>

                    <div class="paypal-section">
                        <button id="paypalBtn" type="button" class="btn w-100 paypal-btn">Pay with PayPal</button>
                    </div>

                    <div id="message" class="mt-3 text-center fw-bold"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.prepaid-card {
    background: #f7f7f8;
    padding: 30px 24px;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    text-align: center;
}

.prepaid-card h2 {
    margin-bottom: 16px;
    color: #000;
    font-size: 40px;
    font-weight: 700;
}

.prepaid-card p {
    color: #111;
    margin-bottom: 10px;
}

.prepaid-due {
    font-size: 16px;
}

.prepaid-due strong {
    font-weight: 700;
    margin-right: 6px;
}

.prepaid-status {
    font-weight: 700;
    font-size: 36px;
    margin: 10px 0;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.prepaid-status-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    display: inline-block;
    border: 2px solid rgba(0, 0, 0, 0.35);
}

.prepaid-status.green {
    color: green;
}

.prepaid-status.green .prepaid-status-dot {
    background: #12c61d;
}

.prepaid-status.yellow {
    color: orange;
}

.prepaid-status.yellow .prepaid-status-dot {
    background: #f5a623;
}

.prepaid-status.red {
    color: red;
}

.prepaid-status.red .prepaid-status-dot {
    background: #df2e2e;
}

.prepaid-days {
    font-size: 30px;
    margin-bottom: 12px;
}

.prepaid-progress-container {
    width: 100%;
    height: 14px;
    background: #e1e1e4;
    border-radius: 999px;
    overflow: hidden;
    margin: 16px 0 8px;
}

.prepaid-progress-bar {
    height: 100%;
    width: 0%;
    background: green;
    transition: width 0.5s ease;
}

.prepaid-warning {
    font-size: 13px;
    color: red;
    margin-top: 8px;
    min-height: 20px;
}

.prepaid-actions {
    margin-top: 10px;
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}

.prepaid-renew-btn,
.prepaid-auto-renew-btn {
    border: none;
    border-radius: 8px;
    padding: 8px 14px;
    font-weight: 700;
    font-size: 13px;
}

.prepaid-renew-btn {
    background: #0ea5e9;
    color: #fff;
}

.prepaid-renew-btn:hover {
    background: #0284c7;
    color: #fff;
}

.prepaid-renew-btn:disabled {
    background: #9ca3af;
    color: #e5e7eb;
    cursor: not-allowed;
}

.auto-renew-switch-wrap {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.auto-renew-switch-label {
    font-size: 13px;
    font-weight: 700;
    color: #111827;
}

.auto-renew-switch {
    position: relative;
    width: 44px;
    height: 24px;
    margin: 0;
}

.auto-renew-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.auto-renew-slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background: #d1d5db;
    transition: .2s;
    border-radius: 999px;
}

.auto-renew-slider:before {
    content: '';
    position: absolute;
    width: 18px;
    height: 18px;
    left: 3px;
    top: 3px;
    background: #fff;
    border-radius: 50%;
    transition: .2s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.25);
}

.auto-renew-switch input:checked + .auto-renew-slider {
    background: #16a34a;
}

.auto-renew-switch input:checked + .auto-renew-slider:before {
    transform: translateX(20px);
}

.auto-renew-panel {
    margin-top: 14px;
    text-align: left;
    background: #eef3ff;
    border: 1px solid #d8e1f2;
    border-radius: 10px;
    padding: 12px;
}

.auto-renew-panel h5 {
    margin-bottom: 10px;
    font-weight: 700;
    color: #1f2d4d;
}

.auto-renew-methods {
    display: flex;
    gap: 16px;
    margin-bottom: 10px;
    font-size: 14px;
}

.auto-renew-methods label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin: 0;
    color: #1f2937;
}

.prepaid-save-btn {
    background: #2563eb;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 8px 14px;
    font-weight: 700;
}

.prepaid-save-btn:hover {
    background: #1d4ed8;
    color: #fff;
}

.auto-renew-msg {
    margin-top: 8px;
    margin-bottom: 0;
    font-size: 13px;
    min-height: 20px;
}

@media (max-width: 767px) {
    .prepaid-card h2 {
        font-size: 34px;
    }

    .prepaid-status {
        font-size: 30px;
    }

    .prepaid-days {
        font-size: 24px;
    }
}

.payment-shell {
    background-color: #ffffff;
    padding: 28px;
    border-radius: 14px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.payment-title {
    text-align: center;
    margin-bottom: 20px;
    color: #222;
    font-weight: 700;
}

.machine-pill {
    background: #eef3ff;
    color: #2f4e9f;
    border-radius: 999px;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: 600;
}

.pay-btn {
    background-color: #28a745;
    border: none;
    color: #fff;
    font-size: 17px;
    font-weight: 600;
    border-radius: 8px;
    padding: 11px;
}

.pay-btn:hover {
    background-color: #218838;
    color: #fff;
}

.divider {
    text-align: center;
    margin: 20px 0;
    position: relative;
}

.divider span {
    background: #fff;
    padding: 0 10px;
    color: #666;
    position: relative;
    z-index: 1;
}

.divider::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    height: 1px;
    background-color: #ccc;
    z-index: 0;
}

.paypal-btn {
    background-color: #ffc439;
    color: #111;
    font-weight: 700;
    border: none;
    border-radius: 8px;
    padding: 11px;
}

.paypal-btn:hover {
    background-color: #e0ac1c;
    color: #111;
}
</style>
@endsection

@section('script')
<script>
const dueDate = new Date('2026-04-30');
const totalDays = 90;

const dueDateEl = document.getElementById('dueDate');
const statusText = document.getElementById('statusText');
const daysLeftEl = document.getElementById('daysLeft');
const progressBar = document.getElementById('progressBar');
const warningMsg = document.getElementById('warningMsg');
const renewBtn = document.getElementById('renewBtn');
const autoRenewToggle = document.getElementById('autoRenewToggle');
const autoRenewLabel = document.getElementById('autoRenewLabel');
const paymentGatewaySection = document.getElementById('paymentGatewaySection');
const autoRenewPanel = document.getElementById('autoRenewPanel');
const arMethodCard = document.getElementById('arMethodCard');
const arMethodPaypal = document.getElementById('arMethodPaypal');
const autoRenewCardFields = document.getElementById('autoRenewCardFields');
const autoRenewPaypalFields = document.getElementById('autoRenewPaypalFields');
const saveAutoRenewBtn = document.getElementById('saveAutoRenewBtn');
const autoRenewMsg = document.getElementById('autoRenewMsg');

dueDateEl.innerText = dueDate.toDateString();

const today = new Date();
const diffTime = dueDate - today;
const daysLeft = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

daysLeftEl.innerText = '\u23F3 ' + daysLeft + ' days remaining';

if (daysLeft > 30) {
    statusText.innerHTML = '<span class="prepaid-status-dot"></span>Active';
    statusText.className = 'prepaid-status green';
    progressBar.style.background = 'green';
} else if (daysLeft > 0) {
    statusText.innerHTML = '<span class="prepaid-status-dot"></span>Expiring Soon';
    statusText.className = 'prepaid-status yellow';
    progressBar.style.background = 'orange';
    warningMsg.innerText = 'Your service will expire within 30 days!';
} else {
    statusText.innerHTML = '<span class="prepaid-status-dot"></span>Expired';
    statusText.className = 'prepaid-status red';
    progressBar.style.background = 'red';
    warningMsg.innerText = 'Service expired. Renew now!';
}

let usedDays = totalDays - daysLeft;
let percent = (usedDays / totalDays) * 100;
percent = Math.max(0, Math.min(100, percent));
progressBar.style.width = percent + '%';

let autoRenewEnabled = false;
renewBtn.addEventListener('click', function () {
    warningMsg.style.color = '#0f5132';
    warningMsg.innerText = 'Please complete payment details below.';
    if (paymentGatewaySection) {
        paymentGatewaySection.style.display = 'block';
        paymentGatewaySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
});

autoRenewToggle.addEventListener('change', function () {
    autoRenewEnabled = autoRenewToggle.checked;
    if (autoRenewEnabled) {
        autoRenewLabel.innerText = 'Auto Renew: On';
        autoRenewPanel.style.display = 'block';
        renewBtn.disabled = true;
        warningMsg.style.color = '#0f5132';
        warningMsg.innerText = 'Auto renew is enabled.';
    } else {
        autoRenewLabel.innerText = 'Auto Renew: Off';
        autoRenewPanel.style.display = 'none';
        renewBtn.disabled = false;
        autoRenewMsg.innerText = '';
        warningMsg.style.color = 'red';
        warningMsg.innerText = 'Auto renew is disabled.';
    }
});

function toggleAutoRenewMethodFields() {
    if (arMethodCard.checked) {
        autoRenewCardFields.style.display = 'block';
        autoRenewPaypalFields.style.display = 'none';
    } else {
        autoRenewCardFields.style.display = 'none';
        autoRenewPaypalFields.style.display = 'block';
    }
}

arMethodCard.addEventListener('change', toggleAutoRenewMethodFields);
arMethodPaypal.addEventListener('change', toggleAutoRenewMethodFields);

saveAutoRenewBtn.addEventListener('click', function () {
    autoRenewMsg.style.color = 'red';

    if (arMethodCard.checked) {
        const name = document.getElementById('arCardName').value.trim();
        const number = document.getElementById('arCardNumber').value.replace(/\s+/g, '');
        const expiry = document.getElementById('arExpiry').value.trim();
        const cvv = document.getElementById('arCvv').value.trim();

        if (!name || number.length !== 16 || expiry.length !== 5 || cvv.length !== 3) {
            autoRenewMsg.innerText = 'Please enter valid bank card details.';
            return;
        }
    } else {
        const paypalEmail = document.getElementById('arPaypalEmail').value.trim();
        const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(paypalEmail);
        if (!emailOk) {
            autoRenewMsg.innerText = 'Please enter a valid PayPal email.';
            return;
        }
    }

    autoRenewMsg.style.color = '#0f5132';
    autoRenewMsg.innerText = 'Auto renew payment info saved successfully.';
});

const form = document.getElementById('paymentForm');
const message = document.getElementById('message');
const paypalBtn = document.getElementById('paypalBtn');

form.addEventListener('submit', function (e) {
    e.preventDefault();
    message.style.color = 'red';

    const cardName = document.getElementById('cardName').value.trim();
    const cardNumber = document.getElementById('cardNumber').value.replace(/\s+/g, '');
    const expiry = document.getElementById('expiry').value.trim();
    const cvv = document.getElementById('cvv').value.trim();

    if (cardName === '' || cardNumber.length !== 16 || expiry.length !== 5 || cvv.length !== 3) {
        message.textContent = 'Please enter valid card details!';
        return;
    }

    message.style.color = 'green';
    message.textContent = 'Card Payment Successful!';
    form.reset();
});

paypalBtn.addEventListener('click', () => {
    message.style.color = 'green';
    message.textContent = 'Redirecting to PayPal...';
    setTimeout(() => {
        alert('Simulated PayPal payment complete!');
        message.textContent = '';
    }, 1500);
});

const cardInput = document.getElementById('cardNumber');
cardInput.addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    value = value.match(/.{1,4}/g)?.join(' ') || '';
    e.target.value = value;
});

const expiryInput = document.getElementById('expiry');
expiryInput.addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 3) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4);
    }
    e.target.value = value;
});

const arCardInput = document.getElementById('arCardNumber');
arCardInput.addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    value = value.match(/.{1,4}/g)?.join(' ') || '';
    e.target.value = value;
});

const arExpiryInput = document.getElementById('arExpiry');
arExpiryInput.addEventListener('input', function (e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 3) {
        value = value.slice(0, 2) + '/' + value.slice(2, 4);
    }
    e.target.value = value;
});
</script>
@endsection
