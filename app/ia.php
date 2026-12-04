<?php
/*
  hecho por piero. aquí vive el asistente del chat de ayuda, esta parte habla
  con la api de gemini desde el servidor con curl, así la clave se queda en el
  hosting y nunca llega al navegador del vecino, y si gemini no contesta
  tenemos las respuestas por palabra clave que ya usaba el chat del avance 2
*/

require_once __DIR__ . "/config.php";

// la dirección de la api, el modelo se pega al final junto con el método
// generateContent, que es el que devuelve una sola respuesta completa
const IA_URL_BASE = "https://generativelanguage.googleapis.com/v1beta/models/";

// esperamos poco a propósito, si gemini tarda más que esto preferimos
// contestar con el respaldo antes que dejar al vecino mirando el reloj
const IA_SEGUNDOS_ESPERA = 8;

// le damos un techo a la respuesta para que el asistente conteste corto y
// para no gastar la cuota gratuita de la api
const IA_TOPE_RESPUESTA = 320;


// las reglas de kercado que el asistente tiene que respetar, se las mandamos
// en cada pregunta porque la api no recuerda nada entre una llamada y otra
function instruccionDelAsistente(): string
{
    return "Eres el asistente de ayuda de Kercado, el marketplace de los "
        . "residentes del condominio Las Palmas 357, en Chorrillos, Lima. "
        . "Respondes siempre en español, con tono cercano y breve, de dos a "
        . "cuatro frases, sin listas ni títulos. "
        . "Reglas de Kercado que tienes que respetar: cada residente compra y "
        . "vende con la misma cuenta, no hay cuentas separadas de comprador y "
        . "de vendedor; al registrarse la cuenta queda pendiente hasta que la "
        . "administración del condominio la valida comparando la torre y el "
        . "departamento con el padrón de residentes; Kercado no cobra, no "
        . "procesa pagos y no hace entregas, solo registra el pedido y el "
        . "método de pago acordado, que puede ser efectivo contra entrega, "
        . "Yape o Plin, y los vecinos lo arreglan entre ellos; los estados de "
        . "un pedido son Pendiente, Aceptado, En preparación, Entregado y "
        . "Cancelado. "
        . "Nunca prometas cobros, pagos en línea, seguimiento de envíos ni "
        . "nada que el sitio no haga. Si te preguntan algo que no tiene que "
        . "ver con Kercado, dilo con amabilidad en una frase y ofrece ayudar "
        . "con el condominio.";
}

// arma el arreglo que la api espera, primero las preguntas y respuestas
// anteriores y al final la pregunta nueva, así el asistente entiende el hilo
function contenidosParaIa(string $pregunta, array $historial): array
{
    $contenidos = [];

    foreach ($historial as $turno) {
        if (!isset($turno["quien"]) || !isset($turno["texto"])) {
            continue;
        }

        // la api solo acepta los papeles user y model, lo que escribió el
        // vecino va como user y lo que contestó el asistente como model
        $papel = $turno["quien"] === "asistente" ? "model" : "user";

        $contenidos[] = [
            "role" => $papel,
            "parts" => [["text" => (string) $turno["texto"]]],
        ];
    }

    $contenidos[] = [
        "role" => "user",
        "parts" => [["text" => $pregunta]],
    ];

    return $contenidos;
}

// le pregunta a gemini y devuelve si salió bien, el texto de la respuesta y
// un motivo corto cuando falla, el motivo lo usamos nosotros para saber qué
// pasó y nunca lleva la clave ni el detalle técnico de la api
function responderConIa(string $pregunta, array $historial = []): array
{
    $sinRespuesta = ["ok" => false, "texto" => "", "motivo" => ""];

    // si el equipo todavía no pegó su clave en config.php no tiene sentido
    // llamar a nada, el chat sigue andando con el respaldo
    if (!defined("IA_CLAVE") || trim((string) IA_CLAVE) === "") {
        $sinRespuesta["motivo"] = "el asistente no tiene clave configurada";
        return $sinRespuesta;
    }

    // en algunos hostings gratuitos curl no viene instalado, lo revisamos
    // antes de usarlo para que la página no se caiga con un error de php
    if (!function_exists("curl_init")) {
        $sinRespuesta["motivo"] = "el servidor no puede salir a internet";
        return $sinRespuesta;
    }

    $modelo = defined("IA_MODELO") && IA_MODELO !== "" ? IA_MODELO : "gemini-3.5-flash-lite";

    $cuerpo = [
        "systemInstruction" => [
            "parts" => [["text" => instruccionDelAsistente()]],
        ],
        "contents" => contenidosParaIa($pregunta, $historial),
        "generationConfig" => [
            "temperature" => 0.4,
            "maxOutputTokens" => IA_TOPE_RESPUESTA,
        ],
    ];

    $json = json_encode($cuerpo, JSON_UNESCAPED_UNICODE);

    if ($json === false) {
        $sinRespuesta["motivo"] = "no pudimos armar la pregunta";
        return $sinRespuesta;
    }

    // la clave viaja en una cabecera y no en la dirección, así no queda
    // escrita en los registros del servidor ni en el historial del navegador
    $curl = curl_init(IA_URL_BASE . rawurlencode($modelo) . ":generateContent");

    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, $json);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "x-goog-api-key: " . IA_CLAVE,
    ]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_TIMEOUT, IA_SEGUNDOS_ESPERA);
    curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 4);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 2);

    $respuesta = curl_exec($curl);
    $codigo = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $fallo = curl_errno($curl) !== 0;

    curl_close($curl);

    // aquí caemos cuando el hosting bloquea las conexiones salientes, que es
    // lo que suele pasar en los planes gratuitos, o cuando se acabó el tiempo
    if ($fallo || $respuesta === false) {
        $sinRespuesta["motivo"] = "no pudimos conectarnos con el asistente";
        return $sinRespuesta;
    }
    if ($codigo !== 200) {
        $sinRespuesta["motivo"] = "el asistente contestó con un error";
        return $sinRespuesta;
    }

    $datos = json_decode((string) $respuesta, true);

    if (!is_array($datos)) {
        $sinRespuesta["motivo"] = "la respuesta del asistente llegó incompleta";
        return $sinRespuesta;
    }

    $texto = textoDeLaRespuesta($datos);

    // gemini puede devolver una respuesta sin texto cuando bloquea la
    // pregunta por su propia moderación, ahí también usamos el respaldo
    if ($texto === "") {
        $sinRespuesta["motivo"] = "el asistente no pudo responder esa pregunta";
        return $sinRespuesta;
    }

    return ["ok" => true, "texto" => $texto, "motivo" => ""];
}

// saca el texto de donde lo pone la api, que es la primera candidata y dentro
// de ella las partes de su contenido, revisamos cada paso porque si algo no
// vino preferimos devolver vacío antes que un aviso de php en la página
function textoDeLaRespuesta(array $datos): string
{
    if (!isset($datos["candidates"][0]["content"]["parts"])) {
        return "";
    }

    $partes = $datos["candidates"][0]["content"]["parts"];

    if (!is_array($partes)) {
        return "";
    }

    $texto = "";

    foreach ($partes as $parte) {
        if (isset($parte["text"]) && is_string($parte["text"])) {
            $texto = $texto . $parte["text"];
        }
    }

    return trim($texto);
}


// el respaldo, son las mismas respuestas por palabra clave que tiene
// responderPregunta() en js/base.js, las repetimos en php para que chat.php
// pueda contestar igual cuando gemini no está disponible
function respuestaDeRespaldo(string $pregunta): string
{
    // comparamos en minúscula con mb_strtolower para que las tildes y las
    // eñes también bajen bien
    $texto = mb_strtolower($pregunta, "UTF-8");

    if (contienePalabra($texto, ["contraseña", "clave"])) {
        return "Si olvidaste tu contraseña, acércate a la oficina de administración en la Torre A, ellos la restablecen después de confirmar que eres tú.";
    }
    if (contienePalabra($texto, ["cuenta", "validar", "valido", "pendiente"])) {
        return "Al registrarte tu cuenta queda pendiente, la administración revisa que vivas en el condominio y la activa, después ya puedes comprar y vender.";
    }
    if (contienePalabra($texto, ["pago", "pagar", "yape", "plin", "efectivo"])) {
        return "Kercado no cobra nada, al confirmar el pedido eliges cómo le pagas al vecino, en efectivo contra entrega, por Yape o por Plin, y lo arreglan entre ustedes.";
    }
    if (contienePalabra($texto, ["entrega", "delivery", "envío", "envio"])) {
        return "Kercado no hace entregas, el vecino que vende te avisa cuando está listo y coordinan dentro del condominio, el horario de entrega sale en cada producto.";
    }
    if (contienePalabra($texto, ["vend", "public"])) {
        return "Con tu misma cuenta entra a Mi panel y elige publicar producto, pon la foto, el precio y el stock, los pedidos que te hagan aparecen en Mis ventas.";
    }
    if (contienePalabra($texto, ["compr"])) {
        return "Busca en el catálogo, agrega lo que quieras al carrito y confirma el pedido eligiendo cómo vas a pagar, cada vendedor recibe su propio pedido.";
    }

    return "No encontré una respuesta para eso, prueba con palabras como comprar, vender, pago, entrega o cuenta, o escríbele a la administración del condominio.";
}

// dice si alguna de esas palabras aparece en la pregunta
function contienePalabra(string $texto, array $palabras): bool
{
    foreach ($palabras as $palabra) {
        if (mb_strpos($texto, $palabra) !== false) {
            return true;
        }
    }

    return false;
}
