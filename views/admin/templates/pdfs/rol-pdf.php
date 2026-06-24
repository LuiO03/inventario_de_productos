<?php
/** @var Rol[] $roles */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Roles</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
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
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #eee;
            text-align: center;
        }
        .estado-activo {
            color: green;
            font-weight: bold;
        }
        .estado-inactivo {
            color: red;
            font-weight: bold;
        }
        .texto-centrado {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Lista de Roles</h1>
    <table>
        <thead>
            <tr>
                <th style="width: 40px;">ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th style="width: 80px;">Estado</th>
                <th style="width: 80px;">Creado</th>
                <th style="width: 80px;">Actualizado</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($roles)): ?>
            <?php foreach ($roles as $r): ?>
                <tr>
                    <td class="texto-centrado"><?= $r->getId() ?></td>
                    <td><?= htmlspecialchars($r->getNombre()) ?></td>
                    <td><?= $r->getDescripcion() ?: '—' ?></td>
                    <td class="texto-centrado">
                        <?php if ($r->getEstado()): ?>
                            <span class="estado-activo">Activo</span>
                        <?php else: ?>
                            <span class="estado-inactivo">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td class="texto-centrado"><?= FechaHelper::formatoCorto($r->getCreatedAt()) ?></td>
                    <td class="texto-centrado"><?= FechaHelper::formatoCorto($r->getUpdatedAt()) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="texto-centrado">No hay roles registrados.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
