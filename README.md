# Ficheros, sesión y cookies
En parejas hacer un fork para evolucionar el ejercicio de la tarea 5 para añadirle:

    Una página de login que valide contra los datos de un fichero.
    Que la sesión del servidor se persista
    Que en todas las páginas se vea que usuario está logeado y dar la opción de cerrar sesión, o se ponga invitado y deje ir al login.
    Añadir una página de cambio de contraseña
    Meter un log en cada página que sirva para escribir lo que está haciendo el usuario, indicando qué usuario ha hecho la acción y cuales han sido los datos introducidos.
    Meter una página para cerrar sesión
    Meter una página para ver el log de operaciones solo si el usuario se llama Admin

Hay un bug con el usuario administrador. Si entras como "admin" no se ven los logs, pero si entras como "Admin" si te dejará verlos.

Evolucionar el ejercicio de la tarea 6 para añadirle:

```
Conexión a BBDD, para lo cual: 
 Instalaremos un SGBD MariaDB 
 Crearemos una Base de datos llamada IAW 
 Un usuario php con permisos de consulta, insercción, actualización y borrado de datos.
 Una tabla usuario, con el nombre del usuario, el password encriptado, y el rol
 El usuario Admin con password 1234
Una sección nueva en nuestra web para la gestión de usuarios donde solo podrá entrar el Admin a ver los usuarios dados de alta, editarlos y borrarlos.
Una página de auto registro, similar al login, donde los usuarios se podrán dar de alta.
Un apartado de perfíl del usuario donde ver sus datos y con un botón poder borrar su cuenta.
Copiar parte del trabajo de otro grupo, indicando en el código que parte es la copiada y el por qué.
```

-Hemos vinculado la parte de Login y Cambiar contraseña con la tabla usuario de la Base de datos. (features)

-Como mejora significativa a nivel profesional y real, en la parte de coger algo del trabajo de los compañeros hemos llegado a la siguiente situación; Hemos cogido del repositorio de los compañeros Ernesto y Alvaro. La idea es de que el usuario 'Invitado' pudiera acceder a los ejercicios, me ha parecido buena porque a futuro, se podrían añadir ejercicios "VIPS o Premiums" que requieren crearse una cuenta o para acceder a más ejercicios que están accesibles para usuarios con cuentas. Me ha parecido muy interesante.

De forma paralela, añadí una protección ya que como el usuario invitado no requiere cuenta, cualquiera puede generar un log pues lo he limitado 250 caracteres y que ya no sea limitado para evitar que crezca de tamaño, pudiendo afectar al servidor a nivel rendimiento.
