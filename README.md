# API REST - TP3

API REST para gestionar productos.

## Endpoints

### GET /productos
Lista todos los productos.

### GET /productos/:id
Obtiene un producto por ID.

### POST /productos
Agrega un producto nuevo.

Ejemplo JSON:
{
  "nombre": "Detergente",
  "precio": 1200,
  "descripcion": "Lava bien"
}

### PUT /productos/:id
Actualiza un producto.

---

## Códigos de respuesta
- 200 OK
- 201 Created
- 400 Bad Request
- 404 Not Found
