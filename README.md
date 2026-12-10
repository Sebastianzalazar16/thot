<<<<<<< HEAD
# Sistema Biblioteca - Auditoría de Sistemas

## Descripción

Este proyecto fue desarrollado en CodeIgniter 4 para la materia **Auditoría de Sistemas**.

El objetivo del trabajo práctico es implementar un sistema que permita llevar la trazabilidad de las operaciones realizadas sobre una tabla de la base de datos, registrando las acciones de los usuarios y verificando la integridad de la información mediante un hash.

## Tecnologías utilizadas

* PHP 8
* CodeIgniter 4
* MySQL
* Bootstrap 5
* XAMPP

## Funcionalidades implementadas

* Inicio de sesión de usuarios.
* Alta de libros.
* Modificación de libros.
* Eliminación lógica (Soft Delete).
* Historial de cambios.
* Registro de:
* Usuario operador.
* Fecha y hora.
* Tipo de acción (INSERT, UPDATE y SOFT DELETE).
* Generación de hash de integridad mediante SHA-256.
* Verificación de integridad de los registros.

## Base de datos

El proyecto utiliza tres tablas principales:

* usuarios
* libros
* historial_cambios

El archivo **biblioteca.sql** incluido en este repositorio permite recrear la estructura de la base de datos.

## Funcionamiento del hash

Cada vez que un libro es creado o modificado, el sistema genera un hash utilizando los datos del registro.
Posteriormente, al visualizar el listado de libros, el sistema vuelve a calcular el hash y lo compara con el almacenado en la base de datos.

* Si ambos coinciden, el registro se considera **Íntegro**.
* Si son diferentes, el sistema informa que el registro fue **Alterado**, indicando que pudo haber sido modificado directamente desde la base de datos.

## Historial de cambios

Cada operación realizada queda registrada en la tabla **historial_cambios**, almacenando:

* Usuario que realizó la acción.
* Fecha y hora.
* Acción realizada.
* Registro afectado.
* Hash anterior.
* Hash nuevo.

## Instalación

1. Clonar el repositorio.
2. Copiar el proyecto dentro de la carpeta `htdocs` de XAMPP.
3. Crear una base de datos llamada `biblioteca`.
4. Importar el archivo `biblioteca.sql`.
5. Configurar el archivo `.env` con los datos de conexión.
6. Ejecutar: php spark serve


7. Abrir: http://localhost:8080

## Usuario de prueba

Usuario: admin

Contraseña: 764836

## Licencia

MIT.
=======
# thot
>>>>>>> e398d8f360fdd2e3679b52af86f112520634db91
