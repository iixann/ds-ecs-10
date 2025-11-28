<?php
namespace App\Controllers;
use App\Models\AutoModel;

class AutosController {
    private $model;

    public function __construct() {
        $this->model = new AutoModel();
    }

    public function index() {
        $autos = $this->model->obtenerTodos();
        $title = 'Lista de Autos';
        $content = '../app/Views/Autos/index.php';
        require '../app/Views/layout.php';
    }

    public function crear() {
        $title = 'Crear Auto Nuevo';
        $content = '../app/Views/Autos/crear.php';
        require '../app/Views/layout.php';
    }

    public function guardar() {
        $this->model->agregar($_POST);
        header('Location: ' . BASE_URL . '/autos');
    }

    public function editar($id) {
        $auto = $this->model->obtenerPorId($id);
        $content = '../app/Views/Autos/editar.php';
        require  '../app/Views/layout.php';
    }

    public function actualizar($id) {
        $this->model->actualizar($id, $_POST);
        header('Location: ' . BASE_URL . '/autos');
    }

    public function eliminar($id) {
        $this->model->eliminar($id);
        header('Location: ' . BASE_URL . '/autos');
    }
}
