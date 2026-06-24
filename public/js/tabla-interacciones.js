document.addEventListener('DOMContentLoaded', function () {
    const checkAll = document.getElementById('checkAll');
    const checkboxes = document.querySelectorAll('.check-row');
    const checkboxColumnClass = 'column-check-td';
    let modoSeleccion = false; // estado global solo para móvil
    let longPressTimeout = null;

    function actualizarCantidadSeleccionados() {
        const seleccionados = document.querySelectorAll('.check-row:checked');
        const pdfSeleccion = document.querySelector('.pdf-seleccion');
        const excelSeleccion = document.querySelector('.excel-seleccion');
        const eliminarSeleccion = document.querySelector('.eliminar-seleccion');
        const cancelarSeleccion = document.querySelector('.cancelar-seleccion');
        const btnEliminar = document.querySelector('.eliminar-seleccion .export-numb');
        const btnPdf = document.querySelector('#formExportarPdf .export-numb');
        const btnExcel = document.querySelector('#formExportarExcel .export-numb');

        document.querySelectorAll('tbody tr').forEach(fila => {
            const checkbox = fila.querySelector('.check-row');
            fila.classList.toggle('fila-seleccionada', checkbox && checkbox.checked);
        });

        if (seleccionados.length > 0) {
            if (pdfSeleccion) {
                pdfSeleccion.classList.add('visible');
                if (btnPdf) btnPdf.textContent = `(${seleccionados.length})`;
            }
            if (excelSeleccion) {
                excelSeleccion.classList.add('visible');
                if (btnExcel) btnExcel.textContent = `(${seleccionados.length})`;
            }
            if (eliminarSeleccion) {
                eliminarSeleccion.classList.add('visible');
                if (btnEliminar) btnEliminar.textContent = `(${seleccionados.length})`;
            }
            if (cancelarSeleccion) cancelarSeleccion.classList.add('visible');
        } else {
            if (pdfSeleccion) {
                pdfSeleccion.classList.remove('visible');
                if (btnPdf) btnPdf.textContent = `PDF`;
            }
            if (excelSeleccion) {
                excelSeleccion.classList.remove('visible');
                if (btnExcel) btnExcel.textContent = `Excel`;
            }
            if (eliminarSeleccion) {
                eliminarSeleccion.classList.remove('visible');
                if (btnEliminar) btnEliminar.textContent = `Eliminar`;
            }
            if (cancelarSeleccion) cancelarSeleccion.classList.remove('visible');
            modoSeleccion = false;
        }
    }

    // ========= Cancelar seleccion =========
    const btnCancelar = document.getElementById('btnCancelarSeleccion');
    if (btnCancelar) {
        btnCancelar.addEventListener('click', function () {
            document.querySelectorAll('.check-row').forEach(chk => chk.checked = false);
            if (checkAll) checkAll.checked = false;
            document.querySelectorAll('tr').forEach(row => row.classList.remove('fila-seleccionada'));
            actualizarCantidadSeleccionados();
            modoSeleccion = false;
        });
    }

    // ========= Selección múltiple con mouse =========
    let isMouseDown = false;
    let toggleState = false;
    let gestureTimeout = null;
    let startIndex = null;
    let endIndex = null;

    const iniciarSeleccionMultiple = (checkbox, index) => {
        isMouseDown = true;
        toggleState = !checkbox.checked;
        startIndex = index;
        endIndex = index;
        actualizarSeleccionMultiple();
    };

    const actualizarSeleccionMultiple = () => {
        const min = Math.min(startIndex, endIndex);
        const max = Math.max(startIndex, endIndex);

        checkboxes.forEach((chk, i) => {
            if (i >= min && i <= max) {
                chk.checked = toggleState;
                chk.dispatchEvent(new Event('change'));
            }
        });
    };

    document.querySelectorAll('td.column-check-td').forEach((td, index) => {
        td.setAttribute('data-index', index);
    });

    document.addEventListener('mousedown', function (e) {
        const td = e.target.closest('td');
        const checkbox = td?.querySelector('input[type="checkbox"]');

        if (td?.classList.contains(checkboxColumnClass) && checkbox) {
            const index = parseInt(td.getAttribute('data-index'));
            gestureTimeout = setTimeout(() => {
                iniciarSeleccionMultiple(checkbox, index);
            }, 500);
            e.preventDefault();
        }
    });

    document.addEventListener('mouseup', () => {
        clearTimeout(gestureTimeout);
        isMouseDown = false;
    });

    document.addEventListener('mouseover', function (e) {
        if (!isMouseDown) return;
        const td = e.target.closest('td');
        if (!td?.classList.contains(checkboxColumnClass)) return;

        const index = parseInt(td.getAttribute('data-index'));
        if (!isNaN(index)) {
            endIndex = index;
            actualizarSeleccionMultiple();
        }
    });

    // ========= Gesto touch (móvil) =========
    if ('ontouchstart' in window) {
        document.querySelectorAll('tbody tr').forEach(fila => {
            const checkbox = fila.querySelector('.check-row');
            if (!checkbox) return;

            fila.addEventListener('touchstart', () => {
                if (modoSeleccion) return;
                longPressTimeout = setTimeout(() => {
                    checkbox.checked = true;
                    checkbox.dispatchEvent(new Event('change'));
                    modoSeleccion = true;
                }, 800);
            }, { passive: true });

            fila.addEventListener('touchend', () => clearTimeout(longPressTimeout));
            fila.addEventListener('touchcancel', () => clearTimeout(longPressTimeout));

            fila.addEventListener('click', (e) => {
                if (!modoSeleccion) return;
                if (e.target.closest('button, a, input, label')) return;
                checkbox.checked = !checkbox.checked;
                checkbox.dispatchEvent(new Event('change'));
            });
        });
    }

    // ========= CheckAll =========
    if (checkAll) {
        checkAll.addEventListener('change', function () {
            const isChecked = this.checked;
            checkboxes.forEach(chk => chk.checked = isChecked);
            actualizarCantidadSeleccionados();
        });
    }

    // ========= Cambio individual =========
    checkboxes.forEach(chk => {
        chk.addEventListener('change', actualizarCantidadSeleccionados);
    });

    // ========= Click en celda =========
    document.querySelectorAll('td.column-check-td').forEach(td => {
        td.addEventListener('click', function (e) {
            if (e.target.tagName.toLowerCase() === 'input') return;
            const checkbox = this.querySelector('input[type="checkbox"]');
            if (checkbox) {
                checkbox.checked = !checkbox.checked;
                checkbox.dispatchEvent(new Event('change'));
            }
        });
    });

    actualizarCantidadSeleccionados();
});

// ========= Preparar envío de formularios =========
function prepararEnvio(formId, inputId) {
    const form = document.getElementById(formId);
    const input = document.getElementById(inputId);

    if (!form || !input) return; // seguridad

    form.addEventListener('submit', function () {
        const seleccionados = Array.from(document.querySelectorAll('.check-row:checked'))
                                .map(chk => chk.value);
        input.value = seleccionados.join(',');
    });
}

// Para formularios que sí existen
prepararEnvio('formExportarPdf', 'idsSeleccionadosPdf');
prepararEnvio('formExportarExcel', 'idsSeleccionadosExcel');
prepararEnvio('formExportarPdfMovil', 'idsSeleccionadosPdfMovil');
prepararEnvio('formExportarExcelMovil', 'idsSeleccionadosExcelMovil');

// ========= Alternativa más genérica =========
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".formExportar").forEach((form) => {
        const inputId = form.dataset.target;
        const input = document.getElementById(inputId);
        if (!input) return;

        form.addEventListener("submit", function () {
            const seleccionados = Array.from(document.querySelectorAll(".check-row:checked"))
                                    .map((chk) => chk.value);
            input.value = seleccionados.join(",");
        });
    });
});

// ========= Menú móvil =========
document.addEventListener("DOMContentLoaded", () => {
    const menus = document.querySelectorAll(".menu-opciones-movil");

    menus.forEach(menu => {
        const btnMenu = menu.querySelector(".btn-menu");
        const lista = menu.querySelector(".menu-lista");

        if (!btnMenu || !lista) return;

        btnMenu.addEventListener("click", (e) => {
            e.stopPropagation();
            document.querySelectorAll(".menu-lista").forEach(m => {
                m.style.display = "none";
            });
            lista.style.display = "flex";
        });
    });

    document.addEventListener("click", () => {
        document.querySelectorAll(".menu-lista").forEach(m => {
            m.style.display = "none";
        });
    });
});
