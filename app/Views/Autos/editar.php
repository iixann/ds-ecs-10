<h1>Editar Auto</h1>
<form action="<?= BASE_URL ?>/autos/actualizar/<?= $auto->Id; ?>" method="POST">
    Marca: <input name="marca" value="<?= $auto->Marca; ?>"><br>
    Modelo: <input name="modelo" value="<?= $auto->Modelo; ?>"><br>
    Version: <input name="version" value="<?= $auto->Version; ?>"><br>
    Año: <input name="anio" value="<?= $auto->Anio; ?>"><br>
    <button type="submit">Actualizar</button>
</form>
