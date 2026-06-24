<form action="<?= BASE_URL ?>usuario/actualizarAvatar/<?= $usuario->getId() ?>" 
      method="post" enctype="multipart/form-data" 
      class="formulario-avatar-conteiner fondo-estilo-1" id="formAvatar">

    <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF() ?>">

    <div class="formulario-avatar">
        <img src="<?= htmlspecialchars($usuario->getAvatar() ?: '') ?>" 
             alt="Usuario" class="foto-form" id="preview-imagen" 
             style="<?= $usuario->getAvatar() ? '' : 'display:none;' ?>">

        <div id="preview-texto" class="foto-iniciales" 
             style="<?= $usuario->getAvatar() ? 'display:none;' : '' ?>;">
            <?= $usuario->getIniciales() ?>
        </div>

        <!-- Overlay -->
        <div class="avatar-overlay">
            <label for="inputAvatar" class="btn-upload"><i class="ri-camera-line"></i></label>
            <input type="file" id="inputAvatar" name="imagen" accept="image/*" hidden>
        </div>

        <!-- Error flotante -->
        <div id="error-imagen" class="error-mensaje"></div>

        <!-- Botón quitar imagen -->
        <?php if ($usuario->getAvatar()): ?>
        <button type="button" class="btn-remove-avatar" id="btnRemoveAvatar" title="Quitar imagen">
            <i class="ri-close-fill"></i>
        </button>
        <?php endif; ?>

        <!-- Botón guardar -->
        <button type="submit" class="btn-save-avatar" id="save-avatar" title="Guardar Imagen" style="display: none;">
            <i class="ri-image-add-line"></i>
        </button>
    </div>
</form>

<style>
.formulario-avatar-conteiner {
    display: flex;
    justify-content: center;
    height: 110px;
    width: 100%;
    position: relative;
    margin-bottom: 20px;
    box-shadow: var(--sombra-material);
    border-radius: var(--border-radio-card);
}

@media (max-width: 576px) {
    .formulario-avatar-conteiner {
        margin-bottom: 40px;
    }

    .formulario-avatar {
        width: 100px;
        height: 100px;
    }

    .formulario-avatar:hover {
        width: 120px;
        height: 120px;
    }
}

.formulario-avatar {
    position: relative;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    overflow: visible;
    margin-top: 20px;
    border: solid 5px #fff;
    transition: width .1s ease, height .1s ease, margin-top .1s ease;
}

.formulario-avatar:hover {
    margin-top: 0px;
    width: 140px;
    height: 140px;
    border: dashed 5px #fff;
}

.foto-form,
.foto-iniciales {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    background-color: var(--color-sidebar);
    color: var(--color-text);
    transition: var(--transition-fondo-texto);
    font-weight: bolder;
    font-family: var(--font-family-base);
}

.avatar-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity .3s ease;
    cursor: pointer;
    border-radius: 50%;
}

.formulario-avatar:hover .avatar-overlay {
    opacity: 1;
}

.btn-upload {
    color: #fff;
    font-size: 2rem;
    cursor: pointer;
}

.error-mensaje {
    position: absolute;
    top: 80%; /* 25% desde arriba de la imagen */
    left: 50%; /* centrado horizontal */
    transform: translate(-50%, -50%); /* ajusta centro exacto */
    background: var(--color-danger);
    color: #fff;
    padding: 6px 12px;
    border-radius: var(--border-radio-elements);
    font-size: 0.85rem;
    white-space: nowrap;
    display: none;
    font-family: var(--font-family-dashboard);
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
}


.btn-remove-avatar,.btn-save-avatar {
    display: flex;
    align-items: center;
    position: absolute;
    justify-content: center;
    background: var(--color-bw);
    color: var(--color-bw-inverted);
    border: none;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    font-size: var(--font-size-h3);
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
    z-index: 4;
    transition: var(--transition-fondo-texto);
}
.btn-save-avatar{
    bottom: -10px;
    right: -10px;
}
.btn-remove-avatar{
    top: -10px;
    right: -10px;
}

.btn-remove-avatar:hover, .btn-save-avatar:hover {
    background: var(--color-hover);
    color: var(--color-bw);
}

</style>

<script>
const inputAvatar = document.getElementById('inputAvatar');
const guardarAvatar = document.getElementById('save-avatar');
const imgPreview = document.getElementById('preview-imagen');
const previewTexto = document.getElementById('preview-texto');
const errorImagen = document.getElementById('error-imagen');
const btnRemove = document.getElementById('btnRemoveAvatar');

// Guardar el avatar original
const avatarOriginal = imgPreview.src;
let previewTextoOriginalDisplay = previewTexto ? previewTexto.style.display : null;

if (inputAvatar) {
    inputAvatar.addEventListener('change', () => {
        const archivo = inputAvatar.files[0];

        if (archivo) {
            const maxSize = 3 * 1024 * 1024; // 3MB
            const tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];

            if (archivo.size > maxSize) {
                errorImagen.innerHTML = `<i class="ri-error-warning-fill"></i> La imagen excede 3 MB.`;
                errorImagen.style.display = 'block';

                const reader = new FileReader();
                reader.onload = e => {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block';
                    if (previewTexto) previewTexto.style.display = 'none';

                    // Activar el botón volver al avatar anterior
                    btnRemove.title = "Volver al avatar anterior";
                    btnRemove.innerHTML = '<i class="ri-arrow-go-back-line"></i>';
                };
                reader.readAsDataURL(archivo);

                // ⚠️ Deshabilitar guardar, no se debe poder subir
                guardarAvatar.style.display = "none";

                // ⚠️ Aquí importante: NO limpies inputAvatar.value
                // porque si lo limpias, ya no podrás volver
                return;
            }

            if (!tiposPermitidos.includes(archivo.type)) {
                errorImagen.innerHTML = `<i class="ri-error-warning-fill"></i> Formato no permitido (JPG, PNG, WebP).`;
                errorImagen.style.display = 'block';
                inputAvatar.value = '';
                guardarAvatar.style.display = "none";
                return;
            }

            const reader = new FileReader();
            reader.onload = e => {
                imgPreview.src = e.target.result;
                imgPreview.style.display = 'block';
                if (previewTexto) previewTexto.style.display = 'none';

                // Cambiar botón quitar a “volver al avatar anterior”
                btnRemove.title = "Volver al avatar anterior";
                btnRemove.innerHTML = '<i class="ri-arrow-go-back-line"></i>';
            };
            reader.readAsDataURL(archivo);

            errorImagen.style.display = 'none';
            guardarAvatar.style.display = "flex";
        } else {
            // Si se quita el archivo, volver al estado original
            imgPreview.src = avatarOriginal;
            imgPreview.style.display = avatarOriginal ? 'block' : 'none';
            if (previewTexto) previewTexto.style.display = previewTextoOriginalDisplay;
            guardarAvatar.style.display = "none";

            btnRemove.title = "Quitar imagen";
            btnRemove.innerHTML = '<i class="ri-close-fill"></i>';
        }
    });
}

if (btnRemove && formAvatar) {
    btnRemove.addEventListener('click', () => {
        if (btnRemove.title === "Volver al avatar anterior") {
            // Restaurar avatar original
            imgPreview.src = avatarOriginal;
            imgPreview.style.display = avatarOriginal ? 'block' : 'none';
            if (previewTexto) previewTexto.style.display = previewTextoOriginalDisplay;

            inputAvatar.value = ''; // Limpiar selección
            guardarAvatar.style.display = "none";

            // 🔹 LIMPIAR mensaje de error
            errorImagen.innerHTML = '';
            errorImagen.style.display = 'none';

            // Restaurar botón a quitar
            btnRemove.title = "Quitar imagen";
            btnRemove.innerHTML = '<i class="ri-close-fill"></i>';
        } else {
            // Mostrar modal de confirmación
            mostrarModalConfirmacion({
                titulo: '¿Deseas quitar tu avatar?',
                mensaje: 'Esta acción eliminará tu avatar actual y no se puede deshacer.',
                tipo: 'info',
                action: formAvatar.action,  // la misma URL del formulario
                method: 'POST',
                camposExtra: {
                    quitar_imagen: 1
                }
            });
        }
    });
}


</script>
