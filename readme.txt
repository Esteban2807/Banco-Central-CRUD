USUARIOS DE PRUEBA

    Correo: admin@gmail.com  Contraseña: admin 

    Correo: editor@gmail.com Contraseña: editor

    Correo: lector@gmail.com Contraseña: lector

    Correo: lector1@gmail.com Contraseña: lector1

INSTRUCCIONES PARA INSTALAR EL PROYECTO CRUD

    REQUISITOS PREVIOS

        Tener XAMPP instalado con Apache y MySQL.

        Asegurarse de que los servicios Apache y MySQL estén iniciados desde el panel de control de XAMPP.

    COPIAR EL PROYECTO AL SERVIDOR LOCAL

        Descomprime el archivo .zip entregado.

        Copia la carpeta completa del proyecto (banco) dentro del directorio:
        C:\xampp\htdocs\

        El proyecto debe quedar así:
        C:\xampp\htdocs\banco\

    IMPORTAR LA BASE DE DATOS

        Abre tu navegador y entra a phpMyAdmin:
        http://localhost/phpmyadmin

        Crea una nueva base de datos con el nombre exacto indicado en el proyecto (ejemplo_banco).

        Haz clic en la pestaña "Importar".

        Selecciona el archivo .sql incluido en la carpeta del proyecto (por ejemplo, dentro de /database/ o /sql/).

        Haz clic en "Continuar" para importar las tablas y los datos.


    EJECUTAR EL PROYECTO

        Abre tu navegador y accede a la siguiente ruta:
        http://localhost/banco/

        Si todo está correcto, se mostrará la página principal o el login del CRUD.

    LISTO

        Ya puedes usar el CRUD completo (frontend + backend + base de datos) en tu entorno local.
