<h1 class="text-h1">Autos</h1>
<a href="<?= BASE_URL ?>/autos/crear">Agregar nuevo</a>
<ul>
<?php foreach ($autos as $a): ?>
    <li>
        <?= $a->Marca; ?> -  
        <?= $a->Modelo; ?> -  
        <?= $a->Version; ?> -  
        <?= $a->Anio; ?> -   
        <a href="<?= BASE_URL ?>/autos/editar/<?= $a->Id ?>">Editar</a> | 
        <a href="<?= BASE_URL ?>/autos/eliminar/<?= $a->Id ?>">Eliminar</a>
    </li>
<?php endforeach; ?>
</ul>
