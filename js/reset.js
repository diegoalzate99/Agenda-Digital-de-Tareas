(() => {
  const q = s => document.querySelector(s);
  const msg = q('#msg');
  const frmCorreo = q('#frmCorreo');
  const frmCodigo = q('#frmCodigo');
  const frmReset = q('#frmReset');
  const uidInput = q('#uid');
  const uidReset = q('#uid_reset');

  const showMsg = (text, type='danger') => {
    msg.classList.remove('hidden','alert-danger','alert-success');
    msg.textContent = text;
    msg.classList.add('alert', `alert-${type}`);
  };
  const hideMsg = () => msg.classList.add('hidden');

  // Paso 1: enviar correo
  frmCorreo?.addEventListener('submit', async e => {
    e.preventDefault(); hideMsg();
    const btn = q('#btnCorreo'); btn.disabled = true;
    try {
      const r = await fetch('/AgendaDigital/ajax/auth/reset_send.php', { method:'POST', body:new FormData(frmCorreo) });
      const j = await r.json();
      if (j.ok) {
        uidInput.value = j.uid;
        frmCorreo.classList.add('hidden');
        frmCodigo.classList.remove('hidden');
        showMsg(j.msg,'success');
      } else showMsg(j.msg || 'No se pudo enviar el código');
    } catch {
      showMsg('Error de red');
    }
    btn.disabled = false;
  });

  // Paso 2: verificar código
  frmCodigo?.addEventListener('submit', async e => {
    e.preventDefault(); hideMsg();
    const btn = q('#btnCodigo'); btn.disabled = true;
    try {
      const r = await fetch('/AgendaDigital/ajax/auth/reset_verify.php', { method:'POST', body:new FormData(frmCodigo) });
      const j = await r.json();
      if (j.ok) {
        uidReset.value = j.uid;
        frmCodigo.classList.add('hidden');
        frmReset.classList.remove('hidden');
        showMsg('Código verificado, ahora ingresa tu nueva contraseña','success');
      } else showMsg(j.msg || 'Código incorrecto');
    } catch {
      showMsg('Error de red');
    }
    btn.disabled = false;
  });

  // Paso 3: actualizar contraseña
  frmReset?.addEventListener('submit', async e => {
    e.preventDefault(); hideMsg();
    const btn = q('#btnReset'); btn.disabled = true;
    try {
      const r = await fetch('/AgendaDigital/ajax/auth/reset_update.php', { method:'POST', body:new FormData(frmReset) });
      const j = await r.json();
      if (j.ok) {
        showMsg('Contraseña actualizada correctamente','success');
        setTimeout(()=>location.href='/AgendaDigital/',2000);
      } else showMsg(j.msg || 'No se pudo actualizar la contraseña');
    } catch {
      showMsg('Error de red');
    }
    btn.disabled = false;
  });
})();
