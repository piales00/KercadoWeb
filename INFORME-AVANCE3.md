<!--
  Informe del Avance 3 de Kercado. Sigue la estructura del modelo del curso
  (S18_01 Proyecto Web: especificación de requisitos, análisis, diseño,
  implementación, evaluación, conclusión y bibliografía) e integra y actualiza
  el informe del Avance 2. Los diagramas están en Mermaid; al pasarlo a Docs,
  cada bloque mermaid se exporta como imagen con su número de figura.
  Las marcas [CAPTURA: ...] indican dónde va una captura del sitio.
-->

# Facultad de Ingeniería
## Carrera de Ingeniería de Sistemas e Informática

# TALLER DE PROGRAMACIÓN WEB

# TERCER AVANCE DEL PROYECTO WEB

## KERCADO: DESARROLLO DE UN SITIO WEB DE COMPRA Y VENTA ENTRE RESIDENTES DE UN CONDOMINIO

**Condominio Las Palmas 357 · Chorrillos, Lima**

**Integrantes:**

- Pérez Izquierdo, Piero Alessandro
- Pérez Román, Edgar Paolo
- Yareta Cortez, Francys Diego
- Huánuco Jiménez, Luis Alberto

**Docente:** José Antonio Espinal Teves

Lima – Perú, 2026

---

## ÍNDICE

1. INTRODUCCIÓN
   - 1.1 Presentación y objetivos
   - 1.2 Contexto
   - 1.3 Planteamiento del problema
   - 1.4 Estructura del documento
2. ESPECIFICACIÓN DE REQUISITOS
   - 2.1 Introducción
     - 2.1.1 Propósito
     - 2.1.2 Ámbito
     - 2.1.3 Definiciones, siglas y abreviaturas
     - 2.1.4 Referencias
     - 2.1.5 Visión global
   - 2.2 Descripción general
     - 2.2.1 Perspectiva del producto
     - 2.2.2 Funciones del producto
     - 2.2.3 Características del usuario
     - 2.2.4 Restricciones generales
     - 2.2.5 Supuestos y dependencias
   - 2.3 Requisitos específicos
     - 2.3.1 Requerimientos funcionales
     - 2.3.2 Requerimientos de interfaces externos
     - 2.3.3 Requerimientos de eficiencia
     - 2.3.4 Obligaciones del diseño
     - 2.3.5 Atributos
3. ANÁLISIS
   - 3.1 Introducción
   - 3.2 Diagrama de clases
   - 3.3 Diagrama de casos de uso
4. DISEÑO
   - 4.1 Introducción
   - 4.2 Capa de presentación
   - 4.3 Capa de negocio o lógica de la aplicación
   - 4.4 Capa de persistencia o datos
5. IMPLEMENTACIÓN
   - 5.1 Tecnologías utilizadas en el desarrollo del proyecto
   - 5.2 Descripción del proyecto
6. EVALUACIÓN
   - 6.1 Introducción
   - 6.2 Validación de HTML
   - 6.3 Validación de CSS
   - 6.4 Validación de enlaces
   - 6.5 Validación de la resolución
   - 6.6 Validación de navegadores
   - 6.7 Validación del sitio publicado
   - 6.8 Validación de la seguridad en el acceso a la zona privada y de administración
   - 6.9 Pruebas funcionales
7. CONCLUSIÓN
   - 7.1 Valoración del trabajo realizado
   - 7.2 Posibles ampliaciones
8. BIBLIOGRAFÍA

ANEXO: CAPTURAS DEL SITIO

## ÍNDICE DE FIGURAS

| Figura | Título |
|---|---|
| 1 | Zonas de la interfaz gráfica |
| 2 | Diagrama de clases |
| 3 | Actores del sistema |
| 4 | Casos de uso del visitante |
| 5 | Casos de uso del residente registrado |
| 6 | Casos de uso del residente comprador |
| 7 | Casos de uso del residente vendedor |
| 8 | Casos de uso del administrador |
| 9 | Esquema de la arquitectura de tres capas |
| 10 | Formato de las páginas |
| 11 | Diagrama de navegabilidad del sitio |
| 12 | Capas del proyecto |
| 13 | Estados de un pedido |
| 14 | Diagrama entidad-relación |
| 15 | Sitio publicado en InfinityFree |
| 16 | Esquema de despliegue |
| 17 | Estructura de una petición en el servidor |
| 18 | Tablas de la base de datos en phpMyAdmin |
| 19 | Secuencia del registro de un pedido |
| 20 a 23 | Resultados de las validaciones |
| 24 a 26 | Sitio publicado en InfinityFree |
| 27 a 37 | Capturas del sitio (anexo) |

---

# 1. INTRODUCCIÓN

## 1.1 Presentación y objetivos

Este documento describe el tercer avance del proyecto del curso Taller de Programación Web. El proyecto consiste en el desarrollo de **Kercado**, un sitio web de compra y venta entre los residentes de un mismo condominio, tomando como caso piloto el condominio Las Palmas 357, ubicado en el distrito de Chorrillos, Lima.

La particularidad de Kercado frente a un comercio electrónico convencional es que no existe una tienda ni un vendedor único: un mismo residente puede vender los productos que prepara u ofrece y, al mismo tiempo, comprar los productos de sus vecinos. La cuenta es una sola y el sitio la presenta en secciones complementarias, una de compra y otra de venta, dentro del mismo panel.

El sitio es accesible desde cualquier navegador y presenta una parte pública, con el catálogo de publicaciones y la información del condominio, y una parte privada, a la que acceden los residentes registrados y la administración del condominio. En el primer avance se construyeron la estructura y la presentación de las páginas; en el segundo, el sitio pasó a ser funcional con JavaScript y guardaba la información en el navegador. En este tercer avance **la aplicación se traslada al servidor**: las páginas se generan con PHP, la información se guarda en una base de datos MySQL, la identidad del residente se mantiene con sesiones de PHP y se incorpora la zona de administración del condominio.

### Objetivo general

Desarrollar un sitio web que permita a los residentes de un condominio publicar, buscar y solicitar productos entre ellos, empleando HTML5, CSS3 y JavaScript nativo en el cliente, y PHP 8 con una base de datos MySQL en el servidor, sin frameworks ni bibliotecas externas.

### Objetivos específicos

- Definir los requisitos funcionales del sitio a partir de la forma en que los residentes compran y venden actualmente dentro del condominio.
- Modelar el sistema mediante un diagrama de clases y diagramas de casos de uso que representen a los actores identificados.
- Construir la estructura de las páginas con etiquetas semánticas de HTML5 y una presentación uniforme y adaptable en CSS3.
- Diseñar la arquitectura del sitio en tres capas, presentación, negocio y persistencia, de modo que cada una pueda cambiar sin afectar a las demás.
- Implementar con PHP la generación de las páginas, el procesamiento de los formularios y el control de acceso, con un código modular organizado en una carpeta `app/`.
- Diseñar una base de datos relacional normalizada a partir del diagrama de clases y acceder a ella con PDO mediante consultas preparadas y transacciones.
- Implementar el inicio, el mantenimiento y el cierre de sesión con `$_SESSION`, y diferenciar la vista del residente de la vista de la administración.
- Validar los formularios dos veces: con JavaScript en el navegador, para avisar al instante, y con PHP en el servidor, porque el navegador se puede saltar.
- Aplicar criterios de accesibilidad para que el sitio pueda recorrerse con el teclado y sea comprensible para los lectores de pantalla.
- Evaluar el sitio con el validador del W3C, la verificación de enlaces, la prueba de resoluciones y las pruebas de seguridad del acceso.
- Documentar el código HTML, CSS, JavaScript, PHP y SQL con comentarios que expliquen la función de cada sección y por qué se hizo así.

## 1.2 Contexto

El condominio Las Palmas 357 es un conjunto residencial con más de cinco años de antigüedad y una cantidad de unidades suficiente para que exista un movimiento constante de compra y venta entre vecinos. Varios residentes preparan y venden almuerzos, postres, panadería y bebidas; otros revenden abarrotes o artículos de primera necesidad, y todos ellos son a la vez clientes potenciales de los demás.

Para conocer esta realidad se revisó cómo se realiza hoy la venta interna. Actualmente toda la actividad ocurre en los grupos de WhatsApp del condominio: el vendedor publica una foto y un precio, los interesados responden en el mismo hilo y el acuerdo se cierra por mensaje privado. Sobre esa observación se definieron las funcionalidades que el sitio debe cubrir y el trabajo se distribuyó entre los cuatro integrantes del equipo.

En este tercer avance, antes de escribir código, el equipo acordó un contrato técnico común con los nombres de las tablas, las columnas, las funciones de acceso a los datos y los campos de cada formulario. Sobre ese contrato, cada integrante convirtió sus páginas a PHP de forma independiente, sabiendo de antemano qué funciones y qué datos iba a encontrar.

## 1.3 Planteamiento del problema

El problema que se plantea es la construcción de un sitio web que ordene la compra y venta interna del condominio, que hoy presenta las siguientes deficiencias:

- La oferta no es consultable: un mensaje publicado en el grupo queda sepultado por los mensajes siguientes y el vecino que llega tarde ya no lo ve.
- No existe un catálogo: no hay forma de saber qué se ofrece, a qué precio ni en qué horario sin preguntar en el grupo.
- Los pedidos no dejan registro: el vendedor lleva la cuenta en su memoria o en un cuaderno, y el comprador no tiene ningún comprobante de lo que solicitó.
- La administración del condominio no tiene visibilidad ni control sobre lo que se ofrece dentro de sus instalaciones.
- No hay ninguna verificación de que quien publica sea realmente un residente del condominio.

A grandes rasgos, la funcionalidad del sitio debe ser:

- Mostrar un catálogo público de las publicaciones vigentes, con búsqueda y filtros por categoría y precio.
- Permitir que un visitante solicite su registro como residente y que la administración valide esa solicitud.
- Permitir que un residente publique sus productos y gestione las publicaciones que ha creado.
- Permitir que un residente arme un carrito, registre un pedido a otro residente y haga seguimiento de su estado.
- Permitir que la administración del condominio gestione a los residentes, las categorías y las publicaciones observadas, y supervise los pedidos.

## 1.4 Estructura del documento

El documento está dividido en capítulos que corresponden a las etapas del proceso de desarrollo:

- **Especificación de requisitos:** se plasma una primera visión del proyecto y se señalan los requisitos que el sitio debe cumplir. Respecto del avance anterior, se actualizan el ámbito, las restricciones y los atributos para reflejar que la aplicación ahora se ejecuta en un servidor con base de datos, y se indica qué requerimientos quedaron implementados.
- **Análisis:** se realiza el modelado conceptual de la solución mediante el diagrama de clases y los diagramas de casos de uso. En esta etapa se especifica qué debe hacer la aplicación, pero no cómo debe hacerlo.
- **Diseño:** se transforman los modelos del análisis en una solución para el entorno web. Se describen las tres capas de la arquitectura: la de presentación, con el formato de las páginas y la navegación; la de negocio, con la organización del código PHP y JavaScript; y la de persistencia, con el diagrama entidad-relación de la base de datos.
- **Implementación:** se presentan las tecnologías empleadas y se describe el proyecto capa por capa, tomando como ejemplo la página del carrito y la capa de acceso a los datos.
- **Evaluación:** se comprueba la calidad del sitio con el validador del W3C, la verificación de enlaces, las pruebas de resolución y navegadores, y las pruebas de seguridad del acceso.

El documento cierra con las conclusiones, las posibles ampliaciones, la bibliografía y un anexo con las capturas de las páginas.

---

# 2. ESPECIFICACIÓN DE REQUISITOS

## 2.1 Introducción

### 2.1.1 Propósito

El propósito de la especificación de requisitos es definir cuáles son los requerimientos que debe cumplir el sitio web que se va a desarrollar y describir la funcionalidad disponible para cada tipo de usuario a lo largo de la aplicación.

### 2.1.2 Ámbito

El desarrollo del sitio web está orientado a ofrecer los contenidos y las funcionalidades que permiten a un visitante conocer la oferta de productos del condominio, a un residente registrado publicar sus propios productos y solicitar los de sus vecinos, y a la administración del condominio controlar quién participa y qué se ofrece. Se distinguen, por tanto, dos partes: la pública y la privada. La parte pública es accesible por cualquier visitante y contiene el catálogo de publicaciones y la información general del condominio. La parte privada es de uso exclusivo de los residentes registrados y de la administración, y contiene el panel del residente, la publicación de productos, el carrito, los pedidos y la administración de la plataforma.

Queda fuera del ámbito del proyecto el procesamiento de cobros. **Kercado no cobra ni transfiere dinero:** el pago se acuerda y se realiza directamente entre los residentes, y el sitio únicamente registra el método de pago elegido (efectivo contra entrega, Yape o Plin). Tampoco forma parte del ámbito la entrega de los productos, que se realiza entre unidades del mismo condominio.

Este tercer avance se implementa como una aplicación web con servidor. El navegador muestra las páginas que genera PHP y ejecuta el JavaScript de interfaz; el servidor procesa los formularios, controla la sesión y guarda la información en una base de datos MySQL. El sitio funciona igual en un servidor local con XAMPP y en el hosting gratuito InfinityFree, donde se publica.

### 2.1.3 Definiciones, siglas y abreviaturas

- **Marketplace:** sitio web que reúne la oferta de varios vendedores independientes en un mismo catálogo, sin que el sitio sea propietario de los productos.
- **Hiperlocal:** ámbito de operación reducido a un espacio geográfico muy pequeño; en este caso, un único condominio.
- **Residente:** propietario o inquilino de una unidad del condominio que ha registrado una cuenta en el sitio y puede comprar y vender.
- **Publicación:** producto ofrecido por un residente, con su precio, stock, categoría, horario e imágenes.
- **Carrito:** conjunto temporal de publicaciones que el comprador ha seleccionado y que aún no ha confirmado como pedido. Se guarda en la sesión del servidor.
- **Pedido:** solicitud de compra confirmada, dirigida a un residente vendedor, con un código de identificación (por ejemplo `KC-0135`) y un estado.
- **Panel:** página privada que reúne la actividad de compra y de venta del residente conectado.
- **Sesión:** periodo durante el cual un residente permanece identificado en el sitio, desde que inicia sesión hasta que la cierra. En PHP se mantiene con `$_SESSION` y una cookie con el identificador de sesión.
- **Cookie:** pequeño dato que el servidor pide guardar al navegador y que este reenvía en cada petición. Kercado usa la cookie de sesión y una cookie opcional para recordar el correo.
- **HTML5:** lenguaje de marcado con el que se describe la estructura y el contenido de las páginas web.
- **CSS3:** lenguaje de hojas de estilo con el que se define la presentación de un documento HTML.
- **JavaScript:** lenguaje de programación que interpreta el navegador y con el que se implementa el comportamiento de la interfaz.
- **DOM:** modelo de objetos del documento; representación en memoria de la página con la que interactúa JavaScript.
- **PHP:** lenguaje interpretado en el servidor que genera las páginas y procesa los formularios.
- **SQL:** lenguaje de consulta estructurado con el que se crean y consultan las tablas de la base de datos.
- **MySQL / MariaDB:** sistema gestor de bases de datos relacional donde se guarda la información del sitio. MariaDB es la variante libre que incluye XAMPP.
- **PDO:** PHP Data Objects, la interfaz de PHP para conectarse a bases de datos que permite usar consultas preparadas.
- **Consulta preparada:** consulta SQL en la que los datos del usuario viajan separados del texto de la consulta, lo que impide la inyección SQL.
- **Transacción:** conjunto de operaciones sobre la base de datos que se confirman todas juntas (`COMMIT`) o se deshacen todas (`ROLLBACK`).
- **CSRF:** falsificación de petición en sitios cruzados; ataque en el que otra página envía un formulario en nombre del usuario. Se evita con un token secreto por sesión.
- **XSS:** inyección de código en la página a través de datos escritos por el usuario. Se evita escapando todo lo que se imprime.
- **Hash de contraseña:** resultado irreversible de aplicar una función criptográfica a la contraseña; el sitio guarda el hash y nunca la contraseña.
- **PRG (Post/Redirect/Get):** patrón en el que, después de procesar un formulario, el servidor redirige a otra página para que recargar no repita la acción.
- **Plantilla (template):** elemento de HTML5 cuyo contenido no se muestra y que JavaScript copia para generar elementos repetidos.
- **Etiqueta semántica:** etiqueta de HTML5 que describe el significado del bloque que delimita, como header, nav, main, section, article, aside y footer.
- **WAI-ARIA:** conjunto de atributos que describen a los lectores de pantalla el papel y el estado de los elementos de la página.
- **XAMPP:** paquete que instala en una computadora el servidor Apache, PHP, MariaDB y phpMyAdmin para trabajar en local.
- **InfinityFree:** servicio de alojamiento web gratuito con PHP y MySQL donde se publica el sitio.

### 2.1.4 Referencias

- ANSI/IEEE Std. 830. Guía del IEEE para la especificación de requerimientos software.
- W3C. HTML Living Standard y CSS Snapshot, especificaciones oficiales del lenguaje de marcado y de las hojas de estilo.
- W3C. Web Content Accessibility Guidelines (WCAG) 2.1 y WAI-ARIA 1.2.
- PHP Group. Manual de PHP (php.net/manual), capítulos de PDO, sesiones y funciones de contraseñas.
- MariaDB Foundation. Documentación de MariaDB / MySQL.
- OWASP. Guías de prevención de inyección SQL, XSS y CSRF.
- MDN Web Docs. Documentación de referencia de HTML, CSS y JavaScript.
- Apuntes y material del curso Taller de Programación Web (sesiones 11 a 15: JavaScript, PHP, base de datos, sesiones y cookies, carrito de compras).
- Buendía García, F. *Una guía para la realización y supervisión de proyectos final de carrera en el ámbito de la web*. Editorial Universidad Politécnica de Valencia.

### 2.1.5 Visión global

A continuación se realiza la descripción general del sistema, abarcando sus funciones principales, características del usuario, restricciones aplicables, y los supuestos y dependencias considerados. Posteriormente, se expone una especificación detallada de los requisitos detectados.

## 2.2 Descripción general

### 2.2.1 Perspectiva del producto

Kercado es un producto nuevo y autónomo: no sustituye ni se integra a ningún sistema existente del condominio. Se accede a él desde cualquier sistema operativo que cuente con un navegador web actualizado. El sitio no es una tienda con un vendedor único, sino un intermediario de información entre residentes: publica la oferta, ordena las solicitudes y deja constancia de ellas, mientras que el acuerdo económico y la entrega quedan en manos de los propios vecinos.

### 2.2.2 Funciones del producto

A continuación se muestran las funciones que conforman la aplicación, según el tipo de usuario que se encuentre conectado. El estado de implementación de cada una se resume al final del apartado 2.3.1.

**Visitante**

- **Consultar catálogo de publicaciones:** se muestra el listado de publicaciones activas del condominio con su imagen, título, precio y categoría.
- **Buscar y filtrar publicaciones:** se ofrece un cuadro de búsqueda y filtros por categoría, rango de precio y orden.
- **Ver detalle de una publicación:** se muestra su descripción completa, su galería de imágenes, su stock, su horario y los datos del residente que la ofrece.
- **Consultar información del condominio:** se muestran la presentación de Kercado, cómo funciona, los métodos de pago, las reglas de convivencia, las preguntas frecuentes y los datos de contacto de la administración.
- **Registrarse como residente:** se muestra un formulario en el que el visitante declara sus datos personales y su unidad para solicitar una cuenta.
- **Iniciar sesión:** se muestra un formulario con correo y contraseña para acceder a la parte privada.

**Residente registrado**

- **Consultar panel del residente:** se muestra una pantalla que reúne los pedidos realizados, los pedidos recibidos y las publicaciones propias.
- **Consultar y editar perfil:** se muestran los datos del residente conectado y se permite actualizar los datos de contacto y la contraseña.
- **Cerrar sesión:** se muestra un botón que cierra la sesión y redirige a la página de inicio.

**Residente comprador**

- **Agregar publicación al carrito:** se indica una cantidad y la publicación se incorpora al carrito.
- **Modificar el carrito:** se permite cambiar las cantidades o retirar líneas, recalculando el total.
- **Registrar pedido:** se confirma el contenido del carrito, se generan los pedidos agrupados por vendedor y se obtiene un código por cada uno.
- **Seleccionar método de pago:** se elige entre efectivo contra entrega, Yape o Plin, y el método queda registrado en el pedido.
- **Consultar estado de sus pedidos:** se muestra una tabla con los pedidos del residente y su estado.
- **Calificar una compra:** sobre un pedido ya entregado se registra un puntaje y un comentario.

**Residente vendedor**

- **Publicar producto:** se muestra un formulario con los datos y la foto del producto.
- **Modificar publicación:** se listan las publicaciones propias y se permite actualizar los datos de la seleccionada.
- **Dar de baja una publicación:** se retira del catálogo una publicación propia sin eliminar su historial de pedidos.
- **Consultar pedidos recibidos:** se muestra una tabla con los pedidos que otros residentes le han dirigido.
- **Actualizar estado del pedido:** se cambia el estado de un pedido recibido para informar su avance al comprador.

**Administrador**

- **Validar solicitud de registro:** se revisan las solicitudes pendientes y se activan según el padrón del condominio.
- **Dar de baja un residente:** se desactiva la cuenta de un residente y pierde el acceso.
- **Gestionar categorías:** se registran, modifican y eliminan las categorías del catálogo.
- **Moderar publicaciones:** se retiran del catálogo las publicaciones que incumplen el reglamento.
- **Consultar reportes del condominio:** se muestran cifras de la actividad de la plataforma.

### 2.2.3 Características del usuario

Se puede diferenciar entre dos tipos de usuarios: los no registrados y los registrados. Dentro de los registrados se distinguen, además, los roles que puede asumir cada uno.

**Visitante.** Usuario que accede al sitio sin identificarse. Solo tiene acceso al catálogo público y a la información general del condominio. No se le supone ningún conocimiento técnico previo.

**Residente registrado.** Residente del condominio cuya solicitud de registro ha sido validada por la administración. Accede a la parte privada mediante correo y contraseña. Es un usuario adulto, con manejo básico de aplicaciones móviles y de mensajería, pero no necesariamente familiarizado con plataformas de comercio electrónico, por lo que la interfaz debe ser simple y con un número reducido de pasos.

**Residente comprador y residente vendedor.** No son personas distintas, sino los dos roles que asume un mismo residente registrado. La cuenta es única: el residente compra desde el catálogo y vende desde sus publicaciones, y ambos roles conviven en el mismo panel. Esta es la característica que distingue a Kercado de una tienda virtual convencional.

**Administrador.** Miembro de la administración o de la junta de propietarios del condominio. Se encarga de validar a los residentes, mantener las categorías, moderar las publicaciones y supervisar los pedidos. No compra ni vende. En la base de datos es un residente con rol `admin`. Se le supone un manejo de computadora mayor que el del residente promedio.

### 2.2.4 Restricciones generales

- Al tratarse de una aplicación web, se requiere un equipo con un navegador actualizado y una conexión a Internet básica.
- El sitio debe construirse únicamente con HTML5, CSS3, JavaScript nativo y PHP 8. No está permitido el uso de bibliotecas ni de frameworks de terceros, como Bootstrap, Tailwind, jQuery, React o Laravel, ni de preprocesadores de estilos.
- La información se guarda en una base de datos MySQL o MariaDB, a la que se accede únicamente mediante PDO.
- El sitio debe funcionar sin cambios tanto en `http://localhost/kercado/` (XAMPP) como en la raíz del hosting (InfinityFree). Por eso todas las páginas públicas están en la raíz del proyecto, los enlaces son relativos y lo único que cambia entre ambos entornos es el archivo `app/config.php`.
- El script de la base de datos no crea la base: en InfinityFree la base se crea desde el panel del hosting y luego se importan las tablas.
- El uso de la plataforma queda restringido a los residentes de un mismo condominio; el registro de un usuario externo no es válido aunque el formulario se complete correctamente.

### 2.2.5 Supuestos y dependencias

La aplicación se ejecuta con independencia del hardware y del sistema operativo del usuario, por lo que ofrece un soporte multiplataforma. Las dependencias que se consideran son las siguientes:

- Se supone que el condominio cuenta con un padrón actualizado de unidades y residentes que permite a la administración validar las solicitudes de registro.
- Se supone que la entrega de los productos se realiza dentro del condominio y que el pago se acuerda directamente entre los residentes.
- El sitio depende de un servidor con PHP 8 y la extensión PDO MySQL, y de una base de datos MySQL o MariaDB con codificación `utf8mb4`.
- El navegador debe aceptar cookies para mantener la sesión. Si JavaScript está desactivado, el sitio sigue funcionando: los formularios se validan en el servidor, los filtros del catálogo se envían por la dirección y las pestañas del panel son enlaces.
- El diseño de la interfaz se desarrolla y comprueba principalmente en un navegador basado en Chromium, por lo que se verifica de forma expresa que la presentación se mantenga en los demás navegadores considerados.

## 2.3 Requisitos específicos

### 2.3.1 Requerimientos funcionales

A continuación se describen las funciones que ofrece el sitio web, clasificadas según el tipo de usuario que accede al servicio. En la fila *Página* se indica el archivo que la implementa.

#### Visitante

El visitante puede recorrer el catálogo público del condominio, consultar el detalle de cualquier publicación y solicitar su registro para acceder a la parte privada.

| Apartado | Descripción |
|---|---|
| Título | Consultar catálogo de publicaciones |
| Propósito | Ver los productos que los residentes ofrecen en el condominio. |
| Entrada | - |
| Proceso | Se consultan en la base de datos las publicaciones activas de residentes activos y se muestran en tarjetas con imagen, título, precio, categoría y unidad del vendedor. |
| Salida | Listado de publicaciones activas, de la más reciente a la más antigua. |
| Página | `catalogo.php` |

| Apartado | Descripción |
|---|---|
| Título | Buscar y filtrar publicaciones |
| Propósito | Reducir el catálogo a las publicaciones que interesan al visitante. |
| Entrada | Texto de búsqueda, categoría, precio mínimo, precio máximo y orden. |
| Proceso | Los criterios viajan por la dirección (`catalogo.php?q=&categoria=&min=&max=&orden=`). PHP valida que los precios sean números positivos y que el mínimo no supere al máximo, y consulta las publicaciones cuyo título, descripción o categoría contienen el texto, dentro de la categoría y el rango indicados. |
| Salida | Listado filtrado con el número de resultados, o aviso de que no se encontraron resultados. |
| Página | `catalogo.php` |

| Apartado | Descripción |
|---|---|
| Título | Ver detalle de una publicación |
| Propósito | Conocer la información completa de un producto antes de comprarlo. |
| Entrada | Identificador de la publicación (`producto.php?id=`). |
| Proceso | Se recupera la publicación y se muestran su galería de imágenes, descripción, precio, stock, horario y datos del residente vendedor. Si no existe o no está activa, se responde con el código 404 y un mensaje. |
| Salida | Ficha de la publicación. |
| Página | `producto.php` |

| Apartado | Descripción |
|---|---|
| Título | Consultar información del condominio |
| Propósito | Conocer cómo funciona la plataforma, sus reglas y los datos del condominio. |
| Entrada | - |
| Proceso | Se muestran las secciones Qué es Kercado, Cómo funciona, Métodos de pago, Preguntas frecuentes, Reglas de convivencia, Nosotros y la presentación en audio, además de los productos más recientes. |
| Salida | Página de inicio. |
| Página | `index.php` |

| Apartado | Descripción |
|---|---|
| Título | Registrarse como residente |
| Propósito | Solicitar una cuenta para comprar y vender dentro del condominio. |
| Entrada | Nombres, apellidos, correo, celular, torre, número de departamento, contraseña, confirmación y aceptación del reglamento. |
| Proceso | Se validan los campos en el navegador y otra vez en el servidor: correo con formato válido y no registrado, celular de nueve dígitos que empieza con 9, torre de la A a la D, departamento del 101 al 1204 y contraseña de ocho o más caracteres con letras y números. La contraseña se guarda como hash y la solicitud queda en estado Pendiente. |
| Salida | Aviso de solicitud registrada o mensajes de error debajo de cada campo, conservando lo escrito. |
| Página | `registro.php` |

| Apartado | Descripción |
|---|---|
| Título | Iniciar sesión |
| Propósito | Acceder a la zona privada de la aplicación. |
| Entrada | Correo, contraseña y la opción de recordar el correo. |
| Proceso | Se comprueba la contraseña contra el hash guardado, que la cuenta exista y que esté activa. Si es correcto, se regenera el identificador de sesión y se guarda el residente en la sesión. Si se marcó la opción, el correo se guarda en una cookie por 30 días. |
| Salida | Acceso a la página desde la que se pidió el ingreso, o aviso de datos incorrectos, de cuenta pendiente o de cuenta inactiva. |
| Página | `registro.php` |

#### Residente registrado

Las funciones de este apartado son comunes a todo residente que ha iniciado sesión, con independencia de que en ese momento actúe como comprador o como vendedor.

| Apartado | Descripción |
|---|---|
| Título | Consultar panel del residente |
| Propósito | Reunir en una sola pantalla la actividad de compra y de venta del residente. |
| Entrada | - |
| Proceso | Se muestran el nombre y la unidad del residente, cifras de su actividad y tres pestañas: Mis compras, Mis ventas y Mis publicaciones. La pestaña activa viaja en la dirección (`panel.php?pestana=`). |
| Salida | Panel con las secciones de compra y de venta. |
| Página | `panel.php` |

| Apartado | Descripción |
|---|---|
| Título | Consultar y editar perfil |
| Propósito | Mantener actualizados los datos personales y de contacto. |
| Entrada | Nombres, apellidos, teléfono y contraseña. |
| Proceso | Se muestran los datos actuales y se validan los nuevos valores. La torre y el departamento no son editables por el residente. |
| Salida | Confirmación de datos actualizados. |
| Página | Pendiente (sección 7.2) |

| Apartado | Descripción |
|---|---|
| Título | Cerrar sesión |
| Propósito | Salir de la zona privada de la aplicación. |
| Entrada | - |
| Proceso | Solo se acepta por un formulario POST con su token. Se vacía la sesión, se borra la cookie de sesión y se destruye la sesión en el servidor. |
| Salida | Página de inicio con el aviso de sesión cerrada. |
| Página | `salir.php` (botón Salir de la cabecera) |

#### Residente comprador

Corresponden al rol de compra del residente conectado, desde la selección de productos hasta el seguimiento del pedido.

| Apartado | Descripción |
|---|---|
| Título | Agregar publicación al carrito |
| Propósito | Reservar una cantidad de un producto antes de confirmar el pedido. |
| Entrada | Cantidad solicitada. |
| Proceso | Se verifica que haya una sesión iniciada, que la publicación esté activa, que no sea del propio residente y que la cantidad, sumada a la que ya tiene en el carrito, no supere el stock. El carrito se guarda en `$_SESSION`. |
| Salida | Aviso de producto agregado y contador de la cabecera actualizado, o aviso del motivo por el que no se pudo agregar. |
| Página | `producto.php` |

| Apartado | Descripción |
|---|---|
| Título | Modificar el carrito |
| Propósito | Corregir las cantidades o quitar productos antes de confirmar el pedido. |
| Entrada | Nueva cantidad o eliminación de la línea. |
| Proceso | Se recalculan el subtotal de cada línea, el total por vendedor y el total del carrito con los precios de la base de datos. Quitar un producto y vaciar el carrito piden confirmación. |
| Salida | Carrito actualizado. |
| Página | `carrito.php` |

| Apartado | Descripción |
|---|---|
| Título | Registrar pedido |
| Propósito | Convertir el contenido del carrito en pedidos dirigidos a los residentes vendedores. |
| Entrada | Contenido del carrito y método de pago elegido. |
| Proceso | Dentro de una transacción, se bloquea cada publicación, se comprueba otra vez el stock, se agrupa el carrito por vendedor y por cada vendedor se crea un pedido con su detalle y su pago, se descuenta el stock y se confirma. Si algo falla, no se registra nada. |
| Salida | Aviso con los códigos de los pedidos y redirección a Mis compras. |
| Página | `carrito.php` |

| Apartado | Descripción |
|---|---|
| Título | Seleccionar método de pago |
| Propósito | Indicar cómo pagará el comprador al residente vendedor. |
| Entrada | Método de pago: efectivo contra entrega, Yape o Plin. |
| Proceso | Se registra el método en la tabla de pagos con estado Por pagar. El sitio no procesa cobros. |
| Salida | Pedido con el método de pago registrado. |
| Página | `carrito.php` |

| Apartado | Descripción |
|---|---|
| Título | Consultar estado de sus pedidos |
| Propósito | Hacer seguimiento a los pedidos realizados. |
| Entrada | - |
| Proceso | Se recuperan los pedidos del residente con su vendedor, detalle y pago, y se muestran en una tabla con código, fecha, vendedor, total, método y estado del pago, estado del pedido y detalle desplegable. |
| Salida | Tabla de pedidos con los estados Pendiente, Aceptado, En preparación, Entregado o Cancelado. |
| Página | `panel.php?pestana=compras` |

| Apartado | Descripción |
|---|---|
| Título | Calificar una compra |
| Propósito | Registrar la opinión del comprador sobre un pedido entregado. |
| Entrada | Puntaje de 1 a 5 y comentario. |
| Proceso | Se verifica que el pedido esté Entregado y que no tenga calificación, y se registra. |
| Salida | Confirmación de calificación registrada. |
| Página | Pendiente (sección 7.2) |

#### Residente vendedor

Corresponden al rol de venta del mismo residente conectado: la gestión de sus publicaciones y la atención de los pedidos que recibe.

| Apartado | Descripción |
|---|---|
| Título | Publicar producto |
| Propósito | Ofrecer un producto al resto de residentes del condominio. |
| Entrada | Nombre, descripción, categoría, precio, unidades disponibles, horario de entrega y foto. |
| Proceso | Se valida en el navegador y en el servidor: nombre de 3 a 80 caracteres, descripción de 10 a 500, precio mayor a 0 y hasta S/ 9 999, unidades enteras de 1 a 999, horario de hasta 40 caracteres y una categoría existente. La foto se valida por su contenido (JPG, PNG o WEBP, hasta 2 MB) y se guarda en `uploads/` con un nombre aleatorio. |
| Salida | Aviso de publicación creada y redirección a su ficha, o mensajes de error debajo de cada campo. |
| Página | `publicar.php` |

| Apartado | Descripción |
|---|---|
| Título | Modificar publicación |
| Propósito | Actualizar los datos de un producto ya publicado. |
| Entrada | Los mismos datos de la publicación. |
| Proceso | Se cargan los datos actuales de una publicación propia y se validan los nuevos valores. |
| Salida | Confirmación de publicación actualizada. |
| Página | Pendiente (sección 7.2) |

| Apartado | Descripción |
|---|---|
| Título | Dar de baja una publicación |
| Propósito | Retirar del catálogo un producto que ya no se ofrece. |
| Entrada | Confirmación del residente. |
| Proceso | Se comprueba que la publicación sea del residente conectado, se pide confirmación y su estado pasa a Baja. Los pedidos anteriores conservan el título y el precio pactado. |
| Salida | Aviso de baja de la publicación. |
| Página | `panel.php?pestana=publicaciones` |

| Apartado | Descripción |
|---|---|
| Título | Consultar pedidos recibidos |
| Propósito | Conocer los pedidos que otros residentes le han realizado. |
| Entrada | - |
| Proceso | Se recuperan los pedidos dirigidos al residente con su comprador, detalle y pago. |
| Salida | Tabla de pedidos recibidos. |
| Página | `panel.php?pestana=ventas` |

| Apartado | Descripción |
|---|---|
| Título | Actualizar estado del pedido |
| Propósito | Informar al comprador el avance de su pedido. |
| Entrada | Nuevo estado del pedido y, si se cancela, el motivo. |
| Proceso | Solo el vendedor del pedido puede cambiarlo y solo hacia los estados permitidos (figura 13). Cancelar exige un motivo, devuelve el stock y anula el pago; Entregado marca el pago como Pagado. Todo en una transacción. |
| Salida | Aviso del cambio de estado o del motivo por el que no se pudo hacer. |
| Página | `panel.php?pestana=ventas` |

#### Administrador

El administrador del condominio no compra ni vende; su función es controlar quién participa en la plataforma y qué se ofrece en ella.

| Apartado | Descripción |
|---|---|
| Título | Validar solicitud de registro |
| Propósito | Asegurar que solo residentes del condominio usen la plataforma. |
| Entrada | Decisión de activar la cuenta. |
| Proceso | Se listan los residentes con su torre, departamento, teléfono y fecha de registro, con un filtro por estado. La administración contrasta la unidad con el padrón y pulsa Activar. |
| Salida | Cuenta activa; desde ese momento el residente puede ingresar. |
| Página | `admin.php?pestana=residentes` |

| Apartado | Descripción |
|---|---|
| Título | Dar de baja un residente |
| Propósito | Retirar el acceso a un residente que dejó el condominio o incumplió las reglas. |
| Entrada | Confirmación de la administración. |
| Proceso | El estado del residente pasa a Inactivo. Como la sesión se vuelve a leer de la base en cada petición, pierde el acceso al instante y sus publicaciones dejan de mostrarse. La administración no puede desactivar su propia cuenta. |
| Salida | Aviso de la baja. |
| Página | `admin.php?pestana=residentes` |

| Apartado | Descripción |
|---|---|
| Título | Gestionar categorías |
| Propósito | Mantener ordenado el catálogo del condominio. |
| Entrada | Código, nombre y descripción de la categoría. |
| Proceso | Se permite crear, editar y eliminar categorías. Al eliminar una categoría, sus publicaciones no se borran: quedan sin categoría. |
| Salida | Aviso de la operación realizada. |
| Página | `admin.php?pestana=categorias` |

| Apartado | Descripción |
|---|---|
| Título | Moderar publicaciones |
| Propósito | Retirar publicaciones que incumplan el reglamento del condominio. |
| Entrada | Nuevo estado de la publicación. |
| Proceso | Se listan todas las publicaciones en cualquier estado y se cambian entre Activa, Observada y Baja. Solo las Activa aparecen en el catálogo. |
| Salida | Publicación retirada o restituida en el catálogo. |
| Página | `admin.php?pestana=publicaciones` |

| Apartado | Descripción |
|---|---|
| Título | Consultar reportes del condominio |
| Propósito | Contar con información agregada de la actividad de la plataforma. |
| Entrada | - |
| Proceso | Se muestra un resumen con los residentes por validar, las publicaciones activas y el número de pedidos en cada estado, y la lista completa de pedidos con comprador, vendedor, total, pago y detalle. |
| Salida | Resumen y tabla de pedidos. |
| Página | `admin.php` (resumen y pestaña Pedidos) |

#### Estado de implementación de los requerimientos

| Requerimiento | Actor | Página | Avance 2 | Avance 3 |
|---|---|---|---|---|
| Consultar catálogo de publicaciones | Visitante | `catalogo.php` | Implementado | Implementado |
| Buscar y filtrar publicaciones | Visitante | `catalogo.php` | Implementado | Implementado |
| Ver detalle de una publicación | Visitante | `producto.php` | Implementado | Implementado |
| Consultar información del condominio | Visitante | `index.php` | Implementado | Implementado |
| Registrarse como residente | Visitante | `registro.php` | Implementado | Implementado |
| Iniciar sesión | Visitante | `registro.php` | Implementado | Implementado |
| Consultar panel del residente | Residente | `panel.php` | Implementado | Implementado |
| Consultar y editar perfil | Residente | - | Pendiente | Pendiente |
| Cerrar sesión | Residente | `salir.php` | Implementado | Implementado |
| Agregar publicación al carrito | Comprador | `producto.php` | Implementado | Implementado |
| Modificar el carrito | Comprador | `carrito.php` | Implementado | Implementado |
| Registrar pedido | Comprador | `carrito.php` | Implementado | Implementado |
| Seleccionar método de pago | Comprador | `carrito.php` | Implementado | Implementado |
| Consultar estado de sus pedidos | Comprador | `panel.php` | Implementado | Implementado |
| Calificar una compra | Comprador | - | Pendiente | Pendiente |
| Publicar producto | Vendedor | `publicar.php` | Implementado | Implementado, ahora con foto subida |
| Modificar publicación | Vendedor | - | Pendiente | Pendiente |
| Dar de baja una publicación | Vendedor | `panel.php` | Implementado | Implementado |
| Consultar pedidos recibidos | Vendedor | `panel.php` | Implementado | Implementado |
| Actualizar estado del pedido | Vendedor | `panel.php` | Implementado | Implementado |
| Validar solicitud de registro | Administrador | `admin.php` | Pendiente | **Implementado** |
| Dar de baja un residente | Administrador | `admin.php` | Pendiente | **Implementado** |
| Gestionar categorías | Administrador | `admin.php` | Pendiente | **Implementado** |
| Moderar publicaciones | Administrador | `admin.php` | Pendiente | **Implementado** |
| Consultar reportes del condominio | Administrador | `admin.php` | Pendiente | **Parcial**: resumen por estado, sin rango de fechas ni productos más vendidos |

En total quedaron implementados **veintiuno de los veinticinco requerimientos**, uno de forma parcial y tres pendientes. Respecto del avance anterior se suman los cuatro del administrador, que no podían existir sin un servidor, porque en el navegador de un residente no hay forma de que otra persona apruebe su cuenta.

### 2.3.2 Requerimientos de interfaces externos

#### 2.3.2.1 Interfaces de usuario

La figura 1 muestra las zonas que conforman la interfaz gráfica. La distribución se mantiene en todas las páginas, porque la cabecera y el pie salen de un único archivo, `app/plantilla.php`.

```mermaid
flowchart TB
    subgraph Página
      direction TB
      A["Cabecera: logotipo · buscador · carrito con contador · cuenta (Ingresar u Hola + Salir)"]
      B["Menú: Inicio · Catálogo · Mi panel · Carrito · Registro o Administración"]
      subgraph Contenido["Contenido (main)"]
        direction LR
        C["Zona lateral (catálogo): categorías y filtros"]
        D["Zona principal: tarjetas, ficha, carrito, formularios o tablas"]
      end
      E["Pie: Kercado · administración · reglamento · integrantes · redes sociales"]
    end
    F["Avisos flotantes (aria-live)"] -.-> Contenido
    G["Botón de ayuda: chat"] -.-> Contenido
```

*Figura 1. Zonas de la interfaz gráfica*

La zona de cabecera contiene el logotipo, que redirige a la página de inicio, el cuadro de búsqueda, el enlace al carrito con el número de productos que contiene y el acceso a la cuenta. El acceso a la cuenta muestra el botón Ingresar o, si hay una sesión iniciada, el saludo con el nombre del residente y el botón Salir. Debajo está el menú; a la cuenta de la administración se le agrega el enlace Administración. La zona lateral, presente en el catálogo, contiene las categorías y los filtros. La zona de contenido es la única que cambia entre páginas. El pie contiene los datos de la administración, el reglamento, los integrantes y los íconos de redes sociales. Los avisos que confirman una acción aparecen durante unos segundos y desaparecen solos, y el botón Ayuda abre el chat con las preguntas frecuentes.

#### 2.3.2.2 Interfaces hardware

Al tratarse de una aplicación web, se podrá visualizar sobre cualquier equipo de escritorio o dispositivo móvil, sin requerir hardware específico.

#### 2.3.2.3 Interfaces software

Del lado del usuario, la aplicación funciona en cualquier navegador web actualizado con cookies habilitadas. Del lado del servidor, requiere Apache con PHP 8 y la extensión PDO MySQL, y una base de datos MySQL o MariaDB. En local se usa XAMPP y en producción InfinityFree.

#### 2.3.2.4 Interfaces de comunicaciones

Las comunicaciones se efectúan con el protocolo HTTP sobre TCP/IP, y con HTTPS en el despliegue publicado, de modo que las credenciales viajen cifradas. Las consultas que no modifican datos (catálogo, ficha, pestañas) usan el método GET, y todas las acciones que modifican datos usan POST con un token CSRF.

### 2.3.3 Requerimientos de eficiencia

El sitio debe cargar y responder con fluidez en equipos de gama media y en conexiones domésticas. Para ello se limita el peso de las imágenes, se emplea una única hoja de estilos común a todas las páginas y se evita el uso de bibliotecas externas. En el servidor, cada petición abre una sola conexión a la base de datos, y los listados cargan las imágenes, los vendedores y los detalles de todas las filas en una consulta por tabla, en lugar de una consulta por fila.

En cuanto a la presentación, el sitio se diseña para una resolución de referencia de 1366×768 píxeles y se comprueba que siga siendo legible y utilizable en 768 y 375 píxeles, reorganizando las zonas en una sola columna y reemplazando el menú por un botón desplegable (sección 6.5).

### 2.3.4 Obligaciones del diseño

#### 2.3.4.1 Estándares cumplidos

Las páginas se generan siguiendo el estándar HTML5 del W3C, con etiquetas semánticas para la cabecera, la navegación, el contenido principal, las secciones y el pie de página. La presentación se define íntegramente con CSS3 en una hoja de estilos externa, sin estilos en línea. El comportamiento del cliente se implementa con JavaScript nativo en archivos externos, asociando los eventos desde JavaScript. Se siguen las pautas WCAG 2.1 y los atributos WAI-ARIA donde el HTML no basta. El código PHP es procedural y modular, todas las consultas SQL son preparadas y todo dato impreso se escapa. El código se entrega comentado y el idioma de presentación es el castellano.

#### 2.3.4.2 Limitaciones hardware

Al tratarse de una aplicación web no se requiere un hardware específico. El servidor que aloje el sitio debe permanecer conectado a Internet, ya que atiende las peticiones de los residentes.

### 2.3.5 Atributos

#### 2.3.5.1 Seguridad

El acceso a la parte privada está sujeto a la identificación del usuario mediante correo y contraseña, y **se controla en el servidor**: las páginas del panel, del carrito y de publicación empiezan con `exigirSesion()`, y la de administración con `exigirAdmin()`. Si no hay sesión, se redirige al ingreso indicando la página a la que se debe volver; si un residente intenta abrir la administración, el servidor responde con el código 403.

El registro no es automático: una cuenta solo queda activa cuando la administración comprueba que el solicitante figura en el padrón, y una cuenta pendiente o inactiva no puede iniciar sesión. Solo el vendedor de un pedido puede cambiar su estado y solo el dueño de una publicación puede darla de baja.

Respecto del avance anterior, se resolvieron las limitaciones de seguridad que este documento señalaba:

| Riesgo | Avance 2 | Avance 3 |
|---|---|---|
| Contraseñas | Guardadas sin cifrar en el navegador | Guardadas como hash con `password_hash()` y comprobadas con `password_verify()` |
| Validación | Solo en el navegador | En el navegador y otra vez en el servidor |
| Inyección SQL | No aplicaba | Todas las consultas son preparadas con PDO |
| XSS | `textContent` en JavaScript | Además, todo lo que imprime PHP pasa por `e()` (`htmlspecialchars`) |
| CSRF | No aplicaba | Token aleatorio por sesión en todos los formularios POST |
| Robo de sesión | No aplicaba | `session_regenerate_id()` al ingresar; cookie `httponly` y `samesite=Lax` |
| Archivos subidos | No aplicaba | Validados por su contenido, renombrados al azar y sin ejecución de PHP en `uploads/` |
| Archivos internos | No aplicaba | `app/` y `sql/` bloqueados con `.htaccess` |

#### 2.3.5.2 Facilidades de mantenimiento

El mantenimiento de contenidos, es decir, los residentes, las categorías y las publicaciones observadas, lo realiza la administración desde su propia zona, sin intervención del equipo de desarrollo. Cualquier cambio en la estructura, los estilos o el comportamiento deberá ser realizado por el equipo. Para facilitarlo, los estilos se organizan en una hoja común con variables; la cabecera y el pie están en un solo archivo; el código PHP común está en cinco archivos de la carpeta `app/`; y todo el SQL está en uno solo, `app/almacen.php`, de modo que un cambio en la base de datos no obliga a modificar las páginas.

#### 2.3.5.3 Portabilidad

La aplicación se construye con tecnologías estándar y abiertas, por lo que puede visualizarse en cualquier sistema operativo y navegador que cumpla las especificaciones del W3C. En el servidor, funciona en cualquier hosting con PHP 8 y MySQL; pasar de XAMPP a InfinityFree solo requiere editar `app/config.php`.

#### 2.3.5.4 Otros requerimientos

El script `sql/kercado.sql` crea las siete tablas y carga los datos de ejemplo: cinco categorías, diecisiete residentes (dieciséis vecinos y la cuenta de la administración), catorce publicaciones con veintiuna imágenes y once pedidos con su detalle y su pago. Importarlo otra vez deja todo como al inicio, porque elimina las tablas antes de crearlas. El sitio se entrega con la cuenta de la administración ya creada, puesto que sin ella no sería posible validar al primer residente.

| Cuenta de prueba | Rol | Estado |
|---|---|---|
| `carmen.rojas@kercado.pe` | residente (compra y vende) | Activo |
| `maria.torres@kercado.pe` | residente (vendedora) | Activo |
| `sofia.mendoza@kercado.pe` | residente | Pendiente |
| `administracion@kercado.pe` | administración | Activo |

Todas las cuentas usan la contraseña `Kercado2026`, guardada en la base como hash.

---

# 3. ANÁLISIS

## 3.1 Introducción

Para realizar el análisis de esta aplicación web se ha optado por seguir las recomendaciones definidas por UML (Unified Modeling Language). Este lenguaje dispone de una gran variedad de diagramas que ayudan a comprender la complejidad del futuro sistema y permiten plasmar en un lenguaje estándar las funcionalidades, los requisitos y las demás características detectadas. Aunque UML define una gran cantidad de diagramas, en este caso el análisis se ha centrado en dos: el diagrama de clases y los diagramas de casos de uso.

## 3.2 Diagrama de clases

El diagrama de clases (figura 2) describe la estructura del sistema mostrando las relaciones entre los distintos elementos que conforman la aplicación, expresados como clases con sus atributos. A continuación se describen brevemente dichas clases:

- **Condominio:** representa al condominio en el que opera la plataforma, en este caso Las Palmas 357.
- **Unidad:** representa un departamento del condominio, identificado por su torre y su número. Es el dato que permite verificar que un solicitante es realmente residente.
- **Residente:** representa a la persona que vive en una unidad y que ha registrado una cuenta. Es a la vez quien publica productos y quien realiza pedidos; por eso el diagrama la relaciona tanto con Publicacion como con Pedido.
- **Administrador:** representa al encargado de la administración del condominio. Valida los registros, gestiona las categorías y modera las publicaciones.
- **Categoria:** clasifica las publicaciones del catálogo: comida preparada, postres, panadería, bebidas y abarrotes.
- **Publicacion:** representa un producto ofrecido por un residente, con su precio, su stock, sus imágenes y su estado.
- **Pedido:** representa la solicitud de compra que un residente dirige a otro. Tiene un código y un estado que evoluciona desde Pendiente hasta Entregado o Cancelado.
- **DetallePedido:** representa cada línea de un pedido: la publicación solicitada, la cantidad y el subtotal.
- **Pago:** registra el método con el que el comprador pagará al vendedor y el monto acordado. El sitio no procesa el cobro; únicamente deja constancia de él.
- **Calificacion:** recoge el puntaje y el comentario que el comprador deja sobre un pedido entregado.

```mermaid
classDiagram
    direction LR
    class Condominio {
      nombre
      direccion
    }
    class Unidad {
      torre
      numeroDepartamento
    }
    class Residente {
      idResidente
      nombres
      apellidos
      correo
      clave
      telefono
      estado
      registrarse()
      iniciarSesion()
    }
    class Administrador {
      validarRegistro()
      moderarPublicacion()
      gestionarCategoria()
    }
    class Categoria {
      idCategoria
      nombre
      descripcion
    }
    class Publicacion {
      idPublicacion
      titulo
      descripcion
      precio
      stock
      horario
      imagenes
      estado
      fechaPublicacion
    }
    class Pedido {
      idPedido
      codigo
      fechaHora
      total
      estado
      motivoCancelacion
      cambiarEstado()
    }
    class DetallePedido {
      titulo
      cantidad
      precioUnitario
      subtotal
    }
    class Pago {
      metodo
      monto
      estado
    }
    class Calificacion {
      puntaje
      comentario
    }
    Condominio "1" *-- "many" Unidad
    Unidad "1" -- "many" Residente : vive en
    Administrador --|> Residente
    Residente "1" -- "many" Publicacion : vende
    Categoria "1" -- "many" Publicacion : clasifica
    Residente "1" -- "many" Pedido : compra
    Residente "1" -- "many" Pedido : recibe
    Pedido "1" *-- "many" DetallePedido
    DetallePedido "many" -- "1" Publicacion
    Pedido "1" *-- "1" Pago
    Pedido "1" -- "0..1" Calificacion
```

*Figura 2. Diagrama de clases*

Los nombres de los atributos de este diagrama son los mismos que se emplean en las columnas de la base de datos, como se explica en el apartado 4.4, de modo que la implementación respeta el modelo del análisis sin traducciones intermedias.

## 3.3 Diagrama de casos de uso

Los diagramas de casos de uso permiten diferenciar los actores que interactúan con la aplicación, las relaciones entre ellos y las acciones que puede realizar cada uno. Son fácilmente comprensibles tanto por los usuarios como por quienes no participan del desarrollo, representan los requisitos funcionales del sistema y sirven de base para un desarrollo iterativo e incremental. Tienen tres elementos:

- **Actores:** son los usuarios del sistema (figura 3). Un actor representa un rol que puede desempeñar quien necesita intercambiar información con el sistema, y no necesariamente a una persona distinta.
- **Casos de uso:** describen una forma concreta de utilizar parte de la funcionalidad del sistema. La colección de todos los casos de uso describe toda su funcionalidad.
- **Comunicación entre actores y casos de uso:** cada actor ejecuta un número específico de casos de uso dentro de la aplicación.

### 3.3.1 Actores

```mermaid
flowchart BT
    V(["Visitante"])
    R(["Residente registrado"])
    C(["Residente comprador"])
    VE(["Residente vendedor"])
    A(["Administrador"])
    R --> V
    C --> R
    VE --> R
    A --> R
```

*Figura 3. Actores del sistema*

El visitante es toda persona que accede al sitio a través de Internet sin necesidad de autenticarse. El residente registrado es aquel vecino cuya cuenta ha sido validada por la administración y que accede a la parte privada mediante su correo y contraseña; de él se especializan los roles de comprador y de vendedor. Estos dos roles no corresponden a personas distintas: un mismo residente los asume de forma simultánea, y se separan en el modelo porque agrupan casos de uso diferentes. Por último, el administrador gestiona la plataforma dentro del condominio; en la implementación es un residente con rol `admin`.

### 3.3.2 Casos de uso del visitante

```mermaid
flowchart LR
    V(["Visitante"])
    V --- U1(["Consultar catálogo de publicaciones"])
    V --- U2(["Buscar y filtrar publicaciones"])
    V --- U3(["Ver detalle de una publicación"])
    V --- U4(["Consultar información del condominio"])
    V --- U5(["Registrarse como residente"])
    V --- U6(["Iniciar sesión"])
```

*Figura 4. Casos de uso del visitante*

Dado que este actor no se ha identificado ante el sistema, las acciones que puede realizar se centran en la consulta del catálogo y de la información del condominio. Puede, sin embargo, acceder a la zona de autenticación si dispone de credenciales válidas, o solicitar su registro como residente.

### 3.3.3 Casos de uso del residente registrado

```mermaid
flowchart LR
    R(["Residente registrado"])
    R --- U1(["Consultar panel del residente"])
    R --- U2(["Consultar y editar perfil"])
    R --- U3(["Cerrar sesión"])
```

*Figura 5. Casos de uso del residente registrado*

Este actor agrupa la funcionalidad común a todo residente que ha iniciado sesión, independientemente del rol que ejerza en ese momento.

### 3.3.4 Casos de uso del residente comprador

```mermaid
flowchart LR
    C(["Residente comprador"])
    C --- U1(["Agregar publicación al carrito"])
    C --- U2(["Modificar el carrito"])
    C --- U3(["Registrar pedido"])
    U3 -. include .-> U4(["Seleccionar método de pago"])
    C --- U5(["Consultar estado de sus pedidos"])
    C --- U6(["Calificar una compra"])
```

*Figura 6. Casos de uso del residente comprador*

Este actor representa al residente en su rol de compra. Podrá agregar publicaciones a su carrito, modificarlo, registrar el pedido con el método de pago acordado, hacer seguimiento del estado de sus pedidos y calificar los que ya han sido entregados.

### 3.3.5 Casos de uso del residente vendedor

```mermaid
flowchart LR
    VE(["Residente vendedor"])
    VE --- U1(["Publicar producto"])
    VE --- U2(["Modificar publicación"])
    VE --- U3(["Dar de baja una publicación"])
    VE --- U4(["Consultar pedidos recibidos"])
    VE --- U5(["Actualizar estado del pedido"])
```

*Figura 7. Casos de uso del residente vendedor*

Este actor representa al mismo residente en su rol de venta. Podrá publicar sus productos, modificarlos, darlos de baja cuando ya no los ofrezca, consultar los pedidos que ha recibido y actualizar su estado conforme los prepara y los entrega.

### 3.3.6 Casos de uso del administrador

```mermaid
flowchart LR
    A(["Administrador"])
    A --- U1(["Validar solicitud de registro"])
    A --- U2(["Dar de baja un residente"])
    A --- U3(["Gestionar categorías"])
    A --- U4(["Moderar publicaciones"])
    A --- U5(["Consultar reportes del condominio"])
```

*Figura 8. Casos de uso del administrador*

Este actor representa a la administración del condominio. Podrá validar las solicitudes de registro, dar de baja a un residente, gestionar las categorías del catálogo, moderar las publicaciones que incumplan el reglamento y consultar el resumen de actividad de la plataforma.

---

# 4. DISEÑO

## 4.1 Introducción

El diseño es el proceso que extiende, refina y reorganiza los aspectos detectados en el modelado conceptual para generar una especificación rigurosa del sistema, siempre orientada a obtener la solución software.

Para el diseño del sitio web se ha escogido una arquitectura de tres capas: presentación, negocio y persistencia (figura 9). Los distintos niveles son independientes unos de otros, de manera que se puede cambiar el comportamiento de un nivel sin que ello influya en los demás.

```mermaid
flowchart TB
    subgraph Cliente["Navegador del residente"]
      P1["HTML5 generado por PHP · CSS3 · JavaScript de interfaz"]
    end
    subgraph Servidor["Servidor Apache + PHP 8"]
      P2["Capa de presentación: páginas .php y app/plantilla.php"]
      N["Capa de negocio: parte superior de cada página y app/funciones.php"]
      D["Capa de persistencia: app/almacen.php y app/conexion.php"]
    end
    BD[("Base de datos MySQL / MariaDB")]
    P1 <-- "HTTP / HTTPS (GET y POST)" --> P2
    P2 --> N --> D
    D <-- "PDO · consultas preparadas" --> BD
```

*Figura 9. Esquema de la arquitectura de tres capas*

En el primer avance solo existía la capa de presentación. En el segundo, las tres capas estaban implementadas en el navegador, con la persistencia en el almacenamiento local, y la base de datos aparecía como prevista. En este tercer avance las capas de negocio y persistencia pasan al servidor y la base de datos ya existe. El avance anterior prometía que, gracias a la separación en capas, ese cambio solo afectaría a la capa de persistencia. Así ocurrió: el archivo `js/almacen.js` se reescribió como `app/almacen.php` con **las mismas funciones, los mismos nombres y las mismas respuestas**, de modo que cada página se convirtió a PHP pidiendo sus datos exactamente igual que antes.

Dentro de la capa de presentación se mantiene, además, la separación entre estructura (HTML5), presentación (CSS3) y comportamiento (JavaScript en archivos externos).

## 4.2 Capa de presentación

La capa de presentación se puede definir como el conjunto de componentes software que implementan la interacción con los usuarios a través de una representación visual de la aplicación, proporcionando una forma de acceder a los datos y a los servicios.

En el proyecto, esta capa está formada por nueve páginas, una plantilla común y una única hoja de estilos:

- **index.php:** página de inicio. Presenta Kercado, muestra las cuatro publicaciones más recientes leídas de la base de datos, explica cómo funciona, los métodos de pago, las preguntas frecuentes, las reglas de convivencia, la presentación del equipo y el audio de presentación. Las secciones aparecen con una animación al desplazarse.
- **catalogo.php:** catálogo de publicaciones en dos columnas: una zona lateral con las categorías y un formulario de filtros por texto, precio y orden, y una rejilla de tarjetas. Los filtros viajan por la dirección, así que un resultado se puede compartir copiando el enlace.
- **producto.php:** ficha de una publicación con su galería de imágenes, sus datos, el selector de cantidad, el botón para agregar al carrito y productos relacionados.
- **registro.php:** inicio de sesión, con la opción de recordar el correo, y formulario de registro con los errores indicados debajo de cada campo.
- **carrito.php:** productos elegidos agrupados por vendedor, con el selector de cantidad de cada línea, el resumen con el total, el método de pago y los botones para confirmar el pedido o vaciar el carrito.
- **publicar.php:** formulario de publicación con subida de foto y una vista previa de la tarjeta tal como se verá en el catálogo.
- **panel.php:** panel del residente con las pestañas Mis compras, Mis ventas y Mis publicaciones.
- **admin.php:** zona de la administración con un resumen y las pestañas Residentes, Publicaciones, Pedidos y Categorías.
- **salir.php:** cierra la sesión; no tiene vista propia.
- **app/plantilla.php:** genera la cabecera, el menú, el pie, el diálogo de confirmación, la región de avisos y el chat de ayuda de todas las páginas, mediante dos funciones: `abrirPagina()` y `cerrarPagina()`.
- **css/estilo.css:** hoja de estilos única del sitio, organizada en bloques: variables, reajuste inicial, disposición general, cabecera, pie, textos, botones, tarjetas, zona lateral, tablas, formularios, multimedia, carrito, pestañas, avisos, chat, redes sociales, animaciones, utilidades y reglas adaptativas.

Los recursos se agrupan en la carpeta `assets/` (imágenes y audio), las fotos que suben los vecinos en `uploads/` y el código JavaScript en `js/`.

```mermaid
flowchart TB
    subgraph header["header.encabezado (app/plantilla.php)"]
      L["a.logo"] --- BU["form.buscador · role=search"] --- CA["a.encabezado__carrito + span.contador"] --- CU["div.cuenta"]
      N["nav.menu · aria-label · aria-current en la página actual"]
    end
    subgraph main["main id=contenido (cada página)"]
      S1["section.seccion"]
      S2["aside: categorías y filtros"]
      S3["div.grilla-productos → article.tarjeta × N"]
    end
    subgraph footer["footer.pie (app/plantilla.php)"]
      F1["Kercado"] --- F2["Administración"] --- F3["Reglamento"] --- F4["Integrantes"]
      F5["Redes sociales"]
    end
    header --> main --> footer
    footer --> X["dialog id=confirmacion · div id=avisos (aria-live) · chat de ayuda · scripts"]
```

*Figura 10. Formato de las páginas (catálogo como ejemplo)*

La cabecera se resuelve con el elemento `header` y la imprime la plantilla, por lo que es idéntica en las nueve páginas sin necesidad de copiarla. Contiene el logotipo, el buscador, el enlace al carrito con su contador, el acceso a la cuenta y el menú dentro de un elemento `nav`. En cada página se marca como activo el enlace correspondiente, con un estilo visual y con el atributo `aria-current`. Como ahora lo arma PHP, el contador del carrito y el saludo al residente llegan ya escritos en el HTML, sin esperar a JavaScript.

El contenido se coloca dentro del elemento `main` y se divide en secciones. En el catálogo, la zona lateral se construye con el elemento `aside` y la rejilla acomoda automáticamente el número de columnas según el ancho disponible. El pie de página se resuelve con el elemento `footer`.

Para que las páginas mantengan una presentación uniforme, la hoja de estilos define en su inicio variables con los colores de la marca, los colores de cada estado, las tipografías, la escala de tamaños, los espaciados, los radios de borde y la duración de las animaciones. Los nombres de las clases siguen la convención de bloque, elemento y modificador.

La presentación se adapta al tamaño de la pantalla: por debajo de 860 píxeles la zona lateral se coloca después de los productos, y por debajo de 620 píxeles los bloques pasan a una sola columna y el menú se reemplaza por un botón que lo despliega. Las tablas se envuelven en un contenedor con desplazamiento horizontal.

Se emplean técnicas de CSS3 para que la interfaz responda a las acciones del usuario: rejillas y cajas flexibles, transiciones, transformaciones y animaciones con `@keyframes` (las tarjetas que aparecen al filtrar, los avisos que se deslizan, el latido del contador del carrito y el panel del chat). Una regla `prefers-reduced-motion` desactiva las animaciones si el usuario lo pidió en su sistema.

En cuanto a la accesibilidad, cada página empieza con un enlace Saltar al contenido que aparece al pulsar Tab. Todas las acciones se pueden realizar con el teclado porque se emplean botones reales, el foco siempre es visible, las imágenes llevan texto alternativo, los botones de solo símbolo tienen una etiqueta descriptiva, los campos con error se marcan con `aria-invalid`, las pestañas usan `role="tablist"` y `aria-selected`, y los avisos se escriben en una región `aria-live`. Las confirmaciones de acciones que no se pueden deshacer usan el elemento `dialog` de HTML5.

La figura 11 muestra el diagrama de navegabilidad del sitio.

```mermaid
flowchart TB
    I["index.php"] <--> CAT["catalogo.php"]
    CAT --> PR["producto.php?id="]
    PR -- "agregar sin sesión" --> REG["registro.php?volver="]
    REG -- "ingresar" --> PR
    PR -- "agregar con sesión" --> CAR["carrito.php"]
    CAR -- "confirmar pedido" --> PAN["panel.php?pestana=compras"]
    PAN -- "Publicar producto" --> PUB["publicar.php"]
    PUB -- "publicado" --> PR
    PAN -- "pestañas" --> PAN2["panel.php?pestana=ventas | publicaciones"]
    REG -- "cuenta admin" --> ADM["admin.php?pestana=..."]
    SAL["salir.php (POST)"] --> I
    subgraph Privadas["Exigen sesión"]
      CAR
      PAN
      PAN2
      PUB
    end
    subgraph SoloAdmin["Exige rol admin"]
      ADM
    end
```

*Figura 11. Diagrama de navegabilidad del sitio*

El menú de la cabecera está presente en todas las páginas, por lo que cualquiera de ellas es alcanzable desde cualquier otra en un solo clic. Desde el catálogo, cada tarjeta conduce a la ficha del producto. En la ficha, el botón para agregar al carrito funciona directamente si hay una sesión iniciada; si no la hay, conduce al registro indicando la ficha a la que se debe volver. El panel, el carrito y la página de publicación exigen una sesión iniciada, y la administración exige además el rol de administrador. Una vez registrado el pedido se llega a Mis compras; desde el panel, el botón Publicar producto lleva al formulario, y desde este, una vez publicado, se llega a la ficha del producto nuevo.

## 4.3 Capa de negocio o lógica de la aplicación

La capa de negocio se puede definir como el conjunto de componentes software que implementan el comportamiento de las clases del dominio especificadas en la fase de modelado conceptual. Esta capa sirve de enlace entre los niveles de presentación y de persistencia (figura 12): la capa de presentación no accede a los datos directamente, sino que se comunica con la capa de negocio, y es esta la que solicita a la de persistencia los datos que necesita.

```mermaid
flowchart TB
    subgraph Presentacion["Presentación"]
      PG["9 páginas .php (su main)"]
      PL["app/plantilla.php · abrirPagina() · cerrarPagina()"]
      CSS["css/estilo.css"]
      JS["js/base.js + un .js por página"]
    end
    subgraph Negocio["Negocio"]
      TOP["Parte superior de cada página: procesar el POST, validar, decidir"]
      FN["app/funciones.php · sesión, e(), csrf, avisos, exigirSesion(), recibirImagen()"]
    end
    subgraph Persistencia["Persistencia"]
      AL["app/almacen.php · 43 funciones · todo el SQL"]
      CO["app/conexion.php · conexion(): PDO"]
      CF["app/config.php · datos de conexión"]
    end
    BD[("MySQL")]
    PG --> TOP --> FN --> AL --> CO --> BD
    CF --> CO
    PL --> PG
```

*Figura 12. Capas del proyecto*

En el proyecto, la capa de negocio en el servidor la forman `app/funciones.php` y la parte superior de cada página. Todas las páginas siguen el mismo esquema (figura 17): cargan la plantilla, procesan el formulario si llegó uno, piden sus datos a la capa de persistencia y recién entonces imprimen el HTML. El procesamiento va primero porque una redirección solo funciona si todavía no se envió nada al navegador.

`app/funciones.php` reúne lo que comparten todas las páginas:

- **Sesión:** la inicia con la cookie configurada como `httponly` y `samesite=Lax`, y ofrece `exigirSesion()` y `exigirAdmin()` para proteger las páginas privadas.
- **Seguridad:** `e()` para escapar todo lo que se imprime, `campoCsrf()` y `comprobarCsrf()` para el token de los formularios, `paginaSegura()` para no redirigir a sitios externos y `recibirImagen()` para validar y guardar las fotos.
- **Datos del formulario:** `textoPost()`, `enteroPost()`, `textoGet()` y `enteroGet()` leen los valores ya limpios.
- **Avisos y navegación:** `avisar()` guarda un mensaje en la sesión para mostrarlo en la página siguiente, y `redirigir()` envía al navegador a otra página y termina el script.
- **Formatos:** `formatearPrecio()`, `formatearFecha()`, `nombreCompleto()`, `textoUnidad()` y `claseEstado()`.

En el navegador, el JavaScript dejó de guardar datos y se ocupa solo de la experiencia: `js/base.js` maneja el menú en el teléfono, los avisos, el diálogo de confirmación (cualquier formulario con el atributo `data-confirmar` pide confirmación antes de enviarse) y el chat de ayuda, que responde por palabras clave sin servicios externos. Cada página tiene además su propio archivo, que valida los formularios antes de enviarlos, cambia las pestañas sin recargar, previsualiza la foto o maneja la galería.

Las reglas del negocio más importantes se resuelven en la capa de persistencia, para que sean las mismas desde cualquier página. Un pedido se crea por cada vendedor, porque cada vecino entrega lo suyo; el stock se comprueba al agregar al carrito y otra vez, bloqueando la fila, al registrar el pedido; un residente no puede comprar su propia publicación; y el estado de un pedido solo puede avanzar según la secuencia de la figura 13.

```mermaid
stateDiagram-v2
    [*] --> Pendiente : registrarPedidos()
    Pendiente --> Aceptado
    Pendiente --> Cancelado : con motivo, devuelve stock
    Aceptado --> EnPreparacion
    Aceptado --> Cancelado : con motivo, devuelve stock
    EnPreparacion --> Entregado : el pago pasa a Pagado
    Entregado --> [*]
    Cancelado --> [*] : el pago pasa a Anulado
    state "En preparación" as EnPreparacion
```

*Figura 13. Estados de un pedido*

Un pedido nace en estado Pendiente, con su pago Por pagar. El vendedor puede aceptarlo, pasarlo a En preparación y finalmente marcarlo como Entregado, momento en que el pago queda como Pagado. Mientras el pedido está Pendiente o Aceptado, el vendedor puede cancelarlo indicando el motivo; las unidades vuelven al stock y el pago queda Anulado. Entregado y Cancelado son estados finales. El panel solo ofrece los estados a los que el pedido puede pasar, y el servidor vuelve a comprobar la transición antes de guardarla.

## 4.4 Capa de persistencia o datos

La capa de persistencia se puede definir como el conjunto de componentes software que proporcionan una serie de servicios que permiten a los objetos del dominio interactuar con su repositorio permanente asociado.

En el proyecto, el repositorio permanente es una base de datos MySQL formada por siete tablas: `categoria`, `residente`, `publicacion`, `imagen_publicacion`, `pedido`, `detalle_pedido` y `pago`. Todas usan el motor InnoDB, que permite claves foráneas y transacciones, y la codificación `utf8mb4`, para que las tildes y la ñ se guarden correctamente. A continuación se muestra el diagrama entidad-relación (figura 14).

```mermaid
erDiagram
    CATEGORIA ||--o{ PUBLICACION : "clasifica"
    RESIDENTE ||--o{ PUBLICACION : "vende"
    PUBLICACION ||--o{ IMAGEN_PUBLICACION : "tiene"
    RESIDENTE ||--o{ PEDIDO : "compra (idComprador)"
    RESIDENTE ||--o{ PEDIDO : "recibe (idVendedor)"
    PEDIDO ||--|{ DETALLE_PEDIDO : "contiene"
    PUBLICACION |o--o{ DETALLE_PEDIDO : "aparece en"
    PEDIDO ||--|| PAGO : "se paga con"

    CATEGORIA {
      varchar idCategoria PK
      varchar nombre
      varchar descripcion
    }
    RESIDENTE {
      int idResidente PK
      varchar nombres
      varchar apellidos
      varchar correo UK
      varchar claveHash
      varchar telefono
      char torre
      varchar numeroDepartamento
      enum rol
      enum estado
      datetime fechaRegistro
    }
    PUBLICACION {
      int idPublicacion PK
      varchar titulo
      varchar descripcion
      decimal precio
      int stock
      varchar horario
      varchar idCategoria FK
      int idResidente FK
      enum estado
      date fechaPublicacion
    }
    IMAGEN_PUBLICACION {
      int idImagen PK
      int idPublicacion FK
      varchar ruta
      tinyint orden
    }
    PEDIDO {
      int idPedido PK
      varchar codigo UK
      datetime fechaHora
      int idComprador FK
      int idVendedor FK
      decimal total
      enum estado
      varchar motivoCancelacion
    }
    DETALLE_PEDIDO {
      int idDetalle PK
      int idPedido FK
      int idPublicacion FK
      varchar titulo
      int cantidad
      decimal precioUnitario
      decimal subtotal
    }
    PAGO {
      int idPago PK
      int idPedido FK "UNIQUE"
      enum metodo
      decimal monto
      enum estado
    }
```

*Figura 14. Diagrama entidad-relación*

El modelo sigue el diagrama de clases de la figura 2, con las siguientes decisiones de normalización:

- **Unidad** se incorpora a la tabla `residente` mediante las columnas `torre` y `numeroDepartamento`, porque el sitio opera en un solo condominio y una tabla aparte no aportaría información.
- **Administrador** se representa con la columna `rol` de `residente` (`residente` o `admin`), porque comparte todos los datos de una cuenta y solo cambian sus permisos.
- Las **imágenes** salen a su propia tabla, `imagen_publicacion`. En el avance anterior eran un arreglo dentro de cada publicación; en una base relacional una columna no puede guardar una lista, y una publicación tiene varias fotos: es una relación de uno a muchos.
- El **pago** es una tabla aparte, con relación de uno a uno con el pedido (garantizada por el `UNIQUE` sobre `pago.idPedido`), porque es una entidad del diagrama con su propio estado.
- El **detalle** copia el `titulo` y el `precioUnitario` en el momento de la compra. No es una redundancia accidental: si el vendedor cambia el precio o da de baja el producto después, el pedido conserva lo que se pactó.
- **Calificacion** queda pendiente junto con el requerimiento que la usa.

Las reglas de integridad referencial son las siguientes:

| Relación | Al borrar el padre |
|---|---|
| `categoria` → `publicacion` | `SET NULL`: la publicación queda sin categoría |
| `residente` → `publicacion` | `CASCADE`: se borran sus publicaciones |
| `publicacion` → `imagen_publicacion` | `CASCADE`: se borran sus imágenes |
| `residente` → `pedido` (comprador y vendedor) | `RESTRICT`: no se puede borrar un residente con pedidos; se le desactiva |
| `pedido` → `detalle_pedido` | `CASCADE` |
| `publicacion` → `detalle_pedido` | `SET NULL`: el detalle conserva título y precio |
| `pedido` → `pago` | `CASCADE` |

Todo el acceso a la base de datos se concentra en un único archivo, `app/almacen.php`. Ninguna página escribe SQL: todas llaman a sus funciones, que conservan los nombres del avance anterior. Las que modifican datos devuelven un resultado con la indicación de si la operación se realizó y un mensaje para el usuario, que la página muestra en un aviso.

| Grupo | Funciones | Descripción |
|---|---|---|
| Base | `consultar`, `consultarUna`, `ejecutar` | Preparan y ejecutan una consulta con sus parámetros por separado |
| Categorías | `listarCategorias`, `obtenerCategoria`, `guardarCategoria`, `eliminarCategoria` | Consultan y gestionan las categorías |
| Publicaciones | `listarPublicaciones`, `obtenerPublicacion`, `publicacionesDelVendedor`, `crearPublicacion`, `darDeBajaPublicacion`, `listarTodasLasPublicaciones`, `cambiarEstadoPublicacion` | Consultan con filtros, crean, dan de baja y moderan |
| Residentes y sesión | `obtenerResidente`, `buscarPorCorreo`, `registrarSolicitud`, `iniciarSesion`, `cerrarSesion`, `sesionActual`, `esAdmin`, `listarResidentes`, `cambiarEstadoResidente` | Registran, autentican, mantienen la sesión y validan cuentas |
| Carrito | `obtenerCarrito`, `carritoPorVendedor`, `agregarAlCarrito`, `cambiarCantidad`, `quitarDelCarrito`, `vaciarCarrito`, `totalCarrito`, `cantidadEnCarrito` | Gestionan el carrito de la sesión con precios y stock de la base |
| Pedidos | `registrarPedidos`, `pedidosDelComprador`, `pedidosDelVendedor`, `listarTodosLosPedidos`, `estadosSiguientes`, `cambiarEstadoPedido` | Convierten el carrito en un pedido por vendedor y cambian su estado |

---

# 5. IMPLEMENTACIÓN

## 5.1 Tecnologías utilizadas en el desarrollo del proyecto

### 5.1.1 HTML5

HTML, siglas de HyperText Markup Language, es el lenguaje de marcado empleado para la elaboración de páginas web. Se usa para describir la estructura y el contenido en forma de texto, así como para complementarlo con objetos como imágenes, audio o formularios. HTML5 es la versión actual del lenguaje y sus normas las mantienen el W3C y el WHATWG. Incorpora etiquetas semánticas como `header`, `nav`, `main`, `section`, `article`, `aside` y `footer`, y elementos que en este proyecto se emplean de forma directa: `audio`, `template`, `dialog`, y `details` con `summary`. Sus formularios admiten tipos de campo específicos, como `email`, `tel`, `number`, `password` y `file`.

### 5.1.2 CSS3

Las hojas de estilo en cascada (Cascading Style Sheets) son un lenguaje usado para definir la presentación de un documento HTML. Su idea es separar la estructura de un documento de su presentación, con ventajas como el control centralizado del aspecto de todo el sitio, la adaptación a distintos dispositivos y un HTML más claro y liviano. En este proyecto se emplean las variables, las rejillas (grid), las cajas flexibles (flexbox), las transiciones, las transformaciones, las animaciones con `@keyframes` y las consultas de medios.

### 5.1.3 JavaScript

JavaScript es un lenguaje interpretado que se ejecuta en el navegador. Mediante el DOM permite leer y modificar cualquier elemento de la página y responder a los eventos del usuario. En este proyecto se emplea JavaScript nativo, sin bibliotecas, con funciones declaradas con nombres en castellano, asociación de eventos con `addEventListener`, clonación de plantillas con `cloneNode` y escritura de textos con `textContent`, que evita que un contenido escrito por un usuario se interprete como código.

### 5.1.4 PHP

PHP es un lenguaje interpretado de propósito general, diseñado especialmente para el desarrollo web, que puede incrustarse dentro de código HTML. Se ejecuta en el servidor: cuando el navegador pide una página, el servidor ejecuta el intérprete de PHP, que procesa el script, genera el HTML (por ejemplo, con información obtenida de una base de datos) y lo devuelve al navegador, que nunca ve el código PHP. Permite la conexión a diferentes gestores de bases de datos, entre ellos MySQL, y funciona en la mayoría de sistemas operativos y servidores web.

En este proyecto se emplea PHP 8 de forma procedural, con funciones de nombres en castellano, tipos en los parámetros y en el valor de retorno (`function agregarAlCarrito(int $idPublicacion, int $cantidad): array`), las variables superglobales `$_GET`, `$_POST`, `$_SESSION`, `$_COOKIE` y `$_FILES`, y las funciones de contraseñas `password_hash()` y `password_verify()`.

### 5.1.5 SQL

El lenguaje de consulta estructurado (Structured Query Language) es un lenguaje declarativo de acceso a bases de datos relacionales. En este proyecto se usa para crear las tablas con sus claves primarias, foráneas y restricciones (`CREATE TABLE`), y para consultar y modificar los datos (`SELECT`, `INSERT`, `UPDATE`, `DELETE`), incluidas uniones entre tablas, transacciones (`BEGIN`, `COMMIT`, `ROLLBACK`) y bloqueos de fila (`SELECT ... FOR UPDATE`).

### 5.1.6 MySQL y MariaDB

MySQL es un sistema de gestión de bases de datos relacional, multihilo y multiusuario, ampliamente usado en aplicaciones web junto con PHP. MariaDB es una variante libre y compatible de MySQL; es la que incluye XAMPP. El sitio funciona con cualquiera de los dos y usa el motor InnoDB, que soporta claves foráneas y transacciones.

### 5.1.7 PDO

PHP Data Objects es la interfaz de PHP para acceder a bases de datos. Permite preparar una consulta con marcadores `?` y enviar los valores por separado, de modo que un dato escrito por el usuario nunca se interpreta como parte del SQL. El proyecto configura PDO para lanzar excepciones ante cualquier error, devolver las filas como arreglos asociativos y no emular las consultas preparadas.

### 5.1.8 phpMyAdmin

phpMyAdmin es una herramienta escrita en PHP para administrar MySQL desde el navegador. Permite crear bases de datos, importar y exportar scripts SQL, ver y editar el contenido de las tablas y ejecutar consultas. En el proyecto se usa para importar `sql/kercado.sql` y comprobar el efecto de cada operación, por ejemplo que el stock baja al confirmar un pedido.

### 5.1.9 XAMPP

XAMPP es un paquete gratuito que instala en una computadora el servidor web Apache, PHP, MariaDB y phpMyAdmin. Permite ejecutar el sitio en `http://localhost/kercado/` sin necesidad de un hosting, y es el entorno en el que cada integrante probó sus páginas.

### 5.1.10 InfinityFree

InfinityFree es un servicio de alojamiento web gratuito con PHP y MySQL, subdominio gratuito y certificado HTTPS. La base de datos se crea desde su panel de control, las tablas se importan con su phpMyAdmin y los archivos se suben por FTP. Es el entorno donde se publica el sitio.

El sitio está publicado en **https://kercado.infinityfreeapp.com/**, con la base `if0_43425292_kercado` en el servidor `sql210.infinityfree.com` y los archivos en la carpeta `htdocs`. La subida se realizó por FTP con `lftp`, excluyendo el historial de Git y los documentos del repositorio. El único archivo que cambia respecto al entorno local es `app/config.php`, que en el hosting lleva los datos de esa base y `MODO_DESARROLLO` en `false`.

![página de inicio de Kercado servida desde https://kercado.infinityfreeapp.com](docs/capturas/55-sitio-publico.png)

*Figura 15. Sitio publicado en InfinityFree*

```mermaid
flowchart LR
    U["Navegador del residente"] -- "HTTPS" --> W["InfinityFree: Apache + PHP 8<br/>htdocs/ (páginas, app/, css/, js/, assets/, uploads/)"]
    W -- "PDO (sqlXXX.infinityfree.com)" --> M[("MySQL<br/>if0_XXXXXXXX_kercado")]
    D["Equipo de desarrollo<br/>XAMPP + Git"] -- "FTP (lftp)" --> W
    D -- "phpMyAdmin: importar sql/kercado.sql" --> M
```

*Figura 16. Esquema de despliegue*

### 5.1.11 Visual Studio Code

Visual Studio Code es un editor de código gratuito y multiplataforma, con resaltado de sintaxis, autocompletado y detección de errores para HTML, CSS, JavaScript y PHP, una terminal integrada y control de versiones con Git. Es el editor que emplearon los cuatro integrantes.

### 5.1.12 Git y GitHub

Git es un sistema de control de versiones distribuido que registra cada cambio realizado en los archivos del proyecto, quién lo hizo y cuándo. GitHub aloja el repositorio común en Internet. Cada integrante trabajó sobre sus propios archivos, lo que permitió avanzar en paralelo sin sobrescribir el trabajo de los demás.

### 5.1.13 Herramientas de desarrollo del navegador y validadores

Las herramientas de desarrollo del navegador permiten examinar la estructura HTML, modificar los estilos en vivo, simular pantallas de distintos tamaños, revisar la consola y las cookies. Se complementaron con el validador oficial del W3C (Nu Html Checker) para el HTML y el CSS (capítulo 6).

## 5.2 Descripción del proyecto

Las páginas web que componen la aplicación están implementadas siguiendo una estrategia basada en contenidos: cada página se estructura en zonas delimitadas por etiquetas semánticas, donde cada una es responsable de proporcionar cierta información sobre un contenido concreto.

A continuación se describe el proyecto siguiendo el esquema por capas con el que se ha implementado. Para cada capa se ha elegido uno de los archivos que la conforman, ya que los demás siguen la misma organización. Para las capas de presentación y de negocio se toma la página del carrito, y para la capa de persistencia, el archivo de acceso a los datos.

La estructura de carpetas del proyecto es la siguiente:

```
kercado/
├── index.php            inicio
├── catalogo.php         catálogo con filtros
├── producto.php         ficha del producto
├── registro.php         ingreso y registro
├── carrito.php          carrito y confirmación del pedido
├── publicar.php         publicar un producto con foto
├── panel.php            panel del residente
├── admin.php            administración del condominio
├── salir.php            cierre de sesión
├── app/                 bloqueada desde el navegador (.htaccess)
│   ├── config.php       datos de conexión
│   ├── conexion.php     conexion(): una sola conexión PDO por petición
│   ├── funciones.php    sesión, seguridad, formatos (21 funciones)
│   ├── almacen.php      capa de datos, todo el SQL (43 funciones)
│   └── plantilla.php    cabecera, menú, pie, diálogo, avisos y chat
├── sql/kercado.sql      tablas y datos de ejemplo
├── css/estilo.css       hoja de estilos única
├── js/                  base.js y un archivo por página
├── assets/              imágenes y audio del sitio
└── uploads/             fotos que suben los vecinos (sin ejecución de PHP)
```

```mermaid
sequenceDiagram
    participant N as Navegador
    participant P as carrito.php
    participant F as app/funciones.php
    participant A as app/almacen.php
    N->>P: GET o POST carrito.php
    P->>F: require plantilla.php (inicia la sesión)
    P->>F: exigirSesion()
    alt llegó un formulario (POST)
      P->>F: comprobarCsrf()
      P->>A: función de la acción (cambiarCantidad, registrarPedidos…)
      A-->>P: ["ok" => …, "mensaje" => …]
      P->>F: avisar(mensaje) y redirigir()
      P-->>N: 302/303 a la misma página o al panel
    else carga normal (GET)
      P->>A: carritoPorVendedor(), totalCarrito()
      P->>F: abrirPagina() … HTML del main … cerrarPagina()
      P-->>N: 200 con el HTML
    end
```

*Figura 17. Estructura de una petición en el servidor*

### 5.2.1 Capa de presentación

A continuación se muestra el contenido de la parte visual de `carrito.php`. Para explicarlo mejor, el archivo se ha dividido en partes con un breve texto antes de cada una.

La cabecera, el menú y el pie ya no se escriben en cada página: `abrirPagina()` imprime desde el `<!DOCTYPE html>` hasta la apertura de `main`, marcando la página actual en el menú, y `cerrarPagina()` imprime el pie, el diálogo de confirmación, los avisos guardados, el chat y los scripts.

```php
$grupos = carritoPorVendedor();
$total = totalCarrito();

abrirPagina("Mi carrito", "Los productos que elegiste en Kercado, agrupados por el vecino que los vende.", "carrito");
?>
    <section class="seccion">
      <div class="contenedor">
        <h1 class="titulo-seccion">Mi carrito</h1>
```

Si el carrito está vacío se muestra un bloque con un botón al catálogo, para no dejar la página en blanco. Si tiene productos, PHP recorre los grupos con `foreach`: una sección por vendedor y, dentro, un artículo por producto. Todo dato impreso pasa por `e()`, y los precios por `formatearPrecio()`.

```php
<?php if (count($grupos) === 0): ?>
        <div class="vacio">
          <h2 class="vacio__titulo">Tu carrito está vacío</h2>
          <p>Agrega productos desde el catálogo y van a aparecer aquí.</p>
          <a class="boton" href="catalogo.php">Ver el catálogo</a>
        </div>
<?php else: ?>
        <div class="carrito">
          <div>
<?php foreach ($grupos as $grupo): ?>
            <section class="carrito__grupo">
              <h2 class="carrito__vendedor">Vendido por <?= e(nombreCompleto($grupo["vendedor"])) ?> · <?= e(textoUnidad($grupo["vendedor"])) ?></h2>
<?php foreach ($grupo["lineas"] as $linea): ?>
<?php $publicacion = $linea["publicacion"]; ?>
              <article class="linea-carrito">
                <img class="linea-carrito__imagen" src="<?= e($publicacion["imagenes"][0]) ?>" alt="<?= e($publicacion["titulo"]) ?>">
```

El selector de cantidad de cada línea es un formulario POST con su token y su acción. Los botones − y + llevan una etiqueta para el lector de pantalla con el nombre del producto; los maneja `carrito.js`, que cambia el número y envía el formulario. Sin JavaScript basta escribir el número y pulsar Enter.

```php
                <form class="selector-cantidad linea-carrito__cantidad" action="carrito.php" method="post">
                  <?= campoCsrf() ?>
                  <input type="hidden" name="accion" value="cambiar">
                  <input type="hidden" name="idPublicacion" value="<?= e($linea["idPublicacion"]) ?>">
                  <button class="selector-cantidad__boton" type="button" data-paso="-1"
                          aria-label="Quitar una unidad de <?= e($publicacion["titulo"]) ?>">−</button>
                  <input class="selector-cantidad__numero" type="number" name="cantidad"
                         min="1" max="<?= e($publicacion["stock"]) ?>" value="<?= e($linea["cantidad"]) ?>"
                         aria-label="Cantidad de <?= e($publicacion["titulo"]) ?>">
                  <button class="selector-cantidad__boton" type="button" data-paso="1"
                          aria-label="Agregar una unidad de <?= e($publicacion["titulo"]) ?>">+</button>
                </form>
```

El resumen contiene el total y el formulario para confirmar con el método de pago. El texto de ayuda deja claro que Kercado no cobra. Vaciar el carrito usa el atributo `data-confirmar`, que hace que `base.js` abra el diálogo de confirmación antes de enviar.

```php
          <aside class="carrito__resumen" aria-label="Resumen del pedido">
            <h2>Resumen</h2>
            <p class="carrito__total">
              <span>Total</span>
              <span class="carrito__monto"><?= e(formatearPrecio($total)) ?></span>
            </p>
            <form id="form-confirmar" action="carrito.php" method="post" novalidate>
              <?= campoCsrf() ?>
              <input type="hidden" name="accion" value="confirmar">
              <div class="campo">
                <label for="metodo-pago">Método de pago acordado<span class="obligatorio">*</span></label>
                <select id="metodo-pago" name="metodoPago" required aria-describedby="e-metodo a-metodo">
                  <option value="">Elige cómo vas a pagar</option>
                  <option value="Efectivo contra entrega">Efectivo contra entrega</option>
                  <option value="Yape">Yape</option>
                  <option value="Plin">Plin</option>
                </select>
                <small class="campo__error" id="e-metodo"></small>
                <small class="campo__ayuda" id="a-metodo">Kercado no cobra nada, solo registra tu pedido y el método que acuerdas con cada vecino, el pago se lo haces a él cuando te entregue.</small>
              </div>
              <button class="boton boton--full" type="submit">Confirmar pedido</button>
            </form>
            <form action="carrito.php" method="post"
                  data-confirmar="Se van a quitar todos los productos de tu carrito." data-titulo="Vaciar carrito">
              <?= campoCsrf() ?>
              <input type="hidden" name="accion" value="vaciar">
              <button class="boton boton--texto boton--full" type="submit">Vaciar carrito</button>
            </form>
          </aside>
```

La página termina con `cerrarPagina("js/carrito.js")`, que agrega `js/base.js` y el script de la página.

### 5.2.2 Capa de negocio o lógica de la aplicación

La parte superior de `carrito.php` es su capa de negocio. Primero carga la plantilla y exige una sesión: si no la hay, `exigirSesion()` guarda un aviso y redirige al ingreso indicando que después se debe volver al carrito.

```php
require_once __DIR__ . "/app/plantilla.php";

// el carrito es solo para vecinos que ingresaron
$residente = exigirSesion();
```

Si llegó un formulario, se comprueba el token y se atiende la acción que trae. Cada rama pide el trabajo a la capa de persistencia, deja un aviso y redirige, de modo que recargar la página no repita la acción (patrón PRG).

```php
if (seEnvioFormulario()) {
    comprobarCsrf();
    $accion = textoPost("accion");

    if ($accion === "cambiar") {
        $resultado = cambiarCantidad(enteroPost("idPublicacion"), enteroPost("cantidad"));
        if ($resultado["ok"]) {
            avisar($resultado["mensaje"]);
        } else {
            avisar($resultado["mensaje"], "error");
        }
        redirigir("carrito.php");
    }

    if ($accion === "vaciar") {
        vaciarCarrito();
        avisar("vaciaste tu carrito");
        redirigir("carrito.php");
    }

    if ($accion === "confirmar") {
        $resultado = registrarPedidos(textoPost("metodoPago"));
        if ($resultado["ok"]) {
            avisar($resultado["mensaje"]);
            redirigir("panel.php?pestana=compras");
        }
        avisar($resultado["mensaje"], "error");
        redirigir("carrito.php");
    }
}
```

Las funciones comunes que usa están en `app/funciones.php`. `exigirSesion()` devuelve al residente conectado o lo envía al ingreso; `avisar()` guarda el mensaje en la sesión para la página siguiente, y `redirigir()` envía la cabecera `Location` y termina el script.

```php
function exigirSesion(): array
{
    $residente = sesionActual();

    if ($residente === null) {
        avisar("primero ingresa con tu cuenta", "error");
        redirigir("registro.php?volver=" . urlencode(paginaActual()));
    }

    return $residente;
}

function avisar(string $texto, string $tipo = "ok"): void
{
    if ($tipo !== "error") {
        $tipo = "ok";
    }

    $_SESSION["avisos"][] = ["texto" => $texto, "tipo" => $tipo];
}

function redirigir(string $pagina): never
{
    header("Location: " . $pagina);
    exit;
}
```

El token CSRF se genera una vez por sesión con `random_bytes(32)`, se imprime oculto en cada formulario con `campoCsrf()` y se compara con `hash_equals()` en `comprobarCsrf()`. Si no coincide, el servidor responde 400 y no procesa nada.

### 5.2.3 Capa de persistencia o de datos

La figura 18 muestra las tablas de la base de datos tal como aparecen en phpMyAdmin.

![phpMyAdmin con la base kercado seleccionada y las siete tablas listadas con su número de filas](docs/capturas/49-pma-tablas.png)

*Figura 18. Tablas de la base de datos*

Como se aprecia en la figura, la base de datos está compuesta por siete tablas. La tabla `pedido`, por ejemplo, está compuesta por los siguientes campos:

- **idPedido:** identificador del pedido. Es la clave primaria, autoincremental.
- **codigo:** código que se muestra al comprador y al vendedor, por ejemplo `KC-0135`. Es único y se arma a partir del identificador.
- **fechaHora:** fecha y hora en que se registró el pedido.
- **idComprador:** residente que realizó el pedido. Es una clave foránea a `residente`.
- **idVendedor:** residente que recibe el pedido. Es también una clave foránea a `residente`.
- **total:** suma de los subtotales de sus líneas.
- **estado:** Pendiente, Aceptado, En preparación, Entregado o Cancelado.
- **motivoCancelacion:** motivo indicado por el vendedor si el pedido se cancela.

Sus líneas están en `detalle_pedido` y su pago en `pago`. El diccionario de datos completo de las siete tablas está en el Anexo A del Manual de usuario.

La conexión la abre `conexion()`, en `app/conexion.php`, una sola vez por petición gracias a una variable `static`. Si la base no responde, el sitio muestra un mensaje entendible con el código 503 en lugar de un error técnico.

```php
function conexion(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = "mysql:host=" . BD_SERVIDOR . ";dbname=" . BD_NOMBRE . ";charset=utf8mb4";

    $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, BD_USUARIO, BD_CLAVE, $opciones);
    } catch (PDOException $error) {
        http_response_code(503);
        // mensaje entendible para el visitante
        exit;
    }

    return $pdo;
}
```

Todas las consultas pasan por tres funciones base. `consultar()` prepara la sentencia y envía los parámetros por separado, que es lo que impide la inyección SQL:

```php
function consultar(string $sql, array $parametros = []): array
{
    $sentencia = conexion()->prepare($sql);
    $sentencia->execute($parametros);
    return $sentencia->fetchAll();
}
```

Sobre ellas se construyen las demás. La más importante es `registrarPedidos()`, que convierte el carrito en pedidos dentro de una transacción (figura 19):

```mermaid
sequenceDiagram
    participant N as Navegador
    participant C as carrito.php
    participant A as app/almacen.php
    participant B as MySQL
    N->>C: POST accion=confirmar, metodoPago=Yape, csrf
    C->>C: comprobarCsrf()
    C->>A: registrarPedidos("Yape")
    A->>B: BEGIN
    loop por cada producto del carrito (ordenados por id)
      A->>B: SELECT … FROM publicacion WHERE idPublicacion = ? FOR UPDATE
      B-->>A: precio, stock, vendedor, estado
    end
    loop por cada vendedor
      A->>B: INSERT INTO pedido · UPDATE codigo = KC-XXXX
      A->>B: INSERT INTO detalle_pedido · UPDATE publicacion SET stock = stock − ?
      A->>B: INSERT INTO pago (Por pagar)
    end
    A->>B: COMMIT
    A-->>C: ["ok" => true, "codigos" => [KC-0135, KC-0136]]
    C-->>N: 303 → panel.php?pestana=compras
```

*Figura 19. Secuencia del registro de un pedido*

El código comprueba la sesión, el método de pago y que el carrito no esté vacío. Después ordena el carrito por identificador, para que dos compras simultáneas bloqueen las filas en el mismo orden y no se queden esperando una a la otra, y abre la transacción.

```php
    $carrito = $_SESSION["carrito"];
    ksort($carrito);

    $bd = conexion();
    $bd->beginTransaction();
    try {
        $grupos = [];
        foreach ($carrito as $idPublicacion => $cantidad) {
            $publicacion = consultarUna("SELECT idPublicacion, titulo, precio, stock, idResidente, estado FROM publicacion WHERE idPublicacion = ? FOR UPDATE", [(int) $idPublicacion]);
            if ($publicacion === null || $publicacion["estado"] !== "Activa") {
                $bd->rollBack();
                return ["ok" => false, "mensaje" => "un producto de tu carrito ya no está disponible, revisa tu carrito", "codigos" => []];
            }
            // otro vecino pudo comprar mientras este armaba su carrito
            if ((int) $cantidad > $publicacion["stock"]) {
                $bd->rollBack();
                return ["ok" => false, "mensaje" => mensajeSinStock($publicacion), "codigos" => []];
            }
            $grupos[$idVendedor][] = [ /* publicación, cantidad y subtotal */ ];
        }
```

`SELECT ... FOR UPDATE` bloquea la fila de cada producto hasta el final de la transacción: si dos vecinos compran la última torta al mismo tiempo, el segundo espera y, al leer el stock, ya lo encuentra en cero. Luego, por cada vendedor, se crea el pedido, su detalle y su pago, y se descuenta el stock. El precio sale siempre de la base, nunca del formulario.

```php
        foreach ($grupos as $idVendedor => $lineas) {
            ejecutar(
                "INSERT INTO pedido (codigo, fechaHora, idComprador, idVendedor, total, estado, motivoCancelacion) VALUES (?, NOW(), ?, ?, ?, 'Pendiente', '')",
                [$provisional, $residente["idResidente"], $idVendedor, $total]
            );
            $idPedido = (int) $bd->lastInsertId();
            $codigo = "KC-" . str_pad((string) $idPedido, 4, "0", STR_PAD_LEFT);
            ejecutar("UPDATE pedido SET codigo = ? WHERE idPedido = ?", [$codigo, $idPedido]);

            foreach ($lineas as $linea) {
                ejecutar(
                    "INSERT INTO detalle_pedido (idPedido, idPublicacion, titulo, cantidad, precioUnitario, subtotal) VALUES (?, ?, ?, ?, ?, ?)",
                    [$idPedido, $publicacion["idPublicacion"], $publicacion["titulo"], $linea["cantidad"], $publicacion["precio"], $linea["subtotal"]]
                );
                ejecutar("UPDATE publicacion SET stock = stock - ? WHERE idPublicacion = ?", [$linea["cantidad"], $publicacion["idPublicacion"]]);
            }

            ejecutar("INSERT INTO pago (idPedido, metodo, monto, estado) VALUES (?, ?, ?, 'Por pagar')", [$idPedido, $metodoPago, $total]);
            $codigos[] = $codigo;
        }

        $bd->commit();
    } catch (Throwable $error) {
        $bd->rollBack();
        throw $error;
    }

    vaciarCarrito();
```

Si cualquier paso falla, `rollBack()` deshace todo y la base queda exactamente como estaba: no puede existir un pedido sin su pago ni un stock descontado sin su pedido. Al terminar, el carrito se vacía con `unset($_SESSION["carrito"])`, sin tocar el resto de la sesión del residente.

---

# 6. EVALUACIÓN

## 6.1 Introducción

La fase de evaluación y pruebas concluye el ciclo de vida del avance y lo prepara para publicarlo en el servidor. Esta fase mide el nivel de calidad que ofrece al usuario la aplicación creada. Las pruebas se realizaron el 12 de noviembre de 2026 sobre el sitio en ejecución con PHP 8.2 y MariaDB 10.6, con los datos de ejemplo recién importados. Las herramientas empleadas son gratuitas: el validador oficial del W3C (Nu Html Checker, el mismo que funciona en validator.w3.org), las herramientas de desarrollo de Google Chrome y peticiones HTTP de prueba.

## 6.2 Validación de HTML

Como las páginas las genera PHP, no se validaron los archivos `.php`, sino **el HTML que el servidor envía al navegador**, que es lo que realmente recibe el usuario. Se validaron diez páginas: inicio, catálogo, catálogo filtrado, ficha de producto, registro, carrito con productos, panel del residente, panel de ventas, publicar y administración (con sus cuatro pestañas en el mismo documento), con las sesiones correspondientes iniciadas.

| Página | Errores | Advertencias |
|---|---|---|
| `index.php` | 0 | 0 |
| `catalogo.php` | 0 | 0 |
| `catalogo.php?categoria=postres&min=10&max=30` | 0 | 0 |
| `producto.php?id=1` | 0 | 0 |
| `registro.php` | 0 | 0 |
| `carrito.php` (Carmen, tres productos) | 0 | 0 |
| `panel.php` (Carmen) | 0 | 0 |
| `panel.php?pestana=ventas` (María) | 0 | 0 |
| `publicar.php` | 0 | 0 |
| `admin.php` (administración) | 0 | 0 |

El resultado es óptimo: ninguna página presenta errores ni advertencias.

![validator.w3.org con el código fuente de una página pegado y el mensaje "Document checking completed. No errors or warnings to show."](docs/capturas/45-w3c-html.png)

*Figura 20. Validación de HTML*

## 6.3 Validación de CSS

Se validó la hoja de estilos `css/estilo.css` con el validador de CSS del W3C. El resultado fue **"Document checking completed. No errors found."**: la hoja no contiene propiedades no reconocidas ni prefijos de navegador, porque todas las técnicas usadas (variables, grid, flexbox, transiciones, animaciones y consultas de medios) forman parte del estándar actual.

![jigsaw.w3.org/css-validator con el resultado sin errores para estilo.css](docs/capturas/46-w3c-css.png)

*Figura 21. Validación de CSS*

## 6.4 Validación de enlaces

Se extrajeron todos los enlaces y recursos (atributos `href` y `src`) de las diez páginas validadas y se pidió cada uno al servidor. De los **68 enlaces y recursos internos distintos**, 63 respondieron correctamente (código 200 o una redirección esperada). Los 5 restantes eran las direcciones de `admin.php`, que respondieron 403 porque la prueba se hizo con la sesión de un residente: es el comportamiento correcto, y con la sesión de la administración responden 200. No se encontraron enlaces rotos.

Los cuatro enlaces externos del pie (Facebook, Instagram, TikTok y WhatsApp) apuntan a direcciones válidas de cada red; las cuentas de Kercado en esas redes deben crearse antes de la publicación definitiva.

## 6.5 Validación de la resolución

Durante la especificación de requisitos se estableció como resolución de referencia 1366×768 píxeles, con adaptación a 768 y a 375 píxeles. Para comprobarlo de forma objetiva se abrió cada página en Google Chrome con las tres anchuras y se midió el ancho del documento (`document.documentElement.scrollWidth`) contra el ancho de la ventana. Si el documento es más ancho que la ventana, aparece desplazamiento horizontal.

| Página | 1366 px | 768 px | 375 px |
|---|---|---|---|
| `index.php` | Sin desborde | Sin desborde | Sin desborde |
| `catalogo.php` | Sin desborde | Sin desborde | Sin desborde |
| `producto.php` | Sin desborde | Sin desborde | Sin desborde |
| `registro.php` | Sin desborde | Sin desborde | Sin desborde |
| `carrito.php` | Sin desborde | Sin desborde | Sin desborde |
| `panel.php` (compras) | Sin desborde | Sin desborde | Sin desborde |
| `panel.php` (ventas) | Sin desborde | Sin desborde | Sin desborde |
| `publicar.php` | Sin desborde | Sin desborde | Sin desborde |
| `admin.php` | Sin desborde | Sin desborde | Sin desborde |

En las 27 combinaciones el documento cabe en la ventana (a 1366 y 768 px la diferencia de 15 píxeles corresponde a la barra de desplazamiento vertical). A 375 píxeles el menú se reemplaza por el botón desplegable y las tablas del panel y de la administración se desplazan dentro de su propio contenedor, sin mover la página.

![catálogo a 375 px con el menú desplegado, desde el modo de dispositivo de Chrome](docs/capturas/42-movil-menu.png)

![catálogo a 375 px con las tarjetas en una sola columna](docs/capturas/43-movil-catalogo.png)

*Figura 22. Validación de la resolución*

## 6.6 Validación de navegadores

Es importante de cara al usuario que la aplicación se visualice bien en los navegadores más usados. La aplicación se desarrolló y probó en Google Chrome, y el sitio publicado se recorrió después en Mozilla Firefox, en Microsoft Edge y en Safari para iPhone, abriendo el catálogo, la ficha, el carrito y el panel. En los cuatro navegadores la presentación y el comportamiento son equivalentes.

| Navegador | Resultado |
|---|---|
| Google Chrome | Correcto: es el navegador en el que se realizaron todas las pruebas de este capítulo |
| Mozilla Firefox | Correcto: la página de inicio se muestra igual que en Chrome (figura 23) |
| Microsoft Edge | Correcto: el sitio publicado se recorrió sin diferencias respecto a Chrome |
| Safari (iPhone) | Correcto: el sitio publicado se recorrió en un iPhone sin diferencias de presentación ni de comportamiento |

![página de inicio de Kercado en Google Chrome](docs/capturas/01-inicio-visitante.png)

![la misma página de inicio en Mozilla Firefox, sin diferencias de presentación](docs/capturas/51-firefox-inicio.png)

*Figura 23. Validación de navegadores*

## 6.7 Validación del sitio publicado

Las pruebas anteriores se realizaron en el entorno local. Para comprobar que el despliegue en InfinityFree se comporta igual, se recorrieron las páginas del sitio publicado en `https://kercado.infinityfreeapp.com/` y se registró lo que devolvió el servidor en cada caso.

| Dirección | Resultado obtenido |
|---|---|
| `/` | Página de inicio con los productos recientes leídos de la base del hosting |
| `/catalogo.php` | Catálogo con los 14 productos y sus categorías |
| `/producto.php?id=1` | Ficha de "Torta de Chocolate Casera" con su galería |
| `/registro.php` | Formulario de ingreso y de registro |
| `/carrito.php` sin sesión | Redirige a `registro.php?volver=carrito.php` |
| `/panel.php` sin sesión | Redirige a `registro.php?volver=panel.php` |
| `/admin.php` sin sesión | Redirige a `registro.php?volver=admin.php` |
| `/app/config.php` | 403 Forbidden: la carpeta `app/` no es accesible desde el navegador |

La base de datos del hosting contiene las siete tablas del script `sql/kercado.sql` con sus datos: `categoria` (5 filas), `residente` (17), `publicacion` (14), `imagen_publicacion` (21), `pedido` (12), `detalle_pedido` (12) y `pago` (12). Todas usan el motor InnoDB, necesario para las transacciones y las claves foráneas, y el cotejamiento `utf8mb4_unicode_ci`.

![phpMyAdmin del hosting con las siete tablas de if0_43425292_kercado, su número de filas, el motor InnoDB y el cotejamiento utf8mb4_unicode_ci](docs/capturas/58-pma-hosting-tablas.png)

*Figura 24. Base de datos del sitio publicado*

El sitio se sirve por HTTPS con certificado válido. Los datos que muestran las páginas provienen de la base `if0_43425292_kercado` alojada en `sql210.infinityfree.com`, lo que confirma que la conexión PDO del hosting funciona y que el único archivo distinto entre los dos entornos es `app/config.php`.

![catálogo del sitio publicado mostrando los 14 productos leídos de la base de datos del hosting](docs/capturas/56-produccion-catalogo.png)

*Figura 25. Catálogo en el sitio publicado*

![respuesta 403 Forbidden al pedir app/config.php en el sitio publicado](docs/capturas/57-produccion-config403.png)

*Figura 26. La carpeta app/ no es accesible desde el navegador*

## 6.8 Validación de la seguridad en el acceso a la zona privada y de administración

Para entrar en la zona privada, el usuario debe ingresar desde `registro.php` con un correo y una contraseña correctos de una cuenta activa. Los datos se envían por POST con su token; el servidor compara la contraseña con `password_verify()` y, si es correcta, regenera el identificador de sesión y guarda al residente en la sesión. En caso contrario devuelve un mensaje: datos incorrectos (sin decir si falló el correo o la contraseña), cuenta pendiente de validación o cuenta inactiva.

Se realizaron las siguientes pruebas directamente contra el servidor:

| Prueba | Respuesta esperada | Respuesta obtenida |
|---|---|---|
| Abrir `panel.php` sin sesión | Redirigir al ingreso recordando la página | 302 → `registro.php?volver=panel.php` |
| Abrir `admin.php` con la sesión de un residente | Acceso denegado | 403 |
| Ingresar con `sofia.mendoza@kercado.pe` (pendiente) | Rechazo con mensaje de cuenta pendiente | Rechazado con el mensaje correspondiente |
| Enviar un formulario del carrito sin token CSRF | Rechazo | 400 |
| Abrir `salir.php` con un enlace (GET) | No cerrar la sesión | 405 |
| Abrir `app/config.php` desde el navegador | Bloqueado | 403 |
| Abrir `app/almacen.php` desde el navegador | Bloqueado | 403 |
| Abrir `uploads/.htaccess` desde el navegador | Bloqueado | 403 |
| Desactivar a un residente con sesión abierta | Pierde el acceso en su siguiente clic | Redirigido al ingreso |

Todas las pruebas dieron el resultado esperado. La vista de la administración no está escondida, sino protegida en el servidor: aunque un residente conozca su dirección, no puede abrirla.

## 6.9 Pruebas funcionales

Se recorrió el ciclo completo de compra y venta con las cuentas de prueba, comprobando en la base de datos el efecto de cada paso:

| Paso | Resultado |
|---|---|
| Carmen agrega 2 tortas de chocolate (de María, stock 12) y 4 panes baguette (de Micaela, stock 40) y confirma con Yape | Se crean dos pedidos, `KC-0135` (María, S/ 48.00) y `KC-0136` (Micaela, S/ 10.00), ambos Pendiente con pago Por pagar |
| Stock después de confirmar | 12 → 10 y 40 → 36 |
| María cancela `KC-0135` con el motivo "no tengo stock" | Pedido Cancelado, pago Anulado, stock de la torta de vuelta a 12 |
| Carmen publica "Chicha casera" con una foto JPG | Publicación creada con la foto guardada en `uploads/` con nombre aleatorio; visible en el catálogo |
| Registro de una cuenta nueva | Queda Pendiente y no puede ingresar; la administración la activa y desde ese momento ingresa |
| Ingreso con "recordar mi correo" | Cookie `kercado_correo` de 30 días, `HttpOnly` y `SameSite=Lax`; la siguiente visita muestra el correo escrito |

Después de las pruebas se importó otra vez `sql/kercado.sql` para dejar los datos en su estado inicial.

---

# 7. CONCLUSIÓN

A continuación se resume el trabajo realizado. El primer paso fue revisar los requisitos del avance anterior y lo que el curso pedía para este: PHP, base de datos, sesiones y una vista de administración. En segundo lugar, se transformó el diagrama de clases en un modelo relacional normalizado de siete tablas. Como el sitio ya tenía una arquitectura de tres capas, el diseño consistió en mover la persistencia al servidor y fijar, en un contrato común, los nombres de las tablas, las funciones y los campos de cada formulario. A continuación se realizó la etapa a la que más tiempo se dedicó, la implementación: la base común (`app/`, la plantilla y el script SQL) y, en paralelo, la conversión de cada página a PHP por su responsable. Por último, se comprobó el funcionamiento del sistema con las pruebas del capítulo anterior.

## 7.1 Valoración del trabajo realizado

El tercer avance confirmó que la decisión de separar el sitio en capas desde el principio fue la correcta. El informe del avance 2 decía que, al llegar la base de datos, bastaría con reescribir el archivo de acceso a los datos conservando los nombres de sus funciones. Así ocurrió: `almacen.js` se convirtió en `almacen.php` con las mismas funciones, y cada página se pudo convertir a PHP sabiendo exactamente qué datos iba a recibir.

Llevar la aplicación al servidor resolvió las limitaciones que el avance anterior reconocía. Las contraseñas ya no se guardan legibles, sino como hash. Las validaciones se repiten en el servidor, porque el navegador se puede saltar. La administración por fin puede aprobar a los nuevos residentes, algo imposible cuando cada navegador tenía su propia copia de los datos. Y la información es la misma para todos los vecinos.

Trabajar con una base de datos real obligó a pensar en situaciones que en el navegador no existían, como dos vecinos comprando a la vez el último producto, un pedido que queda a medio guardar o un formulario enviado desde otra página. Resolverlas con transacciones, bloqueos de fila y tokens CSRF, todo en una sola capa, mantuvo las reglas iguales en todo el sitio. La validación del W3C sin errores y las pruebas de seguridad confirman que el resultado es sólido.

Por tratarse de un prototipo académico, la funcionalidad no es completa: tres requerimientos quedan pendientes y uno es parcial. Sin embargo, el ciclo completo de compra, venta y administración está implementado y probado, por lo que se considera un trabajo realizado satisfactoriamente.

## 7.2 Posibles ampliaciones

A continuación se listan las ampliaciones que podrían implementarse sobre el prototipo:

- Edición del perfil del residente, con cambio de contraseña.
- Modificación de una publicación propia, incluida la galería de varias fotos.
- Calificación de los pedidos entregados, con la tabla `calificacion` prevista en el diagrama de clases.
- Reportes de la administración por rango de fechas, con los productos más vendidos y las categorías con más movimiento.
- Registro del motivo cuando la administración observa una publicación, y aviso al vendedor.
- Notificación al vendedor cuando recibe un pedido nuevo, por correo o mensaje.
- Recuperación de contraseña por correo electrónico.
- Límite de intentos de ingreso para frenar los ataques de fuerza bruta.

---

# 8. BIBLIOGRAFÍA

- Apuntes y material del curso Taller de Programación Web, Universidad Tecnológica del Perú, sesiones 11 a 15.
- Manual oficial de PHP. https://www.php.net/manual/es/
- Documentación de PDO. https://www.php.net/manual/es/book.pdo.php
- Documentación de MariaDB. https://mariadb.com/kb/es/
- MDN Web Docs. HTML, CSS y JavaScript. https://developer.mozilla.org/es/
- W3C. HTML Living Standard, CSS Snapshot, WCAG 2.1 y WAI-ARIA 1.2. https://www.w3.org/
- W3C. Nu Html Checker. https://validator.w3.org/
- OWASP. Cheat Sheet Series: SQL Injection Prevention, Cross Site Scripting Prevention y Cross-Site Request Forgery Prevention. https://cheatsheetseries.owasp.org/
- Buendía García, F. *Una guía para la realización y supervisión de proyectos final de carrera en el ámbito de la web*. Editorial Universidad Politécnica de Valencia.
- ANSI/IEEE Std. 830. Guía del IEEE para la especificación de requerimientos software.

---

# ANEXO: CAPTURAS DEL SITIO

Las capturas se toman con los datos de ejemplo recién importados, iniciando sesión con las cuentas de prueba.

| Figura | Captura |
|---|---|
| 23 | ![página de inicio con sesión iniciada (index.php)](docs/capturas/40-inicio-con-sesion.png) |
| 24 | ![catálogo filtrado por la categoría Postres (catalogo.php)](docs/capturas/03-catalogo-filtros.png) |
| 25 | ![ficha de producto con galería y selector de cantidad (producto.php)](docs/capturas/05-ficha-producto.png) |
| 26 | ![ingreso y registro, con errores debajo de los campos (registro.php)](docs/capturas/07-registro-errores.png) |
| 27 | ![carrito agrupado por vendedor con el método de pago (carrito.php)](docs/capturas/14-carrito-dos-vendedores.png) |
| 28 | ![aviso con los códigos de los pedidos en Mis compras (panel.php)](docs/capturas/17-pedidos-registrados.png) |
| 29 | ![publicación de un producto con vista previa de la foto (publicar.php)](docs/capturas/20-publicar-formulario.png) |
| 30 | ![panel de la vendedora, pestaña Mis ventas (panel.php?pestana=ventas)](docs/capturas/22-mis-ventas-pendiente.png) |
| 31 | ![administración, residentes por validar (admin.php)](docs/capturas/33-residentes-pendientes.png) |
| 32 | ![chat de ayuda abierto respondiendo una pregunta](docs/capturas/41-chat-ayuda.png) |
| 33 | ![versión para teléfono, menú desplegado y catálogo](docs/capturas/42-movil-menu.png) ![versión para teléfono, menú desplegado y catálogo](docs/capturas/43-movil-catalogo.png) ![versión para teléfono, menú desplegado y catálogo](docs/capturas/44-movil-panel.png) |
