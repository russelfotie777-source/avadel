

async function avadelPostJSON(url, data) {
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data || {}),
  });
  const json = await res.json().catch(() => ({ ok: false, error: 'Réponse invalide du serveur.' }));
  if (!res.ok && !json.error) json.error = 'Erreur serveur (' + res.status + ')';
  return json;
}

async function runCertificationFlow(diplomaId, callbacks) {
  const { onStep, onSuccess, onError } = callbacks || {};
  try {
    onStep && onStep('Soumission de la transaction sur ' + (window.AVADEL_CHAIN_NAME || 'AvadelChain') + '…');
    const submitRes = await avadelPostJSON(window.AVADEL_BASE_URL + '/api/demander-certification.php', { diploma_id: diplomaId });
    if (!submitRes.ok) throw new Error(submitRes.error || 'Échec de la soumission.');

    onStep && onStep('Génération du QR code de vérification…');
    const qrDataUrl = await generateQrDataUrl(submitRes.verify_url);

    await avadelPostJSON(window.AVADEL_BASE_URL + '/api/save-qr.php', {
      type: 'diploma', id: submitRes.certification_id, image: qrDataUrl,
    });

    onStep && onStep('Minage du bloc en cours…');
    await new Promise(r => setTimeout(r, 2200));

    onStep && onStep('Confirmation de la transaction…');
    const confirmRes = await avadelPostJSON(window.AVADEL_BASE_URL + '/api/confirmer-certification.php', {
      certification_id: submitRes.certification_id,
    });
    if (!confirmRes.ok) throw new Error(confirmRes.error || 'Échec de la confirmation.');

    onSuccess && onSuccess({ ...submitRes, ...confirmRes });
  } catch (err) {
    onError && onError(err.message || String(err));
  }
}

function generateQrDataUrl(text) {
  return new Promise((resolve) => {
    const holder = document.createElement('div');
    holder.style.position = 'fixed';
    holder.style.left = '-9999px';
    document.body.appendChild(holder);
    new QRCode(holder, { text, width: 320, height: 320, colorDark: '#0A1628', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.H });
    setTimeout(() => {
      const canvas = holder.querySelector('canvas');
      const dataUrl = canvas ? canvas.toDataURL('image/png') : '';
      document.body.removeChild(holder);
      resolve(dataUrl);
    }, 150);
  });
}

async function runAttestationCertificationFlow(attestationId, callbacks) {
  const { onStep, onSuccess, onError } = callbacks || {};
  try {
    onStep && onStep('Soumission de la transaction sur ' + (window.AVADEL_CHAIN_NAME || 'AvadelChain') + '…');
    const submitRes = await avadelPostJSON(window.AVADEL_BASE_URL + '/api/demander-certification-attestation.php', { attestation_id: attestationId });
    if (!submitRes.ok) throw new Error(submitRes.error || 'Échec de la soumission.');

    onStep && onStep('Génération du QR code de vérification…');
    const qrDataUrl = await generateQrDataUrl(submitRes.verify_url);
    await avadelPostJSON(window.AVADEL_BASE_URL + '/api/save-qr.php', {
      type: 'attestation', id: attestationId, image: qrDataUrl,
    });

    onStep && onStep('Minage du bloc en cours…');
    await new Promise(r => setTimeout(r, 2200));

    onStep && onStep('Confirmation de la transaction…');
    const confirmRes = await avadelPostJSON(window.AVADEL_BASE_URL + '/api/confirmer-certification-attestation.php', { attestation_id: attestationId });
    if (!confirmRes.ok) throw new Error(confirmRes.error || 'Échec de la confirmation.');

    onSuccess && onSuccess({ ...submitRes, ...confirmRes });
  } catch (err) {
    onError && onError(err.message || String(err));
  }
}

async function downloadAndSaveCertificatePdf(elementId, opts) {
  const { type, id, filename } = opts;
  const el = document.getElementById(elementId);
  if (!el || !window.html2pdf) return;

  const worker = html2pdf().set({
    margin: 0,
    filename: filename || 'certificat-avadel.pdf',
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2, useCORS: true, backgroundColor: '#ffffff' },
    jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' },
  }).from(el);

  const pdfBlob = await worker.toPdf().output('blob');
  const url = URL.createObjectURL(pdfBlob);
  const a = document.createElement('a');
  a.href = url; a.download = filename || 'certificat-avadel.pdf';
  document.body.appendChild(a); a.click(); a.remove();

  const reader = new FileReader();
  reader.onloadend = async () => {
    await avadelPostJSON(window.AVADEL_BASE_URL + '/api/save-certificate-pdf.php', {
      type, id, pdf: reader.result,
    });
  };
  reader.readAsDataURL(pdfBlob);
}
