<?php
require_once './api/ApiController.php';
require_once './models/ProductoModel.php';
require_once './api/ApiView.php';

class ProductoApiController extends ApiController {

    private $model;

    public function __construct() {
        parent::__construct();
        $this->model = new ProductoModel();
    }

    // GET /productos
    public function getProductos() {
        $productos = $this->model->getAll();
        $this->view->response($productos, 200);
    }

    // GET /productos/:ID
    public function getProducto($params) {
        $id = $params[':ID'];
        $producto = $this->model->get($id);

        if ($producto)
            $this->view->response($producto, 200);
        else
            $this->view->response("Producto no encontrado", 404);
    }

    // POST /productos
    public function addProducto() {
        $body = $this->getJsonData();

        if (!isset($body->nombre) || !isset($body->precio)) {
            $this->view->response("Datos incompletos", 400);
            return;
        }

        $id = $this->model->insert($body->nombre, $body->precio, $body->descripcion ?? null);
        $this->view->response(["id" => $id], 201);
    }

    // PUT /productos/:ID
    public function updateProducto($params) {
        $id = $params[':ID'];
        $body = $this->getJsonData();

        $producto = $this->model->get($id);
        if (!$producto) {
            $this->view->response("No existe el producto", 404);
            return;
        }

        $this->model->update($id, $body->nombre, $body->precio, $body->descripcion ?? null);
        $this->view->response("Producto actualizado", 200);
    }
}
