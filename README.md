# Kiosco API

Es una API para la caja de un kiosco: se cargan productos con su stock y se registran ventas. La hice en PHP sin framework para practicar lo que estuve aprendiendo. Vengo de C# y .NET, así que la estructura se parece a como organizo mis proyectos ahí (Handler, Request, Response, Validator y Repository por cada caso de uso).

## Cómo correrlo

Necesitás PHP (la probé con 8.5) con SQLite habilitado y Composer. Los comandos son para Windows (PowerShell). En Linux o Mac, en vez de `copy` usá `cp`.

```
git clone https://github.com/msenek/kiosco-api.git
cd kiosco-api
composer install
copy .env.example .env
php database/setup.php
php -S localhost:8000 -t public
```

Si `setup.php` anda bien, muestra los nombres de las 4 tablas. El servidor queda corriendo en esa terminal, así que para probar hay que abrir otra.

`setup.php` también crea dos usuarios de prueba:

- Admin: `admin@kiosco.local` / `admin123`
- Cajero: `cajero@kiosco.local` / `cajero123`

Son solo para probar. Si corrés `setup.php` de nuevo no se duplican.

## Login y permisos

El login usa sesiones de PHP. Al hacer `POST /auth/login` con email y contraseña, el servidor guarda el usuario en la sesión y manda una cookie. Después hay que mandar esa cookie en cada petición (Postman la guarda sola).

Quién puede qué:

- Sin login, solo se puede usar `/auth/login` y `/auth/logout`. Todo lo demás responde 401.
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

## Probarlo

Con el servidor andando, estos comandos recorren todo: login, productos y una venta. Los dos usuarios de prueba ya los crea `setup.php`.

### En Windows (PowerShell)

Con `-SessionVariable` se guarda la cookie del login en una variable, y con `-WebSession` se manda en las demás peticiones.

```
# 1. Iniciar sesión como admin
Invoke-RestMethod -Method Post -Uri http://localhost:8000/auth/login -ContentType "application/json" -Body '{"email":"admin@kiosco.local","password":"admin123"}' -SessionVariable admin

# 2. Crear un producto (el precio va en pesos)
Invoke-RestMethod -Method Post -Uri http://localhost:8000/products -ContentType "application/json" -Body '{"name":"Gaseosa 1.5L","price":1500.50,"stock":10}' -WebSession $admin

# 3. Iniciar sesión como cajero
Invoke-RestMethod -Method Post -Uri http://localhost:8000/auth/login -ContentType "application/json" -Body '{"email":"cajero@kiosco.local","password":"cajero123"}' -SessionVariable cajero

# 4. Vender 2 unidades
Invoke-RestMethod -Method Post -Uri http://localhost:8000/sales -ContentType "application/json" -Body '{"items":[{"productId":1,"quantity":2}]}' -WebSession $cajero

# 5. Ver la venta
Invoke-RestMethod http://localhost:8000/sales/1 -WebSession $cajero
```

### En Linux, Mac o Git Bash (curl)

Con `-c` se guarda la cookie en un archivo y con `-b` se manda.

```
# 1. Iniciar sesión como admin
curl -c admin.txt -X POST http://localhost:8000/auth/login -H "Content-Type: application/json" -d '{"email":"admin@kiosco.local","password":"admin123"}'

# 2. Crear un producto (el precio va en pesos)
curl -b admin.txt -X POST http://localhost:8000/products -H "Content-Type: application/json" -d '{"name":"Gaseosa 1.5L","price":1500.50,"stock":10}'

# 3. Iniciar sesión como cajero
curl -c cajero.txt -X POST http://localhost:8000/auth/login -H "Content-Type: application/json" -d '{"email":"cajero@kiosco.local","password":"cajero123"}'

# 4. Vender 2 unidades
curl -b cajero.txt -X POST http://localhost:8000/sales -H "Content-Type: application/json" -d '{"items":[{"productId":1,"quantity":2}]}'

# 5. Ver la venta
curl -b cajero.txt http://localhost:8000/sales/1
```

### Qué tiene que pasar

- El producto se crea con `"priceCents":150050`, porque guarda el precio en centavos.
- La venta devuelve `"totalCents":300100`, con el detalle de los productos vendidos.
- Si pedís un producto sin haber iniciado sesión, responde 401.
- Si el cajero intenta crear un producto (usando `$cajero` o `cajero.txt` en el paso 2), responde 403.
- Si el cajero intenta vender más unidades de las que hay (por ejemplo `"quantity":999`), responde 422 y no se descuenta nada.

En PowerShell los errores 401, 403 y 422 aparecen en rojo como si fuera una falla, pero es la respuesta esperada.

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

<img width="1280" height="640" alt="KIOSCO API" src="https://github.com/user-attachments/assets/2ff185e5-d332-4023-aacf-91f9e3eb16e8" />

