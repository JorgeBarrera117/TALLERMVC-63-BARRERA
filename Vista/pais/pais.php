<div class="container mt-5">
<!-- formulario para gestionar paises -->
<form id="formulario" method="POST" action="index.php?action=actualizar" class="card shadow-sm mb-5">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="card-title mb-0" id="form-titulo">Gestión de Países</h3>
        </div>
        <div class="mb-3">
            <label for="codigo" class="form-label">Código (3 letras max)</label>
            <input type="text" id="codigo" name="codigo" class="form-control" maxlength="3" required readonly>
        </div>
        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" id="nombre" name="nombre" class="form-control" required>
        </div>
        <div class="mb-4">
            <label for="continente" class="form-label">Continente</label>
            <input type="text" id="continente" name="continente" class="form-control" required>
        </div>
        <div class="d-flex gap-2 justify-content-end mt-4 pt-3 border-top">
            <button type="button" class="btn btn-secondary" onclick="prepararNuevo()">Agregar</button>
            <button type="submit" id="btn-agregar" class="btn btn-success" style="display: none;" formaction="index.php?action=agregar">Guardar Nuevo</button>
            <button type="submit" id="btn-actualizar" class="btn btn-primary">Actualizar</button>
            <button type="submit" id="btn-eliminar" class="btn btn-danger" formaction="index.php?action=eliminar" onclick="return confirm('¿Estás seguro de que deseas eliminar este país?');">Eliminar</button>
        </div>
    </div>
</form>

<!-- tabla para mostrar los paises -->
 <h3 class="mb-4">Listado de Países</h3>
 <table class="table table-bordered table-hover">
     <thead class="table-dark">
         <tr>
             <th>Código</th>
             <th>Nombre</th>
             <th>Continente</th>
             <th>Acciones</th>
         </tr>
     </thead>
     <tbody id="tabla-paises">
        <?php foreach ($paises as $pais): ?>
            <tr>
                <td><?php echo htmlspecialchars($pais['code']); ?></td>
                <td><?php echo htmlspecialchars($pais['name']); ?></td>
                <td><?php echo htmlspecialchars($pais['continent']); ?></td>
                <td>
                    <button class="btn btn-sm btn-primary" type="button" onclick="seleccionarDatos(this)">Seleccionar</button>
                </td>
            </tr>
        <?php endforeach; ?>
     </tbody>
 </table>
</div>