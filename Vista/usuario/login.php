<div class="container flex-grow-1 d-flex flex-column justify-content-center">
    <div class="row align-items-center justify-content-center w-100">
        <!-- Columna de la Imagen -->
        <div class="col-md-6 text-center d-none d-md-block">
            <img src="img/paises.png" alt="Sistema de Países" class="img-fluid" style="max-height: 450px; object-fit: contain;">
        </div>
        
        <!-- Columna de la Tarjeta -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-5">
                    <h3 class="card-title text-center mb-4 fw-bold">Iniciar Sesión</h3>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>

                    <form method="POST" action="index.php?action=procesar_login">
                        <div class="mb-3">
                            <label for="username" class="form-label text-muted">Nombre de usuario</label>
                            <input type="text" class="form-control form-control-lg bg-light" id="username" name="username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label text-muted">Contraseña</label>
                            <input type="password" class="form-control form-control-lg bg-light" id="password" name="password" required>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">Entrar</button>
                            <a href="index.php?action=registro" class="btn btn-outline-secondary btn-lg">Crear cuenta nueva</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
