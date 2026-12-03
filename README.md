<div align="center">

# 🐘 COBOS PHP

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-167D65?style=for-the-badge&logo=css&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

[![GitHub](https://img.shields.io/badge/GitHub-PedroCobosLara-181717?style=flat-square&logo=github)](https://github.com/PedroCobosLara)

</div>

## 📚 1. Sobre el repositorio

Repositorio personal dedicado a recopilar todos los **ejercicios, tareas y explicaciones de PHP realizados en clase** durante mis estudios de Desarrollo de Aplicaciones Web (DAW).

## 🚀 2. Visualizar con XAMPP

1. Descargar e instalar [XAMPP](https://www.apachefriends.org/es/index.html).
2. Descargar el repositorio desde **Code → Download ZIP** y descomprimirlo.
3. Copiar la carpeta completa a `htdocs` y nombrarla `cobos-php`.

| Sistema | Ubicación habitual de `htdocs` |
| :--- | :--- |
| 🪟 Windows | `C:\xampp\htdocs` |
| 🐧 Linux | `/opt/lampp/htdocs` |
| 🍎 macOS | `/Applications/XAMPP/xamppfiles/htdocs` |

4. Iniciar **Apache** desde XAMPP (en Linux, si es necesario, `sudo /opt/lampp/lampp startapache`). Iniciar MySQL solo si el ejercicio utiliza una base de datos.
5. Abrir [http://localhost/cobos-php/](http://localhost/cobos-php/) y navegar hasta el archivo PHP deseado, o introducir directamente su ruta en la URL.

> [!IMPORTANT]
> PHP necesita un servidor. No abrir los archivos mediante `file://` ni utilizar Live Server como sustituto de Apache. Si Apache usa otro puerto, añadirlo a la URL.

## 🎨 3. Hojas de estilos

| ![Ejercicios](https://img.shields.io/badge/EJERCICIOS-7762C4?style=for-the-badge) | ![Explicaciones](https://img.shields.io/badge/EXPLICACIONES-167D65?style=for-the-badge) |
| :--- | :--- |
| `ejercicios.css` | `explicaciones.css` |
| 🟣 Violeta y estética cinematográfica | 🟢 Esmeralda, crema y estilo editorial |
| Formularios, validaciones y resultados | Teoría, tablas y ejemplos PHP |

Ambas hojas son independientes, responsive y utilizan animaciones CSS y temas claro, oscuro y automático, sin JavaScript. Enlazar **solo una** en el `<head>` (ver plantilla del apartado 4).

<details>
<summary>🟣 <b>Ejercicios — clases y plantilla</b></summary>

| Clase | Uso |
| :--- | :--- |
| `ejercicios` / `apartados` | Contenedor |
| `Enunciado` | Enunciado |
| `resultado` | Resultado |
| `formu` | Formulario |
| `submit` | Botón de envío |
| `errores` / `correcto` | Mensajes de validación |

```html
<main>
    <div class="ejercicios" id="ejercicio1">
        <div class="Enunciado">
            <h1>Ejercicio 1</h1>
            <p>Enunciado del ejercicio.</p>
        </div>
        <h3>Resultado</h3>
        <div class="resultado">
            <form class="formu" method="post" action="#ejercicio1">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre">
                <span class="errores"></span>
                <span class="correcto"></span>
                <input class="submit" type="submit" value="Enviar">
            </form>
        </div>
    </div>
</main>
```

La validación se realiza en PHP, no en CSS.

</details>

<details>
<summary>🟢 <b>Explicaciones — plantilla sin clases ni ID</b></summary>

```php
<main>
    <h1>Variables en PHP</h1>
    <p>Las variables almacenan información.</p>
    <h2>Ejemplo</h2>
    <pre><code>&lt;?php
$nombre = "Pedro";
echo $nombre;
?&gt;</code></pre>
    <h2>Resultado</h2>
    <output><?php echo "Pedro"; ?></output>
</main>
```

Usar etiquetas HTML normales. `pre` y `code` muestran código escapado; `output` presenta el resultado de PHP. CSS no colorea automáticamente la sintaxis.

</details>

## 🧩 4. Plantillas para copiar y pegar

### 📄 Head

```html
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
    <link rel="stylesheet" href="/cobos-php/css/ejercicios.css">
</head>
```

Para teoría, cambiar `ejercicios.css` por `explicaciones.css`. La ruta absoluta funciona si el proyecto está en `htdocs/cobos-php`; si cambia su nombre, ajustar la ruta.

### 🧭 Header

```html
<header>
    <nav>
        <ul>
            <li><a href="#ejercicio1">Ejercicio 1</a></li>
            <li><a href="#ejercicio2">Ejercicio 2</a></li>
        </ul>
    </nav>
</header>
```

El índice se ajusta en varias filas. Para saltar dentro de una página, añadir el ID correspondiente al destino. En teoría sin ID, usar enlaces a otros archivos.

### 🔗 Footer, contacto y selector de tema

Copiar el bloque completo después de `</main>` y antes de `</body>`. Sirve para ambas hojas de estilos.

```html
<footer>
    <p>Proyecto de Pedro Cobos Lara · PHP</p>
    <div class="footer-enlaces">
        <a href="https://github.com/PedroCobosLara"
           target="_blank" rel="noopener noreferrer">
            <i class="github" aria-hidden="true"></i> GitHub
        </a>
        <a href="https://www.linkedin.com/in/pedro-cobos-lara/"
           target="_blank" rel="noopener noreferrer">
            <i class="linkedin" aria-hidden="true"></i> LinkedIn
        </a>
        <button type="button" class="btn-contacto" popovertarget="contacto">
            <i class="contacto" aria-hidden="true"></i> Contacto
        </button>
    </div>
</footer>

<dialog id="contacto" popover aria-labelledby="titulo-contacto">
    <button type="button" class="cerrar-contacto"
            popovertarget="contacto" popovertargetaction="hide"
            aria-label="Cerrar">&times;</button>
    <h2 id="titulo-contacto">Contacto</h2>
    <p>Ponte en contacto conmigo</p>
    <div class="contacto-datos">
        <a href="mailto:pedrocoboslara@gmail.com">pedrocoboslara@gmail.com</a>
        <a href="tel:+34744602619">+34 744 602 619</a>
    </div>
</dialog>

<fieldset>
    <legend>Tema de apariencia</legend>
    <input type="radio" name="tema" id="tema-claro" value="claro">
    <label for="tema-claro">☀ Claro</label>
    <input type="radio" name="tema" id="tema-oscuro" value="oscuro">
    <label for="tema-oscuro">☾ Oscuro</label>
    <input type="radio" name="tema" id="tema-auto" value="auto" checked>
    <label for="tema-auto">Auto</label>
</fieldset>
```

> [!NOTE]
> El contacto utiliza Popover y el selector de tema utiliza `:has()`: requieren un navegador moderno. El tema manual no se guarda de forma persistente. Si no se aplican los estilos, revisar la ruta CSS y recargar con `Ctrl + F5`.
