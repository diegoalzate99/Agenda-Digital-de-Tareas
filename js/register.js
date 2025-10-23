(() => {
  const q = s => document.querySelector(s);
  const msg = q('#msg');
  const frmRegister = q('#frmRegister');
  const frmVerif = q('#frmVerif');
  const uidInput = q('#uid');
  const btnRegister = q('#btnRegister');
  const btnVerif = q('#btnVerif');

  const showMsg = (text, type='danger') => {
    msg.classList.remove('hidden','alert-danger','alert-success');
    msg.textContent = text;
    msg.classList.add('alert', `alert-${type}`);
  };
  const hideMsg = () => msg.classList.add('hidden');

  // Paso 1: Registro
  frmRegister?.addEventListener('submit', async e => {
    e.preventDefault(); hideMsg(); btnRegister.disabled = true;
    try {
      const r = await fetch('/AgendaDigital/ajax/auth/register.php', {
        method:'POST',
        body:new FormData(frmRegister)
      });
      const j = await r.json();
      if (j.need_verif) {
        frmRegister.classList.add('hidden');
        frmVerif.classList.remove('hidden');
        uidInput.value = j.uid;
        showMsg('Se envió un código a tu correo electrónico.','success');
      } else if (j.ok && j.redirect) {
        location.href = j.redirect;
      } else {
        showMsg(j.msg || 'Error al registrar.');
      }
    } catch {
      showMsg('Error de conexión.');
    }
    btnRegister.disabled = false;
  });

  // Paso 2: Verificar
  frmVerif?.addEventListener('submit', async e => {
    e.preventDefault(); hideMsg(); btnVerif.disabled = true;
    try {
      const r = await fetch('/AgendaDigital/ajax/auth/register.php', {
        method:'POST',
        body:new FormData(frmVerif)
      });
      const j = await r.json();
      if (j.ok && j.redirect) {
        showMsg('Cuenta verificada. Redirigiendo...','success');
        setTimeout(()=>location.href=j.redirect,1200);
      } else {
        showMsg(j.msg || 'Código inválido o expirado');
      }
    } catch {
      showMsg('Error de red.');
    }
    btnVerif.disabled = false;
  });
})();
