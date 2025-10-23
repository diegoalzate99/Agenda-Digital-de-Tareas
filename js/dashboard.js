document.addEventListener('DOMContentLoaded', () => {
  const calendarEl = document.getElementById('calendar');
  const proxTitulo = document.getElementById('proximaTarea');
  const proxFecha = document.getElementById('proximaFecha');
  const pendientes = document.getElementById('tareasPendientes');
  const tareasSemana = document.getElementById('tareasSemanaCount');
  const tareasAlta = document.getElementById('tareasAlta');
  const modal = new bootstrap.Modal(document.getElementById('modalTarea'));
  const tareaTitulo = document.getElementById('tareaTitulo');
  const tareaDetalle = document.getElementById('tareaDetalle');
  const rangoSemana = document.getElementById('calendarRange');

  // ---- RESUMEN GENERAL ----
  fetch('/AgendaDigital/ajax/tareas/resumen.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ usuario_id: USER_ID })
  })
  .then(res => res.json())
  .then(data => {
    if (!data.ok) return;
    if (data.proxima) {
      proxTitulo.textContent = data.proxima.titulo || 'Sin título';
      const fecha = new Date(data.proxima.fecha);
      proxFecha.textContent = fecha.toLocaleDateString('es-ES', { day: '2-digit', month: 'short', year: 'numeric' });
    } else {
      proxTitulo.textContent = 'Sin tareas próximas';
      proxFecha.textContent = '';
    }
    pendientes.textContent = `${data.pendientes || 0} tareas`;
    tareasAlta.textContent = `${data.alta || 0} tareas`;
  });

  // ---- TAREAS SEMANALES ----
  fetch('/AgendaDigital/ajax/tareas/semana.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ usuario_id: USER_ID })
  })
  .then(res => res.json())
  .then(data => tareasSemana.textContent = `${data.length || 0} tareas`);

  // ---- FULLCALENDAR ----
  const calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'timeGridWeek',
    firstDay: 1,
    locale: 'es',
    nowIndicator: true,
    allDaySlot: false,
    slotMinTime: "07:00:00",
    slotMaxTime: "22:00:00",
    height: 'auto',
    expandRows: true,
    editable: false,
    headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
    buttonText: { today: 'Hoy' },
    dayHeaderFormat: { weekday: 'short', day: 'numeric' },
    slotLabelFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
    eventSources: [{
      url: '/AgendaDigital/ajax/tareas/listar.php',
      method: 'POST',
      extraParams: { usuario_id: USER_ID },
      failure: () => alert('Error al cargar tareas')
    }],
    eventDidMount(info) {
      info.el.style.borderRadius = '10px';
      info.el.style.border = 'none';
      info.el.style.padding = '6px 8px';
      info.el.style.fontWeight = '500';
      info.el.style.fontSize = '0.85rem';
      info.el.style.boxShadow = '0 2px 6px rgba(0,0,0,0.15)';
    },
    eventClick(info) {
      const inicio = new Date(info.event.start);
      const fin = info.event.end ? new Date(info.event.end) : null;
      const rango = fin
        ? `${inicio.toLocaleTimeString('es-CO', { hour: '2-digit', minute: '2-digit' })} - ${fin.toLocaleTimeString('es-CO', { hour: '2-digit', minute: '2-digit' })}`
        : `${inicio.toLocaleTimeString('es-CO', { hour: '2-digit', minute: '2-digit' })}`;

      tareaTitulo.textContent = info.event.title;
      tareaDetalle.innerHTML = `
        <p><b>Fecha:</b> ${inicio.toLocaleDateString('es-CO', { day: '2-digit', month: 'short', year: 'numeric' })}</p>
        <p><b>Hora:</b> ${rango}</p>
        <p><b>Descripción:</b> ${info.event.extendedProps.descripcion || 'Sin descripción'}</p>
        <p><b>Prioridad:</b> ${info.event.extendedProps.prioridad || 'Sin definir'}</p>
      `;
      modal.show();
    }
  });

  // ---- RANGO SEMANAL ----
  calendar.on('datesSet', (info) => {
    const inicio = new Date(info.start);
    const fin = new Date(info.end);
    const opciones = { day: '2-digit', month: 'short' };
    rangoSemana.textContent = `${inicio.toLocaleDateString('es-ES', opciones)} – ${fin.toLocaleDateString('es-ES', opciones)}`;
  });

  calendar.render();
});
