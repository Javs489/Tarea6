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

-Hemos tomado del repositorio de los compañeros Ernesto y Álvaro la idea de que el usuario Invitado (sin cuenta) pueda acceder a los ejercicios, porque a futuro permitiría añadir ejercicios "VIP" o "Premium" que requieran cuenta, mientras los básicos siguen abiertos. Lo aplicamos en includes/menu.php, sacando los enlaces de los ejercicios fuera de la condición if (isset($_SESSION['usuario'])), y en las páginas de los ejercicios el log registra "Invitado" cuando no hay sesión ($_SESSION['usuario'] ?? 'Invitado'). No copiamos su verificación de mayoría de edad, que era un formulario donde el visitante escribía su edad pero no comprueba la edad real de la persona al fin y al cabo, ya que puede inventarla, y nuestros ejercicios no tienen contenido que requiera esa restricción. No copiamos código como tal, al ver su aplicación comprobamos que el invitado podía acceder a los ejercicios y implantamos esa funcionalidad en nuestro código.

Como aportación propia, dado que ahora cualquier visitante puede probar los ejercicios y generar entradas en el log sin cuenta, limitamos los datos registrados a 250 caracteres por línea con substr(json_encode($_POST), 0, 250), para evitar que el archivo crezca sin control y afecte al rendimiento del servidor.
