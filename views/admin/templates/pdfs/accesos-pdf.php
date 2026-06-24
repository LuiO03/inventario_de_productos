<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        .center {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>Registro de Accesos</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Acción</th>
                <th>Éxito</th>
                <th>IP</th>
                <th>User Agent</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <?php

        require_once  __DIR__ . '/../../../helpers/UserAgentHelper.php';

        ?>
        <tbody>
            <?php if (!empty($accesos)): ?>
                <?php foreach ($accesos as $a): ?>
                    <?php
                    $uaData = UserAgentHelper::parse($a->getUserAgent());
                    $icon   = UserAgentHelper::getDeviceIcon($uaData['device']);
                    ?>
                    <tr>
                        <td class="center"><?= $a->getId() ?></td>
                        <td><?= $a->nombreUsuario ?? '---' ?></td>
                        <td><?= $a->getCorreo() ?? '---' ?></td>
                        <td><?= ucfirst($a->getAccion()) ?></td>
                        <td class="center"><?= $a->getExito() ? 'Sí' : 'No' ?></td>
                        <td><?= $a->getIp() ?? '---' ?></td>
                        <td>
                            <!-- aquí representamos el icono como texto, ya que en PDF no cargan los íconos externos -->
                            [<?= strtoupper($uaData['device'] ?? '??') ?>]
                            <?= $uaData['browser'] ?> <?= $uaData['version'] ?> - <?= $uaData['platform'] ?>
                        </td>
                        <td><?= FechaHelper::formatoCorto($a->getCreatedAt()) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="center">No hay accesos registrados.</td>
                </tr>
            <?php endif; ?>
        </tbody>

    </table>
</body>

</html>