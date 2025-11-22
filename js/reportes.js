// ==========================================
// JAVASCRIPT PARA MÓDULO DE REPORTES
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
  console.log('✅ Módulo de Reportes cargado');

  // Inicializar funcionalidades
  inicializarValidaciones();
  inicializarAnimaciones();
  configurarFechasDefecto();
  configurarFormularios();
});

// ==========================================
// VALIDACIONES DE FORMULARIOS
// ==========================================

function inicializarValidaciones() {
  const forms = document.querySelectorAll('.reporte-form');

  forms.forEach(form => {
    form.addEventListener('submit', function(e) {
      const fechaInicio = this.querySelector('[name="fecha_inicio"]');
      const fechaFin = this.querySelector('[name="fecha_fin"]');

      // Validar que la fecha de inicio no sea mayor que la fecha fin
      if (fechaInicio && fechaFin) {
        const inicio = new Date(fechaInicio.value);
        const fin = new Date(fechaFin.value);

        if (inicio > fin) {
          e.preventDefault();
          mostrarMensaje('La fecha de inicio no puede ser mayor que la fecha fin', 'error');
          fechaInicio.focus();
          return false;
        }

        // Validar que el rango no sea mayor a 1 año
        const diffTime = Math.abs(fin - inicio);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        if (diffDays > 365) {
          e.preventDefault();
          mostrarMensaje('El rango de fechas no puede ser mayor a 1 año', 'warning');
          return false;
        }
      }

      // Mostrar indicador de carga
      mostrarIndicadorCarga(this);
    });
  });

  console.log('✓ Validaciones configuradas');
}

// ==========================================
// CONFIGURAR FECHAS POR DEFECTO
// ==========================================

function configurarFechasDefecto() {
  const hoy = new Date();
  const primerDiaMes = new Date(hoy.getFullYear(), hoy.getMonth(), 1);

  // Establecer límite máximo (hoy)
  const inputsFechaFin = document.querySelectorAll('[name="fecha_fin"]');
  inputsFechaFin.forEach(input => {
    input.max = formatearFecha(hoy);
  });

  console.log('✓ Fechas por defecto configuradas');
}

// ==========================================
// CONFIGURAR FORMULARIOS
// ==========================================

function configurarFormularios() {
  // Agregar tooltips informativos
  const labels = document.querySelectorAll('.form-group label');
  labels.forEach(label => {
    const input = label.parentElement.querySelector('input, select');
    if (input && input.required) {
      label.title = 'Campo obligatorio';
    }
  });

  // Cambio dinámico en los selects
  const selects = document.querySelectorAll('select');
  selects.forEach(select => {
    select.addEventListener('change', function() {
      this.style.color = this.value ? '#1f2937' : '#9ca3af';
    });
  });

  console.log('✓ Formularios configurados');
}

// ==========================================
// ANIMACIONES
// ==========================================

function inicializarAnimaciones() {
  // Observer para animaciones al hacer scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, {
    threshold: 0.1
  });

  const cards = document.querySelectorAll('.reporte-card');
  cards.forEach(card => {
    observer.observe(card);
  });

  console.log('✓ Animaciones inicializadas');
}

// ==========================================
// INDICADOR DE CARGA
// ==========================================

function mostrarIndicadorCarga(form) {
  const boton = form.querySelector('.btn-download');
  
  if (boton) {
    const textoOriginal = boton.innerHTML;
    boton.disabled = true;
    boton.style.opacity = '0.7';
    boton.style.cursor = 'not-allowed';
    boton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generando reporte...';

    // Simular carga (el archivo se genera en el backend)
    setTimeout(() => {
      boton.innerHTML = '<i class="fas fa-check"></i> ¡Reporte generado!';
      boton.style.background = 'linear-gradient(135deg, #10b981, #059669)';
      
      setTimeout(() => {
        boton.innerHTML = textoOriginal;
        boton.disabled = false;
        boton.style.opacity = '1';
        boton.style.cursor = 'pointer';
      }, 2000);
    }, 1000);
  }
}

// ==========================================
// MENSAJES DE NOTIFICACIÓN
// ==========================================

function mostrarMensaje(texto, tipo = 'info') {
  // Remover mensaje anterior si existe
  const mensajeAnterior = document.querySelector('.mensaje-notificacion');
  if (mensajeAnterior) {
    mensajeAnterior.remove();
  }

  // Configurar colores según tipo
  let colores = {
    info: { bg: '#3b82f6', border: '#2563eb' },
    success: { bg: '#10b981', border: '#059669' },
    warning: { bg: '#f59e0b', border: '#d97706' },
    error: { bg: '#ef4444', border: '#dc2626' }
  };

  const color = colores[tipo] || colores.info;

  // Crear mensaje
  const mensaje = document.createElement('div');
  mensaje.className = 'mensaje-notificacion';
  mensaje.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    background: ${color.bg};
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    z-index: 10000;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-weight: 600;
    border-left: 4px solid ${color.border};
    animation: slideInRight 0.4s ease-out, slideOutRight 0.4s ease-in 3.6s;
    max-width: 400px;
  `;

  // Icono según tipo
  let icono = {
    info: 'fa-info-circle',
    success: 'fa-check-circle',
    warning: 'fa-exclamation-triangle',
    error: 'fa-times-circle'
  };

  mensaje.innerHTML = `
    <i class="fas ${icono[tipo] || icono.info}" style="font-size: 1.2rem;"></i>
    <span>${texto}</span>
  `;

  document.body.appendChild(mensaje);

  // Agregar animaciones CSS
  if (!document.getElementById('notificaciones-style')) {
    const style = document.createElement('style');
    style.id = 'notificaciones-style';
    style.textContent = `
      @keyframes slideInRight {
        from {
          opacity: 0;
          transform: translateX(100px);
        }
        to {
          opacity: 1;
          transform: translateX(0);
        }
      }
      @keyframes slideOutRight {
        from {
          opacity: 1;
          transform: translateX(0);
        }
        to {
          opacity: 0;
          transform: translateX(100px);
        }
      }
    `;
    document.head.appendChild(style);
  }

  // Auto-remover después de 4 segundos
  setTimeout(() => {
    mensaje.remove();
  }, 4000);
}

// ==========================================
// UTILIDADES
// ==========================================

function formatearFecha(fecha) {
  const year = fecha.getFullYear();
  const month = String(fecha.getMonth() + 1).padStart(2, '0');
  const day = String(fecha.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
}

// ==========================================
// ATAJOS DE TECLADO
// ==========================================

document.addEventListener('keydown', function(e) {
  // Ctrl/Cmd + Enter para enviar el formulario enfocado
  if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
    const formularioActivo = document.activeElement.closest('form');
    if (formularioActivo && formularioActivo.classList.contains('reporte-form')) {
      e.preventDefault();
      formularioActivo.requestSubmit();
    }
  }

  // ESC para limpiar formulario enfocado
  if (e.key === 'Escape') {
    const formularioActivo = document.activeElement.closest('form');
    if (formularioActivo && formularioActivo.classList.contains('reporte-form')) {
      if (confirm('¿Deseas limpiar este formulario?')) {
        formularioActivo.reset();
        configurarFechasDefecto();
      }
    }
  }
});

// ==========================================
// PREVENIR ENVÍO MÚLTIPLE
// ==========================================

let formularioEnviando = false;

document.querySelectorAll('.reporte-form').forEach(form => {
  form.addEventListener('submit', function(e) {
    if (formularioEnviando) {
      e.preventDefault();
      return false;
    }
    formularioEnviando = true;

    // Resetear después de 3 segundos
    setTimeout(() => {
      formularioEnviando = false;
    }, 3000);
  });
});

// ==========================================
// EFECTO DE HOVER EN TARJETAS
// ==========================================

document.querySelectorAll('.reporte-card').forEach(card => {
  card.addEventListener('mouseenter', function() {
    const icon = this.querySelector('.card-icon i');
    if (icon) {
      icon.style.transform = 'scale(1.1) rotate(5deg)';
      icon.style.transition = 'transform 0.3s ease';
    }
  });

  card.addEventListener('mouseleave', function() {
    const icon = this.querySelector('.card-icon i');
    if (icon) {
      icon.style.transform = 'scale(1) rotate(0deg)';
    }
  });
});

console.log('🎉 Módulo de Reportes completamente funcional');
