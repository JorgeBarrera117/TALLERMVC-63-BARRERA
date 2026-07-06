<div class="container flex-grow-1 d-flex flex-column justify-content-center my-4">
    <div class="row align-items-center justify-content-center w-100">
        <!-- Columna de la Imagen -->
        <div class="col-md-6 text-center d-none d-md-block">
            <img src="img/paises.png" alt="Sistema de Países" class="img-fluid" style="max-height: 450px; object-fit: contain;">
        </div>

        <!-- Columna de la Tarjeta -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h3 class="card-title text-center mb-4 fw-bold">Registro de Usuario</h3>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?action=procesar_registro">
                        <div class="mb-3">
                            <label for="username" class="form-label text-muted">Elige un nombre de usuario</label>
                            <input type="text" class="form-control bg-light" id="username" name="username" required autofocus>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cedula" class="form-label text-muted">Cédula</label>
                                <input type="text" class="form-control bg-light" id="cedula" name="cedula" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edad" class="form-label text-muted">Edad</label>
                                <input type="number" class="form-control bg-light" id="edad" name="edad" min="18" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="correo" class="form-label text-muted">Correo electrónico</label>
                            <input type="email" class="form-control bg-light" id="correo" name="correo" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label text-muted">Crea una contraseña</label>
                            <input type="password" class="form-control bg-light" id="password" name="password" required>
                        </div>
                        <div class="mb-4">
                            <label for="confirm_password" class="form-label text-muted">Confirma la contraseña</label>
                            <input type="password" class="form-control bg-light" id="confirm_password" name="confirm_password" required>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success btn-lg fw-bold">Registrarse</button>
                            <a href="index.php?action=login" class="btn btn-outline-secondary btn-lg">Ya tengo cuenta (Iniciar sesión)</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
