<!DOCTYPE html>
<html lang="tet">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Estasaun Prezensa — Conselho de Imprensa</title>
<style>
  body {
    margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #122446, #1D5CA6);
    font-family: 'Segoe UI', sans-serif; color: #fff;
  }
  .kiosk { text-align: center; max-width: 480px; padding: 40px; }
  .kiosk h1 { font-size: 1.6rem; margin-bottom: 6px; }
  .kiosk p.subtitle { opacity: .8; margin-bottom: 30px; }
  .scan-icon { font-size: 4rem; margin-bottom: 16px; }
  #hiddenInput { position: absolute; opacity: 0; pointer-events: none; }
  .result-card {
    background: rgba(255,255,255,.1); border-radius: 16px; padding: 24px; margin-top: 20px;
    backdrop-filter: blur(6px); display: none;
  }
  .result-card.show { display: block; }
  .result-card img.photo { width: 90px; height: 90px; border-radius: 12px; object-fit: cover; margin-bottom: 10px; }
  .result-name { font-size: 1.3rem; font-weight: 600; }
  .result-label { font-size: 1.5rem; font-weight: 700; margin: 8px 0; }
  .result-time { opacity: .8; }
  .late-badge { background: #dc2626; padding: 4px 12px; border-radius: 20px; font-size: .85rem; margin-top: 8px; display: inline-block; margin-right: 6px; }
  .early-badge { background: #b45309; padding: 4px 12px; border-radius: 20px; font-size: .85rem; margin-top: 8px; display: inline-block; margin-right: 6px; }
  .overtime-badge { background: #7E57C2; padding: 4px 12px; border-radius: 20px; font-size: .85rem; margin-top: 8px; display: inline-block; }
  .clock { font-size: 1rem; opacity: .7; margin-top: 30px; }
</style>
</head>
<body>
  <div class="kiosk">
    <div class="scan-icon">📇</div>
    <h1>Estasaun Prezensa</h1>
    <p class="subtitle">Conselho de Imprensa de Timor-Leste — dese/toka kartaun ba scanner</p>

    <input type="text" id="hiddenInput" autofocus>

    <div id="waitingMsg">Hein scan...</div>

    <div class="result-card" id="resultCard">
      <img class="photo" id="resultPhoto" src="">
      <div class="result-name" id="resultName"></div>
      <div class="result-label" id="resultLabel"></div>
      <div class="result-time" id="resultTime"></div>
      <div id="lateBadge" class="late-badge" style="display:none;">⚠ ATRASADU</div>
      <div id="earlyBadge" class="early-badge" style="display:none;">⚠ SAI SEDU</div>
      <div id="overtimeBadge" class="overtime-badge" style="display:none;">⏱ ORAS EXTRA</div>
    </div>

    <div class="clock" id="clock"></div>
  </div>

<script>
  const deviceKey = '{{ $device->api_key }}';
  const hiddenInput = document.getElementById('hiddenInput');
  const resultCard = document.getElementById('resultCard');
  const waitingMsg = document.getElementById('waitingMsg');

  // Mantein input sempre focus (atu scanner USB "hakerek" diretu ba ida-ne'e)
  function refocus() { hiddenInput.focus(); }
  setInterval(refocus, 500);
  document.addEventListener('click', refocus);
  refocus();

  hiddenInput.addEventListener('keypress', async function (e) {
    if (e.key === 'Enter') {
      const qrCode = hiddenInput.value.trim();
      hiddenInput.value = '';
      if (!qrCode) return;

      waitingMsg.textContent = 'Prosesa...';

      try {
        const res = await fetch('{{ route("attendance.scan.process") }}', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ qr_code: qrCode, device_key: deviceKey }),
        });
        const data = await res.json();

        if (data.success) {
          document.getElementById('resultPhoto').src = data.employee.photo || '';
          document.getElementById('resultPhoto').style.display = data.employee.photo ? 'inline-block' : 'none';
          document.getElementById('resultName').textContent = data.employee.name;
          document.getElementById('resultLabel').textContent = data.scan_label;
          document.getElementById('resultTime').textContent = 'Ora: ' + data.time;
          document.getElementById('lateBadge').style.display = data.is_late ? 'inline-block' : 'none';
          document.getElementById('earlyBadge').style.display = data.is_early_leave ? 'inline-block' : 'none';
          document.getElementById('overtimeBadge').style.display = data.is_overtime ? 'inline-block' : 'none';
          resultCard.classList.add('show');
          waitingMsg.textContent = '';

          setTimeout(() => {
            resultCard.classList.remove('show');
            waitingMsg.textContent = 'Hein scan...';
          }, 4000);
        } else {
          waitingMsg.textContent = '❌ ' + data.message;
          setTimeout(() => { waitingMsg.textContent = 'Hein scan...'; }, 3000);
        }
      } catch (err) {
        waitingMsg.textContent = '❌ Erru konexaun.';
      }
    }
  });

  function updateClock() {
    document.getElementById('clock').textContent = new Date().toLocaleString('pt-PT', { dateStyle: 'full', timeStyle: 'medium' });
  }
  setInterval(updateClock, 1000);
  updateClock();
</script>
</body>
</html>
