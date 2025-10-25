Instalación rápida:

Se copia el proyecto en htdocs/tienda.

Se crea la base de datos tienda.

Se crea la tabla productos (ver SQL abajo).

Revisa en index.php la conexión: host 127.0.0.1, user root, pass "", db tienda.

Abre http://localhost/tienda/.

Uso:

Formulario arriba: escribe nombre y precio, pulsa Agregar.

Tabla abajo: muestra productos.

Botón Toggle cambia Adquirido entre “Sí/No”.

Cómo funciona (rápido):

Conexión con mysqli.

Inserción segura con prepare + bind_param.

GET ?toggle=ID alterna 0/1 en adquirido.

Se redirige tras el POST para evitar reenvío de formulario.

SQL de la tabla:

CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  adquirido TINYINT(1) DEFAULT 0
);