<!-- CABECERA: personaliza los colores y el texto en la URL -->
<div align="center">

<img width="100%" alt="Cobos PHP - Desarrollo de Aplicaciones Web" src="https://capsule-render.vercel.app/api?type=waving&color=0:433878,100:777BB4&height=220&section=header&text=COBOS%20PHP&fontSize=54&fontColor=FFFFFF&animation=fadeIn&fontAlignY=35&desc=Desarrollo%20de%20Aplicaciones%20Web%20%C2%B7%20DAW&descAlignY=57" />

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-167D65?style=for-the-badge&logo=css&logoColor=white)
![XAMPP](https://img.shields.io/badge/XAMPP-FB7A24?style=for-the-badge&logo=xampp&logoColor=white)

![Último commit](https://img.shields.io/github/last-commit/PedroCobosLara/php?style=flat-square&color=777BB4&label=Última%20actualización)

[📚 Repositorio](#repositorio) · [🚀 XAMPP](#xampp) · [🎨 Estilos](#estilos) · [🧩 Plantillas](#plantillas)

</div>

---

<a id="repositorio"></a>
## 📚 01 · Sobre el repositorio

Espacio personal donde recopilo las prácticas, tareas y apuntes de PHP de mis clases de **Desarrollo de Aplicaciones Web (DAW)**.

---

<a id="xampp"></a>
## 🚀 02 · Visualizar con XAMPP

1. Instala [XAMPP](https://www.apachefriends.org/es/index.html).
2. Descarga el repositorio mediante **Code → Download ZIP** y extrae los archivos.
3. Coloca la carpeta en `htdocs` con el nombre `cobos-php`.

| Sistema | Ruta de `htdocs` |
| :--- | :--- |
| 🪟 Windows | `C:\xampp\htdocs` |
| 🐧 Linux | `/opt/lampp/htdocs` |
| 🍎 macOS | `/Applications/XAMPP/xamppfiles/htdocs` |

4. Arranca Apache. Activa MySQL únicamente para prácticas con base de datos. En Linux puedes usar:

```bash
sudo /opt/lampp/lampp startapache
```

5. Accede a [http://localhost/cobos-php/](http://localhost/cobos-php/) o escribe la ruta del ejercicio directamente.

> [!IMPORTANT]
> Ejecuta PHP mediante Apache, no mediante `file://` ni Live Server. Si el servidor utiliza otro puerto, inclúyelo en la dirección.

---

<a id="estilos"></a>
## 🎨 03 · Hojas de estilos

| ![Ejercicios](https://img.shields.io/badge/EJERCICIOS-7762C4?style=for-the-badge) | ![Explicaciones](https://img.shields.io/badge/EXPLICACIONES-167D65?style=for-the-badge) |
| :--- | :--- |
| `ejercicios.css` | `explicaciones.css` |
| 🟣 Violeta · Cinematográfico | 🟢 Esmeralda y crema · Editorial |
| Formularios y validaciones | Teoría, tablas y ejemplos |

Las dos hojas funcionan por separado, se adaptan a móviles, incluyen animaciones CSS y permiten elegir entre tema claro (inicial) y oscuro sin JavaScript. Vincula únicamente una desde el `head`. Algunos proyectos tienen estilos propios.

<details>
<summary>🟣 <b>Ejercicios · Clases y plantilla</b></summary>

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

La lógica de validación corresponde a PHP, no a la hoja de estilos.

</details>

<details>
<summary>🟢 <b>Explicaciones · Plantilla sin clases ni ID</b></summary>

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

Utiliza HTML estándar: `pre` y `code` para el código escapado y `output` para la salida PHP. La hoja no incorpora resaltado automático de sintaxis.

</details>

---

<a id="plantillas"></a>
## 🧩 04 · Plantillas para copiar y pegar

<details>
<summary>📄 <b>Head · Configuración y CSS</b></summary>

```html
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
    <link rel="stylesheet" href="/cobos-php/css/ejercicios.css">
</head>
```

Para apuntes, sustituye `ejercicios.css` por `explicaciones.css`. Ajusta la ruta absoluta si renombras la carpeta del proyecto.

</details>

<details>
<summary>🧭 <b>Header · Navegación</b></summary>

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

El menú puede ocupar varias filas. Los enlaces internos necesitan un ID de destino; para teoría sin ID, enlaza otros archivos.

</details>

<details>
<summary>🔗 <b>Footer · Contacto y selector de tema</b></summary>

Inserta todo el bloque entre `</main>` y `</body>`. Es compatible con ambas hojas.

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
    <input type="radio" name="tema" id="tema-claro" value="claro" checked>
    <label for="tema-claro">☀ Claro</label>
    <input type="radio" name="tema" id="tema-oscuro" value="oscuro">
    <label for="tema-oscuro">☾ Oscuro</label>
</fieldset>
```

</details>

> [!NOTE]
> Popover y `:has()` necesitan un navegador moderno. La elección de tema no persiste. Si falla el CSS, comprueba su ruta y recarga con `Ctrl + F5`.

---

<div align="center">

### 👨‍💻 Pedro Cobos Lara

[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/PedroCobosLara)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge)](https://www.linkedin.com/in/pedro-cobos-lara/)

[↑ Volver arriba](#repositorio)

<img width="100%" alt="" src="https://capsule-render.vercel.app/api?type=waving&color=0:433878,100:777BB4&height=110&section=footer" />

</div>
