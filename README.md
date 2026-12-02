# Kiosco API

Es una API para la caja de un kiosco: se cargan productos con su stock y se registran ventas. La hice en PHP sin framework para practicar lo que estuve aprendiendo. Vengo de C# y .NET, así que la estructura se parece a como organizo mis proyectos ahí (Handler, Request, Response, Validator y Repository por cada caso de uso).

## Cómo correrlo

Necesitás PHP (la probé con 8.5) con SQLite habilitado y Composer.

```
git clone https://github.com/msenek/kiosco-api.git
cd kiosco-api
composer install
cp .env.example .env
php database/setup.php
php -S localhost:8000 -t public
```

En Windows, en vez de `cp` usá `copy`. Si `setup.php` anda bien, muestra los nombres de las 4 tablas.

`setup.php` también crea dos usuarios de prueba:

- Admin: `admin@kiosco.local` / `admin123`
- Cajero: `cajero@kiosco.local` / `cajero123`

Son solo para probar. Si corrés `setup.php` de nuevo no se duplican.

## Login y permisos

El login usa sesiones de PHP. Al hacer `POST /auth/login` con email y contraseña, el servidor guarda el usuario en la sesión y manda una cookie. Después hay que mandar esa cookie en cada petición (Postman la guarda sola).

Quién puede qué:

- Sin login: solo `POST /auth/login`. Todo lo demás responde 401.
- Cajero: puede ver productos y registrar y ver ventas.
- Admin: puede todo, y además crear, modificar y borrar productos. Si un cajero intenta eso, responde 403.

## Endpoints

- `POST /auth/login` inicia sesión
- `POST /auth/logout` cierra sesión
- `GET /products` lista los productos
- `GET /products/{id}` trae un producto
- `POST /products` crea un producto (admin)
- `PUT /products/{id}` modifica un producto (admin)
- `DELETE /products/{id}` lo borra, es un borrado lógico (admin)
- `POST /sales` registra una venta
- `GET /sales/{id}` trae una venta con sus productos

## Ejemplos

Iniciar sesión como admin y guardar la cookie en un archivo:

```
curl -c cookies.txt -X POST http://localhost:8000/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@kiosco.local","password":"admin123"}'
```

Crear un producto mandando la cookie (el precio va en pesos):

```
curl -b cookies.txt -X POST http://localhost:8000/products \
  -H "Content-Type: application/json" \
  -d '{"name":"Gaseosa 1.5L","price":1500.50,"stock":10}'
```

Respuesta:

```
{"id":1,"name":"Gaseosa 1.5L","priceCents":150050,"stock":10}
```

Vender 2 unidades de ese producto:

```
curl -b cookies.txt -X POST http://localhost:8000/sales \
  -H "Content-Type: application/json" \
  -d '{"items":[{"productId":1,"quantity":2}]}'
```

Respuesta:

```
{"id":1,"totalCents":300100,"items":[{"productId":1,"quantity":2,"unitPriceCents":150050}]}
```

Si un dato no es válido o no alcanza el stock, responde 422 con un mensaje explicando qué pasó.

En PowerShell `curl` no es el de verdad. Se puede usar `curl.exe`, Postman, o `Invoke-RestMethod` con `-SessionVariable` en el login y `-WebSession` en las demás peticiones.

## Cosas que decidí

- Guardo el dinero en centavos, con números enteros, porque con decimales los cálculos pueden dar errores de redondeo. Por eso el precio sale como `priceCents`.
- En cada venta guardo el precio que tenía el producto en ese momento. Así, si después cambia el precio, las ventas viejas no se modifican.
- La venta se guarda dentro de una transacción. Si falta stock de cualquier producto, no se guarda nada y no se descuenta nada.
- Para descontar el stock uso un solo UPDATE con la condición `stock >= cantidad`, así dos ventas al mismo tiempo no pueden vender la última unidad las dos.
- Al borrar un producto solo lo marco como inactivo, para no romper las ventas que ya lo tienen.
- Las contraseñas se guardan con `password_hash` y se comprueban con `password_verify`. Nunca se guarda la contraseña en texto.
- Si el email no existe o la contraseña está mal, el login responde lo mismo, para no mostrar qué emails están registrados.
- Al hacer login se regenera el id de sesión.
- Todas las consultas usan prepared statements.
- Usé SQLite porque no hace falta instalar nada. Todo el SQL está en los repositories y la conexión sale del `.env`, así que cambiar a MySQL no debería tocar mucho código.

## Estructura

- `public/index.php` es la entrada de todas las peticiones, inicia la sesión y atrapa los errores.
- `config/routes.php` tiene las rutas.
- `app/Core` tiene el Router y el Container, donde armo los objetos a mano porque PHP no trae inyección de dependencias.
- `app/Api` tiene los controllers.
- `app/Application` tiene los casos de uso, las interfaces y las excepciones.
- `app/Domain` tiene las entities.
- `app/Infrastructure` tiene los repositories con PDO, el manejo de transacciones, el servicio de sesión y el AuthMiddleware.
- `database` tiene el `schema.sql` y el script que crea la base y los usuarios de prueba.

## Lo que me falta

- Tests. Quiero empezar por la venta: sin stock, producto que no existe y el cálculo del total.
- Un reporte de las ventas del día.
- Poder crear usuarios desde la API. Por ahora solo existen los dos de prueba.
