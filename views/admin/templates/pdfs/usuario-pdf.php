<?php
/** @var Usuario[] $usuarios */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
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
        .texto-derecha {
            text-align: right;
        }
    </style>
</head>
<body>
    <h1>Lista de Usuarios</h1>
    <table>
        <thead>
            <tr>
                <th style="width: 40px;">ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>DNI</th>
                <th>Rol</th>
                <th style="width: 80px;">Estado</th>
                <th style="width: 80px;">Creado</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($usuarios)): ?>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td class="texto-centrado"><?= $u->getId() ?></td>
                    <td><?= htmlspecialchars($u->getNombre()) ?></td>
                    <td><?= htmlspecialchars($u->getApellido()) ?></td>
                    <td><?= htmlspecialchars($u->getCorreo()) ?></td>
                    <td><?= $u->getTelefono() ?: '—' ?></td>
                    <td><?= $u->getDni() ?: '—' ?></td>
                    <td><?= htmlspecialchars($u->getNombreRol()) ?></td>
                    <td class="texto-centrado">
                        <?php if ($u->getEstado()): ?>
                            <span class="estado-activo">Activo</span>
                        <?php else: ?>
                            <span class="estado-inactivo">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td class="texto-centrado"><?= FechaHelper::formatoCorto($u->getCreatedAt()) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" class="texto-centrado">No hay usuarios registrados.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
