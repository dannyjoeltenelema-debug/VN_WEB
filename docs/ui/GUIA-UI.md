# Guía de interfaz (UI) — diseño aprobado

Los mockups aprobados están en `docs/ui/mockups/` (`Home.dc.html`, `Cita.dc.html`). Son
**referencia visual**: estructura, textos, colores y tamaños. Están escritos con estilos en
línea y un formato propio del lienzo de diseño. **No copiar ese código**: traducirlo a
Blade + clases CSS + módulos JS según `docs/ESTANDARES.md`. Las etiquetas
`<sc-if>`, `<sc-for>`, `{{ }}` y la clase `Component` de esos archivos son del lienzo de
diseño y no deben aparecer en el proyecto.

Logos (en los mockups aparecen como `/_blob/...`):
- Institucional: `public/img/logo-vida-nueva.png`.
- Club: `public/img/logo-exploradores.png`.

## Tokens de diseño (definir como variables en `public/css/tokens.css`)

| Token | Valor | Uso |
|---|---|---|
| `--vn-verde` | `#113f32` | Marca: títulos de sección, navbar activo, botones secundarios, íconos principales |
| `--vn-verde-oscuro` | `#0c2f25` | Footer |
| `--vn-verde-medio` | `#1f6f55` | Palabra resaltada del título del hero |
| `--vn-verde-tinte` | `#eef3f0` / `#e6eee9` | Fondos de íconos, etiquetas y espacios para fotos |
| `--vn-ocre-cta` | `#9a6a1c` | Botones de acción principales (texto blanco, contraste 4.7:1) |
| `--vn-ocre` | `#c68b2c` | **Solo detalles**: líneas, bordes decorativos. **Nunca con texto blanco encima** (2.95:1) |
| `--vn-ocre-tinte` | `#f7efe1` | Fondo de íconos ocre |
| `--vn-beige-boton` | `#efe9dd` | Botón suave ("Ver oferta académica") |
| `--vn-hueso` | `#faf8f4` | Fondo del hero y de la página de citas |
| `--vn-hueso-calido` | `#faf7f1` | Fondo de la sección Exploradores |
| `--vn-gris-fondo` | `#f8f9fa` | Secciones alternas |
| `--vn-borde` | `#e8ece9` | Bordes de tarjetas |
| `--vn-texto` | `#1f2a26` (títulos serif `#16241f`) | Texto principal |
| `--vn-texto-suave` | `#4d5a55` / `#5b6662` | Párrafos y etiquetas |
| `--vn-error` | `#a12a1f` sobre `#fdf0ef` | Mensajes de error |

Los colores de Bootstrap (`--bs-primary`, etc.) se sobrescriben en `tokens.css` con estos valores.

## Tipografía (Google Fonts, por CDN)

- **Plus Jakarta Sans** (400–800): todo el sitio.
- **Playfair Display** (700–800): solo el `h1` del hero, las cifras del hero, los títulos de las tarjetas flotantes del hero, el `h1` de la página de citas y el título de confirmación.
- Etiquetas superiores de sección: 13 px, peso 700, MAYÚSCULAS, espaciado 0.08em, color `--vn-ocre-cta`.
- Títulos de sección (`h2`): 36 px, peso 800, color `--vn-verde`.

## Formas y espacios

- Botones en forma de píldora (`border-radius: 999px`), altura mínima 44 px.
- Tarjetas: radio 20 px, borde de 1 px `--vn-borde`, sin sombra. Solo las tarjetas flotantes del hero llevan sombra suave.
- Campos de formulario: altura 48 px, radio 12 px.
- Ancho máximo del contenido: 1240 px. Secciones con 88 px de espacio vertical (56 px en celular).
- Íconos: **Bootstrap Icons** por CDN, de trazo simple y usados con moderación.

## Navegación (navbar de todas las páginas públicas)

`Logo + "Unidad Educativa / Vida Nueva"` · Inicio · Institucional ▾ (Nosotros, Exploradores Vida Nueva, Sucursales) · Admisiones (ancla `#admisiones` del Inicio) · Oferta académica · Anuncios · Contacto · [Trabaja con nosotros] (contorno verde) · [Agendar cita] (ocre)

- Fijo arriba y con fondo blanco.
- En menos de 1100 px se recoge en un menú de hamburguesa (componente collapse de Bootstrap).
- "Agendar cita" aparece **solo** en el navbar, en el botón del hero y en la lista de enlaces del footer.

## Páginas públicas

| Ruta | Página | Tipo |
|---|---|---|
| `/` | Inicio | Mixta |
| `/nosotros` | Nosotros | Estática |
| `/exploradores` | Club Exploradores Vida Nueva | Estática |
| `/sucursales` | Sucursales (Quito y Cojimíes) | Estática |
| `/oferta-academica` | Oferta académica | Estática |
| `/contacto` | Contacto | Estática |
| `/anuncios` | Anuncios vigentes | Dinámica |
| `/citas/agendar` | Agendar cita | Dinámica (AJAX) |
| `/trabaja-con-nosotros` | Ofertas laborales abiertas | Dinámica |
| `/trabaja-con-nosotros/{oferta}` | Detalle de la oferta y formulario de postulación | Dinámica |

## Inicio (orden de secciones, ver `Home.dc.html`)

1. **Hero** (fondo hueso):
   - Etiqueta con ícono; `h1` serif con "excelencia académica" en `--vn-verde-medio`; párrafo.
   - Botones "Agendar una cita" (ocre) y "Ver oferta académica" (beige).
   - Cifras con divisores: **900+ Estudiantes · 50+ Profesionales · 40+ Años de trayectoria**.
   - A la derecha, carrusel de fotos con radio 28 px y dos tarjetas flotantes encima:
     - "Bachillerato técnico — Preparados para el futuro";
     - "Formación cristiana — Valores para la vida".
2. **Carrusel de anuncios:** solo los vigentes con `mostrar_en_carrusel`, con flechas y puntos. Si no hay anuncios, la sección no se muestra.
3. **Tres pilares:** Excelencia académica, Formación en valores, Club de Exploradores.
4. **Oferta académica:** 4 tarjetas con carrusel de fotos (sección `niveles.{nivel}.portada`). Cada tarjeta lleva una etiqueta de edad sobre el título (pequeña, fondo verde tinte, texto verde), un texto breve y el enlace "Conocer más" a la página del nivel (`/oferta-academica/{nivel}`). Cuadrícula de 4 columnas en escritorio, 2 en tableta y 1 en celular, con tarjetas de la misma altura. Las mismas tarjetas se muestran en la página Oferta académica.

   | Nivel | Edad | Texto de la tarjeta |
   |---|---|---|
   | Maternal | 1 a 3 años | Sus primeros pasos fuera de casa, en un ambiente cálido y seguro donde aprenden jugando y se sienten queridos. |
   | Educación Inicial | 3 a 5 años | Juego, curiosidad y descubrimiento para desarrollar el lenguaje, la creatividad y la confianza que necesitan para llegar a la escuela. |
   | Educación General Básica | 5 a 14 años | De Preparatoria a 10.º año aprenden a leer, razonar e investigar, con docentes que acompañan su crecimiento académico y personal. |
   | Bachillerato Técnico | 15 a 17 años | Tres años que los preparan para la universidad y el trabajo, con formación técnica y principios cristianos que guían sus decisiones. |

   Los textos viven en `config/oferta_academica.php` (única fuente para Inicio, Oferta académica y las páginas de nivel).
5. **Admisiones** (`id="admisiones"`, única ubicación del proceso; no hay página `/admisiones`). Textos en `config/admisiones.php`:
   - Etiqueta "Admisiones", título "Así es el proceso de admisión" y bajada "Cuatro pasos para formar parte de la familia Vida Nueva."
   - 4 tarjetas numeradas (el paso 4 con el círculo ocre): Solicita información (con el teléfono de Secretaría como enlace `tel:`), Entrega la documentación, Entrevista y evaluación, Matrícula.
   - Franja de contacto debajo (fondo verde tinte): "¿Tienes dudas sobre la admisión?" y botón píldora de contorno verde con ícono `bi-telephone`: "Llamar a Secretaría · 099 606 6580" (`tel:+593996066580`).
   - El teléfono de Secretaría se define una sola vez en `config/institucion.php` → `secretaria`.
   - Todos los enlaces a Admisiones (navbar, footer, páginas de nivel y Oferta académica) apuntan a `route('inicio') . '#admisiones'`. La sección usa `.vn-seccion--ancla` (`scroll-margin-top: var(--vn-alto-navbar)`) para que el navbar fijo no tape el título.
6. **Exploradores:** fondo hueso cálido, carrusel de fotos del club (sección `exploradores`), texto, etiquetas de actividades y botón verde.
7. **Sucursales:** 2 tarjetas (Quito con la etiqueta "Atiende citas en línea").
8. **Footer** verde oscuro: logo, Institución, Servicios, Contacto, redes y derechos.

Los textos entre [corchetes] en los mockups son datos pendientes que entregará la institución: déjalos como marcadores visibles.

## Carruseles de fotos

Todo espacio de foto del sitio es un carrusel automático: el componente `<x-carrusel-fotos seccion="..." variante="hero|tarjeta|ancha" />`.
No aplica a los logos, a la insignia de Exploradores ni al carrusel de anuncios (este sigue siendo manual, con flechas).

- **Base:** componente Carousel de Bootstrap 5 (ya cargado por CDN), con transición de desvanecido (`carousel-fade`). Sin librerías nuevas.
- **Comportamiento** (módulo `public/js/modulos/carrusel-fotos/`, que se inicializa con `data-carrusel-fotos` y `data-intervalo`):
  - avanza solo cada 5 segundos;
  - desfase: los carruseles de una misma página empiezan en momentos distintos para que no cambien a la vez;
  - se pausa al pasar el mouse o al recibir foco con el teclado;
  - botón de pausar/reanudar discreto en la esquina inferior derecha (`button` con `aria-label` "Pausar" / "Reanudar");
  - con `prefers-reduced-motion` no avanza solo: el botón aparece en "Reanudar".
- **Diseño:** puntos indicadores pequeños, sin flechas (en el hero van en columna sobre el botón de pausa, para que la tarjeta flotante no los tape). Estilos en `public/css/componentes/carrusel-fotos.css`. Nada de CSS ni JS en Blade.
- **Fotos separadas del código:**
  - Archivos en `public/img/fotos/{sección}/`; las secciones anidadas usan subcarpetas (`niveles.maternal.portada` → `public/img/fotos/niveles/maternal/portada/`). Secciones actuales: `hero`, `nosotros`, `exploradores`, `sucursal-quito`, `sucursal-cojimies` y las de cada nivel (ver "Página de nivel").
  - La lista de cada carrusel se define en `config/fotos.php`: `archivo` (ruta dentro de `public/img/fotos`), `alt`, `ancho` y `alto` (tamaño real en píxeles).
  - Mientras una sección no tenga fotos, se muestran 3 diapositivas de marcador ("Foto: {sección} 1/3", 2/3, 3/3) con el estilo de espacio de foto.
  - Con una sola foto se muestra fija, sin puntos ni botón.
- **Rendimiento:** solo la primera foto de cada carrusel carga de inmediato; las demás llevan `loading="lazy"`. Todas llevan `alt`, `width` y `height` para que la página no salte al cargar.
- **Recomendación para las fotos:** JPG o WebP de unos 1600 px de ancho como máximo y menos de 300 KB cada una. Se recortan con `object-fit: cover`, así que el motivo principal debe ir al centro.

## Página de nivel (`/oferta-academica/{nivel}`)

Una sola plantilla (`publico/oferta-academica/nivel.blade.php`) para Maternal, Inicial, Básica y Bachillerato, compuesta por componentes `<x-nivel.*>`.
El contenido sale de `config/oferta_academica.php`; los medios, de `config/fotos.php` → `niveles.{nivel}`. Los bloques que un nivel no tiene no se muestran.
`{nivel}` solo acepta las claves configuradas (`maternal`, `inicial`, `basica`, `bachillerato`); cualquier otro valor responde 404.

**Bloques, en este orden** (visual primero, poco texto):

- **A. Portada** (fondo hueso), dos columnas que se apilan en celular:
  - izquierda: etiqueta de edad, `h1` serif con el nombre del nivel, la frase llamativa (grande) y una bajada de una línea;
  - derecha: carrusel de fotos grande (`niveles.{nivel}.portada`).
- **B. Así aprenden:** 3 ítems en fila (1 columna en celular), cada uno con un ícono de Bootstrap Icons en un círculo y una frase corta. Sin párrafos.
- **C. Etapas** (solo si el nivel tiene): tarjetas compactas con nombre, etiqueta de grado y edad, y una frase.
- **D. Figuras profesionales** (solo Bachillerato): 4 tarjetas, cada una con su carrusel (`niveles.bachillerato.figuras.{figura}`), nombre y una frase.
- **E. Galería:** mosaico de 1 elemento grande y 4 pequeños (2 columnas en celular). Cada elemento es foto o video (`niveles.{nivel}.galeria`); el primer espacio está pensado para un video.
- **F. Valores:** franja verde botella con una sola frase grande en serif, texto blanco y una línea decorativa ocre. En Maternal, una segunda línea pequeña con el mensaje de familia.
- **G. Cierre:** enlace "Ver proceso de admisión" (a la sección `#admisiones` del Inicio) y botones píldora a los otros 3 niveles.

**Regla de oro:** ningún bloque lleva más de 2 líneas de texto seguidas.

**Fotos y videos:**

- Fotos en `public/img/fotos/niveles/{nivel}/{bloque}/` (`portada`, `galeria`).
- Figuras profesionales en `public/img/fotos/niveles/bachillerato/figuras/{figura}/` (`soporte-informatico`, `electromecanica-automotriz`, `mecatronica`, `gestion-financiera-contable`).
- Videos cortos en `public/videos/niveles/{nivel}/`, solo en la galería. Se registran con `'tipo' => 'video'`, `archivo`, `descripcion`, `ancho`, `alto` y, opcional, `poster` (imagen de portada en `public/img/fotos/...`; sin `poster` se muestra el primer cuadro del video).
- Videos con `<video muted loop playsinline>` (`preload="none"` con `poster`; `preload="metadata"` sin él) y botón accesible de pausar/reanudar. El módulo `public/js/modulos/video-galeria/` los reproduce solo mientras están visibles (IntersectionObserver), los pausa al salir de pantalla y no los inicia solo con `prefers-reduced-motion`.
- La CSP permite `media-src 'self'`: los videos se sirven desde el propio sitio, nunca desde servicios externos.
- Sin medios reales, cada espacio muestra un marcador: "Foto: {nivel} – {bloque}" o "Video: {nivel}".

## Agendar cita (ver `Cita.dc.html`)

- Encabezado simple (logo + "Volver al inicio"), título serif e indicador de 4 pasos: Departamento · Fecha y hora · Tus datos · Confirmación.
- Dos columnas: el paso actual (izquierda) y el **Resumen de tu cita** (derecha, se apila en celular).
- **Paso 1:**
  - Sucursal: solo las que tienen `atiende_citas = 1` se pueden elegir; las demás aparecen desactivadas con "Citas en línea próximamente".
  - Departamentos activos de esa sucursal, como tarjetas seleccionables.
- **Paso 2:**
  - Días hábiles hasta `dias_max_anticipacion`. Los días bloqueados aparecen grises como "Cerrado".
  - Turnos con su estado: "2 cupos libres" / "1 cupo libre" (ocre) / "Sin cupo" / "Ya pasó".
  - Días y turnos se consultan por **AJAX sin recargar**.
- **Paso 3:**
  - Campos: tipo y número de identificación, nombres, apellidos, correo, celular, motivo y consentimiento.
  - La validación en el navegador marca los campos en rojo; el servidor valida de nuevo siempre.
- **Paso 4:**
  - Ícono de éxito, código `CIT-AAAA-NNNNNN` y aviso de correo enviado.
  - Texto: "Si no puedes asistir, comunícate con {departamento} al {teléfono}". No hay opción de cancelar.
- Botones "Atrás" y "Continuar"/"Confirmar cita" (ocre). "Continuar" queda desactivado hasta completar el paso.

## Trabaja con nosotros (sin mockup: aplicar el mismo sistema visual)

- **Lista:**
  - Encabezado como el de citas: etiqueta, título serif y párrafo.
  - Tarjetas de oferta con: título, sucursal ("Todas las sucursales" si es NULL), jornada, sueldo o "A convenir", vacantes, fecha de cierre y botón "Ver oferta".
  - Si no hay ofertas abiertas: un estado vacío amable.
- **Detalle:**
  - A la izquierda, la información en bloques como Encuentra Empleo: actividades, perfil (instrucción, área de estudio, experiencia, área de experiencia), requisitos (`requisito_oferta`, marcando los obligatorios) e información adicional.
  - A la derecha (debajo en celular), el formulario de postulación: identificación, nombres, apellidos, correo, teléfono, ciudad, nivel de instrucción, título, años de experiencia, hoja de vida (PDF, máx. 5 MB, con indicación visible) y consentimiento.
- **Confirmación:** mismo estilo que la confirmación de cita, sin código.
