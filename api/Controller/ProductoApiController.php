<?php

require_once 'ApiController.php';
require_once 'api/Model/ProductoModel.php';
require_once 'api/View/ApiView.php';

class ProductoApiController extends ApiController {

    private $model;

    public function __construct() {
        $this->model = new ProductoModel();
        $this->view  = new ApiView();
    }

    public function getProductos($sort = null, $order = null) {
        $productos = $this->model->getAll($sort, $order);
        return $this->view->response($productos, 200);
    }

    public function getProducto($id) {
        $producto = $this->model->get($id);

        if (!$producto) {
            return $this->view->response(["error" => "Producto no encontrado"], 404);
        }

        return $this->view->response($producto, 200);
    }

    public function addProducto() {
        $body = $this->getJSONData();

        if (!isset($body->nombre) || !isset($body->precio) || !isset($body->id_categoria)) {
            return $this->view->response(["error" => "Datos incompletos"], 400);
        }

        $id = $this->model->insert(
            $body->nombre,
            $body->precio,
            $body->descripcion ?? "",
            $body->id_categoria
        );

        return $this->view->response(["id" => $id], 201);
    }

    public function updateProducto($id) {
        $body = $this->getJSONData();

        $producto = $this->model->get($id);
        if (!$producto) {
            return $this->view->response(["error" => "Producto no encontrado"], 404);
        }

        if (!isset($body->nombre) || !isset($body->precio)) {
            return $this->view->response(["error" => "Datos incompletos"], 400);
        }

        $this->model->update(
            $id,
            $body->nombre,
            $body->precio,
            $body->descripcion ?? "",
            $body->id_categoria ?? $producto->id_categoria
        );

        return $this->view->response(["mensaje" => "Actualizado"], 200);
    }
}
