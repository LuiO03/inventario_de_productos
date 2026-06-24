<?php 
    headerAdmin();
    partialBreadcrumb();
?>

<div class="contenedor-header">
    <h1 class="text-center">Seguimiento de serie num&eacute;rica</h1>
    <p class="text-center">
        Ingresa una serie de n&uacute;meros separada por comas o espacios, o sube un archivo .txt.
        Luego podr&aacute;s hacer seguimiento interactivo de su progresi&oacute;n.
    </p>
</div>

<div class="contenedor">
    <form id="form-serie" action="<?= BASE_URL ?>serie/progresion" method="post" enctype="multipart/form-data" class="row justify-content-center g-3" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= generarTokenCSRF(); ?>">

        <div class="col-12 col-md-8">
            <label for="serie" class="form-label">Serie de n&uacute;meros</label>
            <textarea
                class="form-control"
                id="serie"
                name="serie"
                rows="4"
                placeholder="Ejemplo: 0,68,13,70,55,35,50,65,10,64,34"
            ></textarea>
            <small class="text-muted">
                Se aceptar&aacute;n solo valores num&eacute;ricos. Puedes separarlos por comas, espacios o saltos de l&iacute;nea.
            </small>
        </div>

        <div class="col-12 col-md-4">
            <label for="archivo" class="form-label">O subir archivo .txt</label>
            <input
                type="file"
                class="form-control"
                id="archivo"
                name="archivo"
                accept=".txt"
            >
            <small class="text-muted d-block mt-1">
                Si seleccionas un archivo, se usar&aacute; su contenido en lugar del textarea.
            </small>
        </div>

        <div class="col-12 d-flex flex-wrap justify-content-center gap-3 mt-3">
            <button type="submit" class="btn btn-sm btn-success d-flex align-items-center gap-2">
                <i class="ri-play-circle-line fs-5"></i>
                <span>Iniciar seguimiento</span>
            </button>

            <button type="button" id="btn-continuar-ultima-serie" class="btn btn-sm btn-info d-flex align-items-center gap-2 d-none">
                <i class="ri-history-line fs-5"></i>
                <span>Continuar última serie</span>
            </button>

            <button type="button" id="btn-nueva-serie" class="btn btn-sm btn-outline-light d-flex align-items-center gap-2 d-none">
                <i class="ri-refresh-line fs-5"></i>
                <span>Empezar nueva serie</span>
            </button>

            <a href="<?= BASE_URL ?>main" class="btn btn-sm btn-secondary d-flex align-items-center gap-2">
                <i class="ri-arrow-go-back-line fs-5"></i>
                <span>Volver al panel</span>
            </a>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const textarea = document.getElementById('serie');
    const archivoInput = document.getElementById('archivo');
    const form = document.getElementById('form-serie');
    const btnContinuar = document.getElementById('btn-continuar-ultima-serie');
    const btnNueva = document.getElementById('btn-nueva-serie');

    if (!textarea || !form) return;

    try {
        const ultimoTexto = localStorage.getItem('serie_last_text');
        const ultimaId = localStorage.getItem('serie_last_id');

        const hayUltimaSerie = ultimoTexto && ultimoTexto.trim().length > 0 && ultimaId;

        if (hayUltimaSerie && !textarea.value.trim()) {
            textarea.value = ultimoTexto;
        }

        if (hayUltimaSerie) {
            if (btnContinuar) btnContinuar.classList.remove('d-none');
            if (btnNueva) btnNueva.classList.remove('d-none');
        }

        if (btnContinuar && hayUltimaSerie) {
            btnContinuar.addEventListener('click', () => {
                if (!textarea.value.trim()) {
                    textarea.value = ultimoTexto;
                }
                form.submit();
            });
        }

        if (btnNueva) {
            btnNueva.addEventListener('click', () => {
                textarea.value = '';
                if (archivoInput) {
                    archivoInput.value = '';
                }

                // Limpiar solo la referencia de la última serie activa
                localStorage.removeItem('serie_last_text');
                localStorage.removeItem('serie_last_numeros');
                localStorage.removeItem('serie_last_id');

                if (btnContinuar) btnContinuar.classList.add('d-none');
                btnNueva.classList.add('d-none');
            });
        }
    } catch (e) {
        console.warn('No se pudo restaurar la última serie desde localStorage', e);
    }
});
</script>

<?php 
        menuFlotante();
        modalFlash($mensaje ?? null);
        footerAdmin(); 
?>
