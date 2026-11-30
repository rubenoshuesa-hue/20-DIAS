
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>21 días aprendiendo PHP — Rubén</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@500;700;800&family=DM+Sans:wght@400;500;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
:root {
    --bg: #13112a;
    --glow: #3b2f8f;
    --card: #1e1b3f;
    --card2: #282454;
    --line: #37336a;
    --ink: #ece9fb;
    --mute: #a9a5d1;
    --php: #999df0;
    --amber: #ffc857;
    --mint: #5ee0b0;
    --red: #ff8585;
    --head: "Bricolage Grotesque", sans-serif;
    --body: "DM Sans", sans-serif;
    --code: "JetBrains Mono", monospace;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    color: var(--ink);
    font: 1rem/1.75 var(--body);
    background:
        radial-gradient(900px 500px at 15% -5%, var(--glow), transparent 70%),
        var(--bg);
}

main {
    max-width: 1050px;
    margin: auto;
    padding: 45px 24px 80px;
}

h1, h2, h3 {
    font-family: var(--head);
    line-height: 1.12;
}

h2 {
    font-size: clamp(2rem, 5vw, 2.8rem);
    margin: 90px 0 12px;
}

p {
    margin-top: 8px;
}

a {
    color: inherit;
}

code, pre {
    font-family: var(--code);
}

code {
    color: var(--amber);
}

::selection {
    background: var(--php);
    color: var(--bg);
}

:focus-visible {
    outline: 3px solid var(--amber);
    outline-offset: 4px;
}

/* HERO */

.hero {
    padding: 45px 0 30px;
}

.tag {
    font: 500 1rem var(--code);
    color: var(--php);
}

.hero h1 {
    font-size: clamp(3rem, 10vw, 6.7rem);
    font-weight: 800;
    letter-spacing: -4px;
    margin: 15px 0;
    max-width: 850px;
}

.hero h1 span {
    color: var(--php);
}

.intro {
    max-width: 650px;
    font-size: 1.15rem;
    color: var(--mute);
}

.intro strong {
    color: var(--ink);
}

.meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 25px;
}

.pill {
    padding: 5px 13px;
    border: 1px solid var(--line);
    border-radius: 30px;
    color: var(--mute);
    font: .78rem var(--code);
}

/* TERMINAL */

.terminal {
    background: #0e0c20;
    border: 1px solid var(--line);
    border-radius: 15px;
    overflow: hidden;
    margin-top: 35px;
    box-shadow: 0 25px 60px #0005;
}

.bar {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 12px 16px;
    background: var(--card2);
    border-bottom: 1px solid var(--line);
    color: var(--mute);
    font: .78rem var(--code);
}

.dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ff6b6b;
}

.dot:nth-child(2) {
    background: var(--amber);
}

.dot:nth-child(3) {
    background: var(--mint);
}

.bar span {
    margin-left: 9px;
}

.terminal pre {
    padding: 18px 22px;
    margin: 0;
    overflow-x: auto;
    color: var(--mint);
    font-size: .88rem;
    line-height: 1.9;
}

.terminal .comment {
    color: #77739e;
}

/* SECTIONS */

.subtitle {
    color: var(--mute);
    max-width: 650px;
    margin-bottom: 28px;
}

/* STATS */

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-top: 30px;
}

.stat {
    padding: 20px;
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 13px;
}

.stat strong {
    display: block;
    font: 800 2.2rem var(--head);
    color: var(--php);
}

.stat small {
    color: var(--mute);
}

/* TIMELINE */

.timeline {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.day {
    background: var(--card);
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform .2s, border-color .2s;
}

.day:hover {
    transform: translateY(-4px);
    border-color: var(--php);
}

.day-content {
    padding: 20px;
    flex: 1;
}

.day-number {
    font: .78rem var(--code);
    color: var(--php);
}

.day h3 {
    font-size: 1.35rem;
    margin: 9px 0;
}

.day p {
    color: var(--mute);
    font-size: .94rem;
    margin-bottom: 0;
}

.day pre {
    margin: 0;
    padding: 16px 19px;
    background: #0e0c20;
    border-top: 1px solid var(--line);
    overflow-x: auto;
    color: var(--mint);
    font-size: .76rem;
    line-height: 1.8;
}

/* PHASES */

.phases {
    display: grid;
    gap: 12px;
}

.phase {
    display: grid;
    grid-template-columns: 90px 1fr;
    gap: 18px;
    background: var(--card);
    border: 1px solid var(--line);
    padding: 20px;
    border-radius: 13px;
}

.phase-number {
    color: var(--php);
    font: 1rem var(--code);
}

.phase p {
    color: var(--mute);
    margin-bottom: 0;
}

/* COMPARISON */

.compare {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.compare-card {
    background: var(--card);
    border: 1px solid var(--line);
    padding: 23px;
    border-radius: 14px;
}

.compare-card h3 {
    font-size: 1.5rem;
}

.compare-card p {
    color: var(--mute);
}

.compare-card.php {
    border-top: 4px solid var(--php);
}

.compare-card.web {
    border-top: 4px solid var(--amber);
}

/* QUOTE */

.quote {
    margin-top: 30px;
    padding: 30px;
    background: var(--card2);
    border-left: 4px solid var(--amber);
    border-radius: 0 14px 14px 0;
    font: 500 1.35rem/1.6 var(--head);
}

.quote small {
    display: block;
    font: .8rem var(--code);
    color: var(--mute);
    margin-top: 15px;
}

/* CODE WINDOW */

.code-window {
    background: #0e0c20;
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
}

.code-window pre {
    margin: 0;
    padding: 20px;
    overflow-x: auto;
    color: var(--mint);
    font-size: .82rem;
}

/* PROGRESS */

.progress-wrap {
    background: var(--card);
    border: 1px solid var(--line);
    padding: 22px;
    border-radius: 14px;
}

.progress-track {
    background: var(--bg);
    height: 10px;
    border-radius: 20px;
    overflow: hidden;
    margin: 15px 0;
}

.progress-fill {
    height: 100%;
    width: 100%;
    background: linear-gradient(90deg, var(--php), var(--mint));
    border-radius: 20px;
}

.progress-label {
    display: flex;
    justify-content: space-between;
    color: var(--mute);
    font: .8rem var(--code);
}

/* FOOTER */

footer {
    margin-top: 100px;
    border-top: 1px solid var(--line);
    padding-top: 22px;
    color: var(--mute);
    font-size: .9rem;
}

footer code {
    color: var(--php);
}

/* RESPONSIVE */

@media(max-width: 700px) {
    main {
        padding: 25px 17px 60px;
    }

    .hero h1 {
        letter-spacing: -2px;
    }

    .timeline,
    .compare {
        grid-template-columns: 1fr;
    }

    .stats {
        grid-template-columns: 1fr 1fr;
    }

    .phase {
        grid-template-columns: 1fr;
        gap: 5px;
    }

    h2 {
        margin-top: 65px;
    }
}

@media(prefers-reduced-motion: reduce) {
    html {
        scroll-behavior: auto;
    }

    .day {
        transition: none;
    }
}
</style>
</head>

<body>
<main>

<header class="hero">
    <div class="tag">&lt;?php // 21 DAYS LATER</div>

    <h1>21 días<br>aprendiendo <span>PHP.</span></h1>

    <p class="intro">
        Soy <strong>Rubén</strong>, y durante 21 días he estado
        aprendiendo PHP. Lo curioso es que aprender el lenguaje
        no terminó siendo lo más complicado. Lo complicado fue
        conseguir que todo funcionase en una web.
    </p>

    <div class="meta">
        <span class="pill">PHP</span>
        <span class="pill">HTML</span>
        <span class="pill">21 DÍAS</span>
        <span class="pill">NOVIEMBRE 2026</span>
        <span class="pill">RUBÉN</span>
    </div>

    <div class="terminal">
        <div class="bar">
            <i class="dot"></i>
            <i class="dot"></i>
            <i class="dot"></i>
            <span>mi_experiencia.php</span>
        </div>
        <pre><span class="comment">// Después de 21 días...</span>

$lenguaje = "PHP";
$dias = 21;
$dificultad_php = "bastante asequible";
$dificultad_web = "otra historia";

echo "Todavía queda mucho por aprender.";</pre>
    </div>
</header>

<section>
    <h2>El recorrido</h2>
    <p class="subtitle">
        Tres semanas. Un lenguaje nuevo, muchos conceptos,
        errores y una experiencia que terminó siendo bastante
        diferente de lo que esperaba.
    </p>

    <div class="stats">
        <div class="stat">
            <strong>21</strong>
            <small>Días de aprendizaje</small>
        </div>
        <div class="stat">
            <strong>PHP</strong>
            <small>Lenguaje principal</small>
        </div>
        <div class="stat">
            <strong>HTML</strong>
            <small>El otro gran reto</small>
        </div>
    </div>
</section>

<section>
    <h2>21 días, 21 etapas</h2>
    <p class="subtitle">
        Una retrospectiva de mi aprendizaje: desde los primeros
        comandos hasta el problema de llevar el resultado a Internet.
    </p>

    <div class="timeline" id="timeline"></div>
</section>

<section>
    <h2>PHP no fue el enemigo</h2>
    <p class="subtitle">
        Una de las cosas que más me sorprendió fue lo accesible
        que me resultó PHP comparado con otros lenguajes.
    </p>

    <div class="compare">
        <article class="compare-card php">
            <h3>PHP</h3>
            <p>
                Me resultó bastante sencillo de entender.
                Su sintaxis, las variables, los arrays y las
                funciones me parecieron conceptos bastante
                naturales. En poco tiempo podía escribir
                código y entender qué estaba haciendo.
            </p>
            <p>
                No significa que PHP sea fácil en todo:
                simplemente, mi experiencia inicial fue
                mucho más cómoda de lo que esperaba.
            </p>
        </article>

        <article class="compare-card web">
            <h3>C++ y otros lenguajes</h3>
            <p>
                Venía de trabajar con C++ y otros lenguajes,
                donde había tenido que enfrentarme a conceptos
                y problemas que me exigían más tiempo.
            </p>
            <p>
                Por eso PHP me dio una sensación diferente:
                podía concentrarme más en construir cosas
                que en luchar continuamente con la sintaxis.
            </p>
        </article>
    </div>

    <div class="quote">
        Lo curioso es que el lenguaje que esperaba que me
        diese problemas terminó siendo una de las partes
        más cómodas de todo el proceso.
        <small>— Reflexión después de 21 días</small>
    </div>
</section>

<section>
    <h2>El verdadero problema: la web</h2>
    <p class="subtitle">
        Aprender PHP y conseguir publicar una página web
        son dos cosas bastante distintas.
    </p>

    <div class="phases">
        <article class="phase">
            <div class="phase-number">01 / PHP</div>
            <div>
                <h3>El código funcionaba localmente</h3>
                <p>
                    Ejecutar PHP en mi ordenador, utilizar el
                    servidor integrado y ver los resultados
                    fue una experiencia relativamente directa.
                    Podía escribir código, ejecutarlo y corregir
                    los errores.
                </p>
            </div>
        </article>

        <article class="phase">
            <div class="phase-number">02 / HTML</div>
            <div>
                <h3>Entender cómo encajaba todo</h3>
                <p>
                    Aquí empezó otra parte del aprendizaje.
                    PHP no sustituye a HTML. PHP puede generar
                    HTML, pero tuve que entender dónde empezaba
                    uno, dónde terminaba el otro y cómo
                    estructurar correctamente una página.
                </p>
            </div>
        </article>

        <article class="phase">
            <div class="phase-number">03 / WEB</div>
            <div>
                <h3>Pasar del ordenador a Internet</h3>
                <p>
                    Publicar la web fue otra dificultad.
                    No bastaba con tener un archivo que
                    funcionase en local: necesitaba entender
                    cómo se servía una página, qué archivos
                    necesitaba y qué podía ejecutar el servicio
                    donde quería alojarla.
                </p>
            </div>
        </article>

        <article class="phase">
            <div class="phase-number">04 / GITHUB</div>
            <div>
                <h3>El descubrimiento de GitHub Pages</h3>
                <p>
                    Y llegó uno de los detalles más importantes:
                    GitHub Pages publica páginas estáticas,
                    pero no ejecuta PHP en el servidor.
                    Eso significaba que no podía subir
                    directamente mi index.php y esperar
                    que funcionase.
                </p>
            </div>
        </article>
    </div>
</section>

<section>
    <h2>PHP y HTML no son lo mismo</h2>
    <p class="subtitle">
        Una de las cosas importantes que he tenido que
        entender es la diferencia entre el código del
        servidor y el código que recibe el navegador.
    </p>

    <div class="code-window">
        <div class="bar">
            <i class="dot"></i>
            <i class="dot"></i>
            <i class="dot"></i>
            <span>ejemplo.php</span>
        </div>
        <pre><code>&lt;?php
$nombre = "Rubén";
$aprendizaje = "PHP";

?&gt;

&lt;!DOCTYPE html&gt;
&lt;html lang="es"&gt;
&lt;body&gt;

    &lt;h1&gt;
        Hola, &lt;?= htmlspecialchars($nombre) ?&gt;
    &lt;/h1&gt;

    &lt;p&gt;
        Estoy aprendiendo &lt;?= htmlspecialchars($aprendizaje) ?&gt;.
    &lt;/p&gt;

&lt;/body&gt;
&lt;/html&gt;</code></pre>
    </div>

    <p class="subtitle" style="margin-top:15px">
        PHP procesa los datos en el servidor y genera HTML.
        El navegador recibe el HTML resultante, no ejecuta
        el código PHP original.
    </p>
</section>

<section>
    <h2>Lo que me llevo</h2>

    <div class="progress-wrap">
        <div class="progress-label">
            <span>PRIMER CONTACTO CON PHP</span>
            <span>21 / 21 DÍAS</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill"></div>
        </div>

        <p>
            Veintiún días después no soy un experto en PHP,
            ni mucho menos. Pero entiendo mucho mejor cómo
            funciona el lenguaje, cómo se relaciona con HTML
            y qué implica intentar publicar un proyecto web.
        </p>
    </div>

    <div class="quote">
        Aprender un lenguaje de programación no consiste
        solamente en aprender su sintaxis. También consiste
        en descubrir todo lo que hay alrededor y enfrentarse
        a problemas que no esperabas encontrar.
        <small>— Rubén · 21 días aprendiendo PHP</small>
    </div>
</section>

<section>
    <h2>¿Y ahora qué?</h2>
    <p class="subtitle">
        Esto no es un punto final. Es el comienzo de seguir
        experimentando con PHP y el desarrollo web.
    </p>

    <div class="code-window">
        <div class="bar">
            <i class="dot"></i>
            <i class="dot"></i>
            <i class="dot"></i>
            <span>next_steps.php</span>
        </div>
        <pre><code>$siguiente_paso = [
    "seguir aprendiendo PHP",
    "mejorar con HTML y CSS",
    "entender el funcionamiento de los servidores",
    "aprender a publicar proyectos web",
    "construir cosas propias"
];

foreach ($siguiente_paso as $objetivo) {
    echo $objetivo . "\n";
}</code></pre>
    </div>
</section>

<footer>
    <code>&lt;?php ?&gt;</code>
    <p>
        21 días aprendiendo PHP · Rubén · Noviembre 2026
    </p>
    <p>
        Hecho con HTML, CSS y JavaScript.
        El PHP que aparece en esta página es código de ejemplo.
    </p>
</footer>

</main>

<script>
const days = [
    {
        title: "Primer contacto",
        text: "Comienza el recorrido. PHP deja de ser solamente un nombre y empieza a convertirse en algo que puedo ejecutar y experimentar.",
        code: 'echo "Hola, mundo";'
    },
    {
        title: "Variables y tipos",
        text: "Empiezo a trabajar con variables, strings, números y booleanos. La lógica me resulta familiar.",
        code: '$nombre = "Rubén";\n$edad = 15;'
    },
    {
        title: "Arrays",
        text: "Descubro cómo organizar diferentes datos dentro de una misma estructura.",
        code: '$lenguajes = ["PHP", "C++"];\necho $lenguajes[0];'
    },
    {
        title: "Bucles",
        text: "Los bucles permiten automatizar tareas. foreach se convierte en una herramienta especialmente útil.",
        code: 'foreach ($lenguajes as $l) {\n    echo $l;\n}'
    },
    {
        title: "Funciones",
        text: "Empiezo a separar operaciones y a reutilizar código. La programación empieza a tener una estructura más clara.",
        code: 'function saludar($nombre) {\n    return "Hola " . $nombre;\n}'
    },
    {
        title: "Condiciones",
        text: "Trabajo con decisiones y condiciones. El programa ya no tiene por qué ejecutar siempre las mismas instrucciones.",
        code: 'if ($edad >= 18) {\n    echo "Mayor de edad";\n}'
    },
    {
        title: "Juntarlo todo",
        text: "Los conceptos iniciales empiezan a convivir en pequeños programas. PHP deja de parecer una colección de ejemplos.",
        code: '// Variables + arrays\n// Funciones + bucles\n// Todo empieza a encajar.'
    },
    {
        title: "Formularios",
        text: "Empiezo a descubrir que una página puede recibir información del visitante. El formulario conecta la web con PHP.",
        code: '<form method="POST">\n    <input name="nombre">\n</form>'
    },
    {
        title: "La variable POST",
        text: "Con $_POST entiendo cómo PHP puede recoger los datos que llegan desde un formulario.",
        code: '$nombre = $_POST["nombre"] ?? "";'
    },
    {
        title: "Validación",
        text: "No basta con recibir información: también hay que comprobarla y tratarla correctamente.",
        code: 'if (trim($nombre) === "") {\n    echo "Falta el nombre";\n}'
    },
    {
        title: "Seguridad básica",
        text: "Conozco htmlspecialchars y la importancia de escapar los datos antes de mostrarlos en HTML.",
        code: 'echo htmlspecialchars(\n    $nombre,\n    ENT_QUOTES,\n    "UTF-8"\n);'
    },
    {
        title: "Sesiones",
        text: "Descubro las sesiones y cómo mantener determinados datos entre diferentes peticiones.",
        code: 'session_start();\n$_SESSION["visitas"] = 1;'
    },
    {
        title: "El servidor local",
        text: "Ejecutar PHP en local me permite comprobar resultados sin necesidad de publicar cada cambio en Internet.",
        code: 'php -S localhost:8000'
    },
    {
        title: "La mezcla de lenguajes",
        text: "Empiezo a entender que PHP y HTML pueden convivir en un mismo archivo, aunque cumplen funciones diferentes.",
        code: '<?php $titulo = "Mi web"; ?>\n<h1><?= $titulo ?></h1>'
    },
    {
        title: "HTML empieza a pesar",
        text: "La lógica de PHP me resulta cómoda, pero estructurar una página completa requiere aprender otra manera de pensar.",
        code: '<main>\n    <section>\n        <h1>Mi proyecto</h1>\n    </section>\n</main>'
    },
    {
        title: "CSS y presentación",
        text: "Ya no se trata únicamente de que el programa funcione. También quiero que la página tenga una apariencia cuidada.",
        code: 'body {\n    background: #13112a;\n    color: #ece9fb;\n}'
    },
    {
        title: "El problema de publicar",
        text: "Me encuentro con una dificultad diferente: lo que funciona en mi ordenador no necesariamente funciona en un alojamiento web.",
        code: '// Local != Internet\n// Hay que entender dónde se ejecuta el código.'
    },
    {
        title: "GitHub Pages",
        text: "Descubro una limitación importante: GitHub Pages sirve HTML, CSS y JavaScript, pero no ejecuta PHP.",
        code: '// GitHub Pages:\n// HTML ✓\n// CSS ✓\n// JavaScript ✓\n// PHP en servidor ✗'
    },
    {
        title: "Separar responsabilidades",
        text: "Empiezo a comprender que una web necesita organizar sus archivos y que no todos los entornos admiten las mismas tecnologías.",
        code: 'index.html\nstyle.css\nscript.js'
    },
    {
        title: "Adaptar el proyecto",
        text: "El reto pasa a ser trasladar la experiencia visual a HTML sin depender de un servidor PHP.",
        code: '<!DOCTYPE html>\n<html lang="es">\n<head>\n</head>\n</html>'
    },
    {
        title: "Veintiún días después",
        text: "PHP me ha resultado más sencillo de lo esperado. El desarrollo web me ha enseñado que aprender un lenguaje es solamente una parte del trabajo.",
        code: 'echo "Esto acaba de empezar.";'
    }
];

const timeline = document.getElementById("timeline");

days.forEach((day, index) => {
    const article = document.createElement("article");
    article.className = "day";

    const content = document.createElement("div");
    content.className = "day-content";

    const number = document.createElement("div");
    number.className = "day-number";
    number.textContent = `DÍA ${(index + 1).toString().padStart(2, "0")} / 21`;

    const title = document.createElement("h3");
    title.textContent = day.title;

    const paragraph = document.createElement("p");
    paragraph.textContent = day.text;

    const pre = document.createElement("pre");
    const code = document.createElement("code");
    code.textContent = day.code;

    content.append(number, title, paragraph);
    pre.appendChild(code);
    article.append(content, pre);
    timeline.appendChild(article);
});
</script>

</body>
</html>
