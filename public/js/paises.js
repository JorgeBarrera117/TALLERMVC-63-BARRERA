function seleccionarDatos() {
    const fila = elemento.closest('tr');
    const codigo = fila.cells[0].innerText;
    const nombre = fila.cells[1].innerText;
    const continente = fila.cells[2].innerText;
    
    document.getElementById('codigo').value = codigo;
    document.getElementById('nombre').value = nombre;
    document.getElementById('continente').value = continente;
}