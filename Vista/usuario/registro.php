<div class="container mt-5">
    <div class="row justify-content-center">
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
                            <input type="text" class="form-control form-control-lg bg-light" id="username" name="username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label text-muted">Crea una contraseña</label>
                            <input type="password" class="form-control form-control-lg bg-light" id="password" name="password" required>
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
