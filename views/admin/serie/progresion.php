<?php 
    headerAdmin();
    partialBreadcrumb();
?>

<div class="contenedor-header">
    <h1 class="text-center">Progresi&oacute;n de la serie</h1>
    <p class="text-center">
        Marca los n&uacute;meros a medida que avances. Todo el progreso se guarda autom&aacute;ticamente en tu navegador.
    </p>
</div>

<div class="contenedor">
    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card card-serie-seguimiento">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Serie cargada</span>
                    <small class="text-muted">ID: <?= htmlspecialchars($serieId) ?></small>
                </div>
                <div class="card-body">
                    <p class="texto-serie-original d-none">
                        <?= nl2br(htmlspecialchars($serieOriginal)) ?>
                    </p>
                    <div
                        id="serie-data"
                        data-serie-id="<?= htmlspecialchars($serieId) ?>"
                        data-numeros='<?= json_encode($numeros, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>'
                        class="d-none"
                    ></div>

                    <div class="serie-actual-wrapper mt-3">
                        <button
                            type="button"
                            id="btn-anterior"
                            class="btn btn-outline-light btn-sm btn-serie-nav"
                            title="Anterior"
                        >
                            <i class="ri-arrow-left-s-line"></i>
                        </button>

                        <div class="serie-actual-info">
                            <span class="serie-actual-label text-muted">Número actual</span>
                            <div class="serie-actual-numero d-flex flex-column align-items-center">
                                <strong id="numero-actual-valor" style="font-size: 8rem;">0</strong>
                                <span id="numero-actual-posicion" class="serie-actual-posicion text-muted py-0"></span>
                            </div>
                        </div>

                        <button
                            type="button"
                            id="btn-siguiente"
                            class="btn btn-outline-light btn-sm btn-serie-nav"
                            title="Siguiente"
                        >
                            <i class="ri-arrow-right-s-line"></i>
                        </button>
                    </div>

                    <div class="serie-chips" id="serie-chips"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card card-serie-resumen">
                <div class="card-header">
                    Resumen del progreso
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-3">
                        <li class="d-flex justify-content-between">
                            <span>Total de n&uacute;meros:</span>
                            <strong id="total-numeros">0</strong>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>Revisados:</span>
                            <strong id="total-revisados">0</strong>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>Pendientes:</span>
                            <strong id="total-pendientes">0</strong>
                        </li>
                    </ul>

                    <div class="progress" style="height: 0.9rem; border-radius: var(--border-radio-elements); overflow: hidden;">
                        <div
                            id="barra-progreso"
                            class="progress-bar"
                            role="progressbar"
                            style="width: 0%; background: var(--color-primario);"
                            aria-valuenow="0"
                            aria-valuemin="0"
                            aria-valuemax="100"
                        ></div>
                    </div>

                    <p class="mt-2 mb-0 text-muted texto-pequeno" id="porcentaje-texto">0% completado</p>

                    <hr>

                    <button type="button" id="btn-reiniciar-secuencia" class="btn btn-sm btn-danger w-100 d-flex align-items-center justify-content-center gap-2 mt-2">
                        <i class="ri-refresh-line"></i>
                        <span>Reiniciar progreso</span>
                    </button>
                </div>
            </div>

            <div class="card card-serie-notas mt-3">
                <div class="card-header">
                    Notas r&aacute;pidas
                </div>
                <div class="card-body">
                    <textarea id="notas-serie" class="form-control" rows="4" placeholder="Escribe observaciones o patrones que encuentres..."></textarea>
                    <small class="text-muted d-block mt-1">Las notas tambi&eacute;n se guardan localmente.</small>
                </div>
            </div>
        </div>
    </div>
    
</div>

<script src="<?= BASE_URL ?>public/js/serie-seguimiento.js" defer></script>

<?php 
    menuFlotante();
    modalFlash($mensaje ?? null);
    footerAdmin(); 
?>
