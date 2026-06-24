<?php
/** @var Auditoria[] $auditorias */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Auditoría</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #666;
            padding: 5px;
            text-align: left;
        }
        th {
            background-color: #eee;
            text-align: center;
        }
        .texto-centrado {
            text-align: center;
        }
        .accion {
            font-weight: bold;
            color: #0056b3;
        }
        .descripcion {
            font-size: 10px;
            color: #555;
        }
    </style>
</head>
<body>
    <h1>Registro de Auditoría</h1>
    <table>
        <thead>
            <tr>
                <th style="width:35px;">ID</th>
                <th style="width:100px;">Usuario</th>
                <th style="width:90px;">Entidad</th>
                <th style="width:50px;">Registro</th>
                <th style="width:70px;">Acción</th>
                <th>Descripción</th>
                <th style="width:80px;">IP</th>
                <th style="width:90px;">Fecha</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($auditorias)): ?>
            <?php foreach ($auditorias as $a): ?>
                <tr>
                    <td class="texto-centrado"><?= $a->getId() ?></td>
                    <td><?= htmlspecialchars($a->nombreUsuario ?? 'Sistema') ?></td>
                    <td><?= htmlspecialchars($a->nombreEntidad ?? '---') ?></td>
                    <td class="texto-centrado"><?= $a->getRegistroId() ?? '---' ?></td>
                    <td class="accion texto-centrado"><?= ucfirst($a->getAccion()) ?></td>
                    <td class="descripcion"><?= $a->getDescripcion() ?? '---' ?></td>
                    <td class="texto-centrado"><?= $a->getIp() ?? '---' ?></td>
                    <td class="texto-centrado"><?= FechaHelper::formatoCorto($a->getCreatedAt()) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="texto-centrado">No hay registros de auditoría.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
