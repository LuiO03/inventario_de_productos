<?php
$entidad = getEntidadDinamica();
$entidadKey = strtolower($entidad['titulo']);
?>

<nav aria-label="breadcrumb" class="breadcrumb-container">
    <ol class="breadcrumb">
        <li class="breadcrumb-opcion">
            <a href="<?= BASE_URL ?>">
                <i class="ri-home-heart-fill"></i> Inicio
            </a>
        </li>
        <li class="breadcrumb-opcion">
            <i class="ri-arrow-right-s-line separator"></i>
            <?php if ($entidad['titulo'] === 'Usuario' && $entidad['metodo'] === 'perfil'): ?>
                <a>
                    <i class="<?= $entidad['icono'] ?>"></i> Mi Perfil
                </a>
            <?php else: ?>
                <?php if ($entidad['metodo'] === 'index'): ?>
                    <a class="text-muted">
                        <i class="<?= $entidad['icono'] ?>"></i> <?= $entidad['titulo'] ?>
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL . $entidad['controlador'] ?>">
                        <i class="<?= $entidad['icono'] ?>"></i> <?= $entidad['titulo'] ?>
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </li>
        <li class="breadcrumb-opcion">
            <div class="active">
                <?php if ($entidad['metodo'] === 'create'): ?>
                    <i class="ri-arrow-right-s-line separator"></i>
                    <i class="ri-add-box-fill"></i> Crear
                <?php elseif ($entidad['metodo'] === 'edit'): ?>
                    <i class="ri-arrow-right-s-line separator"></i>
                    <i class="ri-edit-circle-fill"></i> Editar
                <?php elseif ($entidad['metodo'] === 'arbol'): ?>
                    <i class="ri-arrow-right-s-line separator"></i>
                    <i class="ri-tree-fill"></i> Arbol
                <?php elseif ($entidad['metodo'] === 'permisos'): ?>
                    <i class="ri-arrow-right-s-line separator"></i>
                    <i class="ri-key-fill"></i> Permisos
                <?php elseif ($entidad['metodo'] === 'progresion'): ?>
                    <i class="ri-arrow-right-s-line separator"></i>
                    <i class="ri-focus-2-fill"></i> Progresi&oacute;n
                <?php endif; ?>
            </div>
        </li>
    </ol>

    <div class="breadcrumb-botones">
        <?php if ($entidad['metodo'] === 'index' || $entidad['metodo'] === 'arbol'): ?>
            <div class="breadcrumb-botones boton-breadcrumb">
                <?php if (PermisoHelper::tienePermiso($entidadKey, 'exportar')): ?>
                    <div class="dropdown-export">
                        <button class="boton bg-danger boton-export" id="exportarTodoBtn" title="Exportar">
                            <span class="boton-icon"><i class="ri-file-download-fill"></i></span>
                            <span class="boton-text">Exportar Todo</span>
                        </button>
                        <div class="dropdown-content">
                            <a href="<?= BASE_URL . $entidad['titulo'] ?>/exportarExcel" class="w-100 boton btn-excel">
                                <span class="boton-icon"><i class="ri-file-excel-2-fill"></i></span>
                                <span class="boton-text">Excel</span>
                            </a>
                            <a href="<?= BASE_URL . $entidad['titulo'] ?>/exportarPdf" class="w-100 boton btn-pdf" target="_blank">
                                <span class="boton-icon"><i class="ri-file-pdf-2-fill"></i></span>
                                <span class="boton-text">PDF</span>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (PermisoHelper::tienePermiso($entidadKey, 'crear')): ?>
                    <a href="<?= BASE_URL . $entidad['controlador'] ?>/create"
                        title="Agregar <?= $entidad['titulo'] ?>"
                        class="boton btn-primary boton-breadcrumb">
                        <span class="boton-icon"><i class="ri-add-circle-fill"></i></span>
                        <span class="boton-text">Agregar <?= $entidad['titulo'] ?> </span>
                    </a>
                <?php endif; ?>
            </div>

        <?php elseif ($entidad['metodo'] === 'create' || $entidad['metodo'] === 'edit' || $entidad['metodo'] === 'permisos' || $entidad['metodo'] === 'progresion'): ?>
            <a href="<?= BASE_URL . $entidad['controlador'] ?>"
                title="Volver a la lista de <?= $entidad['titulo'] ?>"
                class="boton btn-secondary boton-breadcrumb">
                <span class="boton-icon"><i class="ri-arrow-left-s-line"></i></span>
                <span class="boton-text">Volver Atrás</span>
            </a>
        <?php endif; ?>
    </div>
</nav>

<style>
    .dropdown-export {
        position: relative;
        display: inline-block;
    }

    .dropdown-export .dropdown-content {
        display: none;
        position: absolute;
        background-color: var(--color-sidebar);
        width: 100%;
        box-shadow: var(--sombra-material);
        z-index: 1;
        border-radius: 6px;
        overflow: hidden;
        top: 120%;
        right: 0px;
    }

    .dropdown-export.show .dropdown-content {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 10px;
        animation: slideUp 0.2s ease-out;
    }
</style>
<script>
    const exportarBtn = document.getElementById("exportarTodoBtn");
    if (exportarBtn) {
        exportarBtn.addEventListener("click", function(e) {
            e.stopPropagation(); // evita que cierre de inmediato por el listener global
            this.parentElement.classList.toggle("show");
        });
    }

    // Cerrar si se hace clic fuera
    document.addEventListener("click", function(e) {
        const dropdown = document.querySelector(".dropdown-export");
        if (dropdown && !dropdown.contains(e.target)) {
            dropdown.classList.remove("show");
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.toggle-estado').forEach(input => {
            input.addEventListener('change', function() {

                const id = this.dataset.id;
                const nuevoEstado = this.checked ? 1 : 0;
                const entidadTitulo = "<?= $entidad['titulo'] ?>";
                fetch(`<?= BASE_URL ?>${entidadTitulo}/toggleEstado/${id}`, {

                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            estado: nuevoEstado
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            alert('Error al actualizar el estado');
                            this.checked = !nuevoEstado;
                        } else {
                            const fila = $(this).closest('tr');
                            const nuevaEtiqueta = nuevoEstado ? 'Visible' : 'Oculto';

                            // Actualiza el DOM visible
                            const spanTexto = fila.find('.estado-texto');
                            if (spanTexto.length) {
                                spanTexto.text(nuevaEtiqueta);
                            }

                            // 🔁 Ahora actualiza también la celda en el modelo de DataTables
                            const indiceColumna = tabla.column('.column-estado-th').index(); // usa clase para encontrar la columna de estado
                            tabla.cell(fila, indiceColumna).data(`
                            <span class="estado-texto d-print-inline">${nuevaEtiqueta}</span>
                            <label class="switch-tabla">
                                <input type="checkbox" class="toggle-estado" data-id="${id}" ${nuevoEstado ? 'checked' : ''} name="estado">
                                <span class="slider"></span>
                            </label>
                        `).draw(false);

                            // Reasignar el listener al nuevo switch renderizado por DataTables
                            fila.find('.toggle-estado').on('change', arguments.callee);
                        }
                    })

                    .catch(err => {
                        console.error('Error:', err);
                        alert('Error al actualizar el estado');
                        this.checked = !nuevoEstado;
                    });
            });
        });
    });
</script>