<?php
headerAdmin();
partialBreadcrumb();
?>

<div class="contenedor-header">
    <h1>#<?= htmlspecialchars($post->getId()) ?> - <?= htmlspecialchars($post->getTitulo()) ?></h1>
    <p>Editar <strong>Post</strong></p>
</div>

<form action="<?= BASE_URL ?>post/update/<?= urlencode($post->getSlug()) ?>" 
      method="post" enctype="multipart/form-data" 
      class="formulario" autocomplete="off">
      
    <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">
    <input type="hidden" name="id" value="<?= htmlspecialchars($post->getId()) ?>">

    <div class="formulario-contenido">
        <div class="formulario-columna-nowrap">
            <?php alertValidate(); ?>
            <small class="form-aviso">
                Los campos con asterisco (<span class="text-primario"><i class="ri-asterisk"></i></span>) son obligatorios.
            </small>

            <!-- Imagen principal -->
            <div class="input-group-nowrap">
                <label class="form-label">Portada del post</label>
                <div class="contenedor-upload">
                    <div class="upload-header" id="preview-container">
                        <?php if ($post->getImagen()) : ?>
                            <img id="preview-imagen" src="<?= BASE_URL . 'public/images/posts/' . $post->getImagen() ?>" 
                                 alt="Vista previa de la imagen" draggable="false" style="display: block;">
                            <span class="info-imagen" id="nombre-archivo" 
                                  title="<?= htmlspecialchars($post->getImagen()) ?>">
                                <?= htmlspecialchars($post->getImagen()) ?>
                            </span>
                            <i class="ri-image-add-line upload-icon" id="upload-icon" style="display: none;"></i>
                            <p id="preview-texto" style="display: none;">
                                <strong>Arrastra tu imagen aquí</strong><br>
                                o selecciónala desde tu dispositivo.
                            </p>
                        <?php else : ?>
                            <img id="preview-imagen" src="" alt="Vista previa vacía" draggable="false" style="display: none;">
                            <i class="ri-file-close-line upload-icon text-muted" id="upload-icon" style="display: block;"></i>
                            <p id="preview-texto" style="display: block;">
                                <strong>Imagen no encontrada</strong> <br>
                                La imagen registrada ya no existe en el servidor. <br>
                                <span>Por favor, sube una nueva para continuar.</span>
                            </p>
                        <?php endif; ?>
                    </div>
                    <small id="error-imagen" class="error-text"></small>
                    <div class="upload-footer">
                        <label for="imagen" class="btn-image boton-subir-imagen" title="Subir nueva imagen">
                            <i class="ri-upload-cloud-2-fill"></i> <span>Subir imagen</span>
                        </label>
                            <button type="button" id="btn-quitar-imagen" 
                                    class="btn-image boton-quitar-imagen" 
                                    title="Quitar imagen actual">
                                <i class="ri-delete-bin-2-fill"></i> <span>Quitar imagen</span>
                            </button>
                        <input type="hidden" name="quitar_imagen" id="quitar-imagen" value="0">
                        <input type="file" name="imagen" id="imagen" accept="image/*">
                    </div>
                </div>
            </div>

            <div class="input-group-group">
                <!-- Título -->
                <div class="input-group">
                    <label for="titulo" class="form-label">
                        Título del post<small class="text-primario"><i class="ri-asterisk"></i></small>
                    </label>
                    <div class="input-contenedor">
                        <i class="ri-file-text-line input-icono" id="input-icono-titulo"></i>
                        <input type="text" id="titulo" name="titulo" required
                               placeholder="Ingrese el título del post"
                               value="<?= htmlspecialchars($post->getTitulo()) ?>">
                        <i id="input-estado-titulo" class="input-estado"></i>
                    </div>
                    <small id="error-titulo" class="error-text"></small>
                </div>

                <!-- Estado -->
                <div class="input-group">
                    <label for="estado" class="form-label">
                        Estado del post<small class="text-primario"><i class="ri-asterisk"></i></small>
                    </label>
                    <div class="input-contenedor">
                        <i class="ri-focus-2-line input-icono" id="input-icono-estado"></i>
                        <select id="estado" name="estado" class="form-select" required>
                            <option value="">Seleccione un estado</option>
                            <option value="borrador" <?= $post->getEstado() === 'borrador' ? 'selected' : '' ?>>Borrador</option>
                            <option value="pendiente" <?= $post->getEstado() === 'pendiente' ? 'selected' : '' ?>>Enviar para Revisión</option>
                        </select>
                        <i id="input-estado-estado" class="input-estado select"></i>
                    </div>
                    <small id="error-estado" class="error-text"></small>
                </div>
            </div>

            <!-- Contenido -->
            <div class="input-group-nowrap">
                <label for="contenido" class="form-label">
                    Contenido del post<small class="text-primario"><i class="ri-asterisk"></i></small>
                </label>
                <div class="input-contenedor">
                    <i class="ri-file-text-line input-icono d-none" id="input-icono-contenido"></i>
                    <textarea id="contenido" name="contenido" rows="3" 
                              placeholder="Ingrese el contenido del post"><?= htmlspecialchars($post->getContenido()) ?></textarea>
                    <i id="input-estado-contenido" class="input-estado"></i>
                </div>
                <small id="error-contenido" class="error-text"></small>
            </div>

            <!-- Galería -->
            <div class="input-group-nowrap">
                <label for="imagenes" class="form-label">Galería (múltiples imágenes)</label>
                <div id="preview-galeria" class="preview-galeria">
                    <?php if (!empty($galeria)) : ?>
                        <?php foreach ($galeria as $img) : ?>
                            <?php 
                                $ruta = 'public/images/posts/' . $img['ruta'];
                                $src  = BASE_URL . $ruta;
                                $filePath = dirname(__DIR__, 3) . '/' . $ruta;
                            ?>
                            <div class="imagen-miniatura">
                                <?php if (file_exists($filePath)) : ?>
                                    <img src="<?= $src ?>" alt="<?= $img['ruta'] ?>" class="imagen-visoreable" data-lg-group="post-galeria" draggable="false">
                                <?php else : ?>
                                    <div class="placeholder-imagen">
                                        <i class="ri-image-add-line"></i>
                                        <p>Imagen no disponible</p>
                                    </div>
                                <?php endif; ?>
                                <button type="button" class="btn-quitar-galeria" data-id="<?= $img['id'] ?>" title="Quitar esta imagen">
                                    <i class="ri-close-circle-fill"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <div class="imagen-miniatura boton-agregar-galeria" id="btnAgregarImagen" title="Agregar imágenes">
                        <i class="ri-gallery-line"></i>
                    </div>
                </div>
                <input type="file" id="imagenes" name="imagenes[]" accept="image/*" multiple 
                       style="display: none;"
                       data-max-imagenes="5" data-max-size="3" data-requerido="false">
                <input type="hidden" name="quitar_galeria[]" id="inputQuitarGaleria">

                <small id="error-galeria" class="error-text"></small>
            </div>
        </div>
    </div>

    <div class="formulario-acciones edit">
        <a href="<?= BASE_URL ?>post/" class="boton-form boton-volver">
            <i class="ri-arrow-left-circle-fill"></i> Volver
        </a>
        <button type="submit" class="boton-form boton-actualizar">
            <i class="ri-loop-left-line"></i> Actualizar Post
        </button>
    </div>
</form>
<script>
    document.querySelectorAll('.btn-quitar-galeria').forEach(btn => {
        btn.addEventListener('click', e => {
            const id = btn.dataset.id;
            if (!id) return;

            // crear input hidden dinámico
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'quitar_galeria[]';
            input.value = id;

            document.querySelector('form.formulario').appendChild(input);

            // quitar la miniatura del preview
            btn.closest('.imagen-miniatura').remove();
        });
    });
</script>
<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
ClassicEditor
    .create(document.querySelector('#contenido'), {
        toolbar: [
            'undo','redo','|','bold','italic','underline','strikethrough','highlight','|',
            'fontSize','fontFamily','fontColor','fontBackgroundColor','|',
            'numberedList','bulletedList','outdent','indent','|',
            'link','blockQuote','insertTable','horizontalLine','|',
            'uploadImage','mediaEmbed','|','codeBlock','resizeImage',
            'imageStyle:inline','imageStyle:block','imageStyle:side'
        ],
        ckfinder: { uploadUrl: '<?= BASE_URL ?>upload/ckeditor' },
        image: {
            toolbar: [
                'imageStyle:inline','imageStyle:block','imageStyle:side',
                '|','imageTextAlternative','|','resizeImage'
            ],
            resizeUnit: '%',
            resizeOptions: [
                { name: 'resizeImage:original', label: 'Tamaño original', value: null },
                { name: 'resizeImage:25', label: '25%', value: '25' },
                { name: 'resizeImage:50', label: '50%', value: '50' },
                { name: 'resizeImage:75', label: '75%', value: '75' }
            ]
        },
        table: {
            contentToolbar: [
                'tableColumn','tableRow','mergeTableCells','tableProperties','tableCellProperties'
            ]
        },
        mediaEmbed: { previewsInData: true },
        fontSize: { options: [ 'tiny', 'small', 'default', 'big', 'huge' ] },
        fontFamily: {
            options: [ 'default','Arial, Helvetica, sans-serif','Courier New, Courier, monospace','Georgia, serif','Lucida Sans Unicode, Lucida Grande, sans-serif' ]
        }
    })
    .then(editor => { window.editorContenido = editor; })
    .catch(error => { console.error(error); });
</script>

<script type="module">
    import { initGaleria, validarCampo, validarFormulario, validarImagen } 
        from '<?= BASE_URL ?>public/js/validaciones-generales.js';

    const galeria = initGaleria({ btnId: 'btnAgregarImagen', inputId: 'imagenes', previewId: 'preview-galeria' });

    const campos = [
        { id: 'titulo', iconoId: 'input-icono-titulo', estadoId: 'input-estado-titulo', errorId: 'error-titulo', label: 'Título', min: 10, max: 255, requerido: true },
        { id: 'contenido', iconoId: 'input-icono-contenido', estadoId: 'input-estado-contenido', errorId: 'error-contenido', label: 'Contenido', min: 10, max: 10000, requerido: true },
        { id: 'estado', iconoId: 'input-icono-estado', estadoId: 'input-estado-estado', errorId: 'error-estado', label: 'Estado', esSelect: true, requerido: true }
    ];

    campos.forEach(validarCampo);
    validarFormulario({ formSelector: '.formulario', campos, imagen: { requerido: false } });
</script>

<?php
modalFlash($mensaje);
footerAdmin();
?>
