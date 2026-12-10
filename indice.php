<?php

declare(strict_types=1);

/* ---------- Configuración ---------- */
$titulo  = 'Mis ejercicios PHP';
// Nombres que no quieres ver en el listado (en cualquier carpeta).
// Ejemplo: ['css', 'dataBase']
$ocultar = ['indice.php', 'index.php', '.htaccess'];

/* ---------- Resolver qué carpeta se está pidiendo ---------- */
$raiz    = realpath(__DIR__);
$urlRaiz = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

$ruta = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$rel  = str_starts_with($ruta, $urlRaiz) ? trim(substr($ruta, strlen($urlRaiz)), '/') : '';
if ($rel === 'indice.php') {
    $rel = '';
}

$dir = str_contains($rel, "\0") ? false : realpath($raiz . '/' . $rel);
$dentro = $dir !== false && is_dir($dir)
    && ($dir === $raiz || str_starts_with($dir, $raiz . DIRECTORY_SEPARATOR));

if (!$dentro) {
    http_response_code(404);
    exit('Carpeta no encontrada.');
}

/* ---------- Leer contenido ---------- */
$carpetas = [];
$archivos = [];
foreach (scandir($dir) as $nombre) {
    if ($nombre[0] === '.' || in_array($nombre, $ocultar, true)) {
        continue;
    }
    if (is_dir($dir . DIRECTORY_SEPARATOR . $nombre)) {
        $carpetas[] = $nombre;
    } else {
        $archivos[] = $nombre;
    }
}
natcasesort($carpetas);
natcasesort($archivos);

/* ---------- Utilidades ---------- */
function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function urlDe(string $urlRaiz, string $rel): string
{
    if ($rel === '') {
        return $urlRaiz . '/';
    }
    return $urlRaiz . '/' . implode('/', array_map('rawurlencode', explode('/', $rel))) . '/';
}

function tamano(int $bytes): string
{
    foreach (['B', 'KB', 'MB', 'GB'] as $i => $u) {
        if ($bytes < 1024 || $u === 'GB') {
            return ($i === 0 ? (string) $bytes : number_format($bytes, 1, ',', '.')) . ' ' . $u;
        }
        $bytes /= 1024;
    }
    return '';
}

function iconoCarpeta(): string
{
    return '<svg class="ico" viewBox="0 0 48 48" aria-hidden="true">'
        . '<path class="atras" d="M4 12a4 4 0 0 1 4-4h10l5 5h17a4 4 0 0 1 4 4v22a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/>'
        . '<path class="frente" d="M4 20a4 4 0 0 1 4-4h32a4 4 0 0 1 4 4v18a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/>'
        . '</svg>';
}

const FLECHA = '<svg class="flecha" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>';

$partes        = $rel === '' ? [] : explode('/', $rel);
$urlActual     = urlDe($urlRaiz, $rel);
$padre         = $rel === '' ? null : urlDe($urlRaiz, implode('/', array_slice($partes, 0, -1)));
$nombreCarpeta = $rel === '' ? $titulo : end($partes);
$i             = 0; // para escalonar las animaciones de entrada
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($nombreCarpeta) ?></title>
    <link rel="stylesheet" href="css/ejercicios.css">
    <!-- Aplica el tema guardado antes de pintar la página (evita parpadeos) -->
    <script>
        (function() {
            var t = null;
            try {
                t = localStorage.getItem('tema');
            } catch (e) {}
            if (t !== 'claro' && t !== 'oscuro') {
                t = matchMedia('(prefers-color-scheme: dark)').matches ? 'oscuro' : 'claro';
            }
            document.documentElement.dataset.tema = t;
        })();
    </script>

    <link rel="stylesheet" href="<?= e($urlRaiz) ?>/css/indice.css">
</head>

<body>

    <div class="fondo" aria-hidden="true"><span class="b1"></span><span class="b2"></span><span class="b3"></span></div>

    <button id="tema" class="tema" type="button" aria-label="Cambiar a modo oscuro" title="Cambiar tema">
        <svg class="luna" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z" />
        </svg>
        <svg class="sol" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
        </svg>
    </button>

    <main>
        <nav class="ruta" aria-label="Ruta">
            <a href="<?= e($urlRaiz) ?>/"><?= e($titulo) ?></a>
            <?php
            $acum = '';
            foreach ($partes as $p) {
                $acum .= ($acum === '' ? '' : '/') . $p;
                echo '<span class="sep">/</span><a href="' . e(urlDe($urlRaiz, $acum)) . '">' . e($p) . '</a>';
            }
            ?>
        </nav>

        <h1><?= e($nombreCarpeta) ?></h1>
        <p class="resumen">
            <span><?= count($carpetas) ?> <?= count($carpetas) === 1 ? 'carpeta' : 'carpetas' ?></span>
            <span><?= count($archivos) ?> <?= count($archivos) === 1 ? 'archivo' : 'archivos' ?></span>
        </p>

        <?php if ($carpetas || $archivos): ?>
            <input class="buscar" id="buscar" type="search" placeholder="Filtrar por nombre" aria-label="Filtrar por nombre" autocomplete="off">
        <?php endif; ?>

        <?php if ($padre !== null || $carpetas): ?>
            <h2>Carpetas</h2>
            <div class="carpetas">
                <?php if ($padre !== null): ?>
                    <a class="carpeta padre" href="<?= e($padre) ?>" data-nombre="" style="--i:<?= $i++ ?>">
                        <svg class="ico-sube" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 19V5M5 12l7-7 7 7" />
                        </svg>
                        <span class="texto"><strong>Subir un nivel</strong><small>Carpeta anterior</small></span>
                    </a>
                <?php endif; ?>
                <?php foreach ($carpetas as $c):
                    $hijos = count(scandir($dir . DIRECTORY_SEPARATOR . $c)) - 2; ?>
                    <a class="carpeta" href="<?= e(urlDe($urlRaiz, ltrim($rel . '/' . $c, '/'))) ?>" data-nombre="<?= e(mb_strtolower($c)) ?>" style="--i:<?= $i++ ?>">
                        <?= iconoCarpeta() ?>
                        <span class="texto"><strong><?= e($c) ?></strong><small><?= $hijos ?> <?= $hijos === 1 ? 'elemento' : 'elementos' ?></small></span>
                        <?= FLECHA ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($archivos): ?>
            <h2>Archivos</h2>
            <ul class="archivos">
                <?php foreach ($archivos as $n => $f):
                    $ruta = $dir . DIRECTORY_SEPARATOR . $f;
                    $ext  = strtolower(pathinfo($f, PATHINFO_EXTENSION)) ?: '—'; ?>
                    <li data-nombre="<?= e(mb_strtolower($f)) ?>" style="--i:<?= $n ?>">
                        <a href="<?= e($urlActual . rawurlencode($f)) ?>">
                            <span class="ext <?= $ext === 'php' ? 'php' : '' ?>"><?= e($ext) ?></span>
                            <span class="nombre"><?= e($f) ?></span>
                            <span class="meta"><?= e(tamano((int) filesize($ruta))) ?> · <?= date('d/m/Y H:i', (int) filemtime($ruta)) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if (!$carpetas && !$archivos): ?>
            <p class="vacio">Esta carpeta está vacía.</p>
        <?php endif; ?>
    </main>

    <script>
        /* Cambio de tema, recordado entre carpetas y visitas */
        const html = document.documentElement;
        const btn = document.getElementById('tema');

        function etiqueta() {
            btn.setAttribute('aria-label',
                html.dataset.tema === 'oscuro' ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
        }
        etiqueta();

        btn.addEventListener('click', () => {
            const nuevo = html.dataset.tema === 'oscuro' ? 'claro' : 'oscuro';
            html.dataset.tema = nuevo;
            try {
                localStorage.setItem('tema', nuevo);
            } catch (e) {}
            etiqueta();
        });

        /* Filtro por nombre */
        const caja = document.getElementById('buscar');
        if (caja) {
            caja.addEventListener('input', () => {
                const q = caja.value.trim().toLowerCase();
                document.querySelectorAll('[data-nombre]').forEach(el => {
                    const n = el.dataset.nombre;
                    el.hidden = q !== '' && (n === '' || !n.includes(q));
                });
            });
        }

        /* Foco de luz que sigue al ratón en tarjetas y filas */
        let espera = false;
        document.addEventListener('pointermove', e => {
            if (espera) return;
            espera = true;
            requestAnimationFrame(() => {
                espera = false;
                const el = e.target.closest ? e.target.closest('.carpeta, .archivos a') : null;
                if (!el) return;
                const r = el.getBoundingClientRect();
                el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                el.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });
    </script>
</body>

</html>