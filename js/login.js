(() => {
  const q = s => document.querySelector(s);
  const frmLogin = q('#frmLogin');
  const frm2FA   = q('#frm2FA');
  const msg      = q('#msg');
  const uidInput = q('#uid');
  const btnLogin = q('#btnLogin');
  const btn2FA   = q('#btn2FA');
  const resend   = q('#resend');

  const showMsg = (text, type='danger') => {
    msg.classList.remove('hidden','alert-danger','alert-success','alert-info');
    msg.textContent = text;
    msg.classList.add('alert', `alert-${type}`);
  };
  const hideMsg = () => msg.classList.add('hidden');

  const backToLoginUI = (message) => {
    frm2FA.classList.add('hidden');
    frmLogin.classList.remove('hidden');
    frmLogin.reset();
    uidInput.value = '';
    if (message) showMsg(message);
  };

  // 🟣 Evento: enviar login
  frmLogin?.addEventListener('submit', async (e) => {
    e.preventDefault(); hideMsg(); btnLogin.disabled = true;
    try {
      const r = await fetch('/AgendaDigital/ajax/auth/login.php', {
        method: 'POST',
        body: new FormData(frmLogin)
      });
      const j = await r.json();
      
      if (j.ok && j.redirect) {
        location.href = j.redirect;
      } else if (j.need_2fa) {
        uidInput.value = j.uid;
        frmLogin.classList.add('hidden');
        frm2FA.classList.remove('hidden');
        showMsg(j.msg || 'Código enviado por correo electrónico', 'success');
      } else {
        showMsg(j.msg || 'No se pudo iniciar sesión');
      }

    } catch (err) {
      showMsg('Error de red. Intenta de nuevo.');
    }
    btnLogin.disabled = false;
  });

  // 🟣 Evento: verificar código 2FA
  frm2FA?.addEventListener('submit', async (e) => {
    e.preventDefault(); hideMsg(); btn2FA.disabled = true;
    try {
      const r = await fetch('/AgendaDigital/ajax/auth/verify_2fa.php', {
        method: 'POST',
        body: new FormData(frm2FA)
      });
      const j = await r.json();

      if (j.ok && j.redirect) {
        location.href = j.redirect;
      } else if (j.blocked) {
        backToLoginUI(j.msg || 'Tu cuenta ha sido bloqueada.');
        if (j.redirect) setTimeout(()=>location.href=j.redirect, 900);
      } else {
        showMsg(j.msg || 'Código inválido o expirado');
      }

    } catch {
      showMsg('Error de red. Intenta de nuevo.');
    }
    btn2FA.disabled = false;
  });

  // 🟣 Evento: reenviar código
  resend?.addEventListener('click', async (e) => {
    e.preventDefault(); hideMsg();
    try {
      const r = await fetch('/AgendaDigital/ajax/auth/login.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:new URLSearchParams({
          csrf: window.CSRF,
          resend:'1',
          uid: uidInput.value
        })
      });
      const j = await r.json();
      if (j.blocked) {
        backToLoginUI(j.msg || 'Tu cuenta ha sido bloqueada.');
        if (j.redirect) setTimeout(()=>location.href=j.redirect, 900);
        return;
      }
      if (j.need_2fa || j.ok) showMsg('Hemos reenviado el código por correo.', 'success');
      else showMsg(j.msg || 'No se pudo reenviar el código');
    } catch {
      showMsg('Error de red.');
    }
  });
})();
