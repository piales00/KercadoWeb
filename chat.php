<?php
/*
  hecho por piero. a esta página la llama el chat de ayuda con fetch, recibe
  la pregunta del vecino, le pide la respuesta a gemini desde el servidor y
  devuelve json, el navegador nunca ve la clave de la api porque la llamada
  sale desde aquí. no hace falta haber ingresado, el chat también ayuda al
  visitante que todavía no tiene cuenta
*/

require_once __DIR__ . "/app/funciones.php";
require_once __DIR__ . "/app/ia.php";

// cuántas preguntas deja el sitio por sesión, con esto una visita no se come
// la cuota gratuita de la api, pasado el tope seguimos contestando con el
// respaldo de palabras clave
const CHAT_TOPE_PREGUNTAS = 20;

// cuántas preguntas y respuestas anteriores le mandamos a gemini, guardamos
// pocas para que la sesión no crezca y la llamada siga siendo corta
const CHAT_TURNOS_GUARDADOS = 6;

header("Content-Type: application/json; charset=utf-8");

// esta página solo trabaja con post porque recibe datos, si alguien la abre
// escribiendo la dirección le contestamos con el 405 de método no permitido
if (!seEnvioFormulario()) {
    http_response_code(405);
    header("Allow: POST");
    echo json_encode(["ok" => false, "texto" => "Esta dirección solo recibe preguntas del chat."], JSON_UNESCAPED_UNICODE);
    exit;
}

// el mismo token que llevan los formularios del sitio, así solo nuestro chat
// puede usar esta página, no lo comprobamos con comprobarCsrf() porque esa
// función responde html y aquí el navegador espera json
if (empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], textoPost("csrf"))) {
    http_response_code(400);
    echo json_encode(["ok" => false, "texto" => "Recarga la página y vuelve a escribir tu pregunta."], JSON_UNESCAPED_UNICODE);
    exit;
}

$pregunta = textoPost("pregunta");

if ($pregunta === "") {
    http_response_code(400);
    echo json_encode(["ok" => false, "texto" => "Escribe tu pregunta antes de enviarla."], JSON_UNESCAPED_UNICODE);
    exit;
}

// cortamos la pregunta a 300 caracteres, el campo del chat ya limita menos
// que esto pero volvemos a revisarlo aquí porque alguien podría mandar el
// post sin pasar por nuestra página
$pregunta = mb_substr($pregunta, 0, 300, "UTF-8");

if (!isset($_SESSION["chatPreguntas"])) {
    $_SESSION["chatPreguntas"] = 0;
}
if (!isset($_SESSION["chatHistorial"]) || !is_array($_SESSION["chatHistorial"])) {
    $_SESSION["chatHistorial"] = [];
}

$respuesta = ["ok" => false, "texto" => "", "motivo" => ""];

if ($_SESSION["chatPreguntas"] < CHAT_TOPE_PREGUNTAS) {
    $_SESSION["chatPreguntas"] = $_SESSION["chatPreguntas"] + 1;
    $respuesta = responderConIa($pregunta, $_SESSION["chatHistorial"]);
}

// si gemini no contestó, por el tope, porque no hay clave o porque el hosting
// no deja salir a internet, el vecino igual recibe una respuesta útil
if ($respuesta["ok"]) {
    $texto = $respuesta["texto"];
    $fuente = "ia";
} else {
    $texto = respuestaDeRespaldo($pregunta);
    $fuente = "local";
}

// guardamos el hilo en la sesión para que la siguiente pregunta tenga
// contexto, y dejamos solo los últimos turnos
$_SESSION["chatHistorial"][] = ["quien" => "vecino", "texto" => $pregunta];
$_SESSION["chatHistorial"][] = ["quien" => "asistente", "texto" => $texto];
$_SESSION["chatHistorial"] = array_slice($_SESSION["chatHistorial"], -CHAT_TURNOS_GUARDADOS);

echo json_encode([
    "ok" => true,
    "texto" => $texto,
    "fuente" => $fuente,
], JSON_UNESCAPED_UNICODE);
