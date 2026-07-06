<!-- Pie de página profesional -->
<footer class="bg-dark text-white pt-3 pb-2 mt-auto shadow-lg">
    <div class="container text-center text-md-start">
        <div class="row text-center text-md-start">
            <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-2">
                <h6 class="text-uppercase mb-2 fw-bold text-info">Sistema Global de Países</h6>
                <p class="text-light small mb-2 footer-opacity">
                    Gestión centralizada, actualización y auditoría de información geopolítica mundial.
                </p>
            </div>

            <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-2">
                <h6 class="text-uppercase mb-2 fw-bold text-info">Accesos Rápidos</h6>
                <p class="small mb-1"><a href="index.php" class="text-white text-decoration-none footer-opacity">Directorio General</a></p>
                <p class="small mb-1"><a href="#" class="text-white text-decoration-none footer-opacity">Estadísticas</a></p>
                <p class="small mb-1"><a href="#" class="text-white text-decoration-none footer-opacity">API Docs</a></p>
            </div>

            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-2">
                <h6 class="text-uppercase mb-2 fw-bold text-info">Soporte</h6>
                <p class="text-light small mb-1 footer-opacity">Sede Central</p>
                <p class="text-light small mb-1 footer-opacity">soporte@sistemapaises.com</p>
                <p class="text-light small mb-1 footer-opacity">+1 800 555 1234</p>
            </div>
        </div>

        <hr class="my-2 footer-opacity">

        <div class="row align-items-center">
            <div class="col-md-12 text-center">
                <p class="mb-0 text-light small footer-opacity"> 
                    Copyright © <?php echo date('Y'); ?>. Desarrollado para gestión corporativa.
                </p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function prepararNuevo() {
        // Limpiar campos
        document.getElementById('codigo').value = '';
        document.getElementById('nombre').value = '';
        document.getElementById('continente').value = '';
        
        // Habilitar código para escribir y darle foco
        document.getElementById('codigo').removeAttribute('readonly');
        document.getElementById('codigo').focus();
        
        // Cambiar título y botones
        document.getElementById('form-titulo').innerText = 'Agregar Nuevo País';
        document.getElementById('btn-actualizar').style.display = 'none';
        document.getElementById('btn-eliminar').style.display = 'none';
        document.getElementById('btn-agregar').style.display = 'block';
    }

    function seleccionarDatos(btn) {
        let fila = btn.closest('tr');
        let codigo = fila.cells[0].innerText.trim();
        let nombre = fila.cells[1].innerText.trim();
        let continente = fila.cells[2].innerText.trim();

        document.getElementById('codigo').value = codigo;
        document.getElementById('nombre').value = nombre;
        document.getElementById('continente').value = continente;
        
        // Deshabilitar código para no romper la llave primaria
        document.getElementById('codigo').setAttribute('readonly', true);
        
        // Cambiar título y botones
        document.getElementById('form-titulo').innerText = 'Editar País';
        document.getElementById('btn-actualizar').style.display = 'block';
        document.getElementById('btn-eliminar').style.display = 'block';
        document.getElementById('btn-agregar').style.display = 'none';
        
        // Enfocar el nombre
        document.getElementById('nombre').focus();
    }
</script>
</body>
</html>
