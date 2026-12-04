<?php
/*
  hecho por piero. esta es la copia de ejemplo de config.php, sin claves
  reales, para que cualquiera del equipo sepa qué valores poner. para usarla
  se copia como config.php y se completan los datos de su servidor.
*/

// el servidor de mysql, en xampp es localhost y en infinityfree es el que
// sale en el panel, algo como sqlXXX.infinityfree.com
define("BD_SERVIDOR", "localhost");

// el nombre de la base, en xampp la creamos como kercado y en infinityfree
// el panel le pone delante el usuario, queda como if0_XXXXXXXX_kercado
define("BD_NOMBRE", "kercado");

// el usuario y la clave de mysql, en xampp es root sin clave y en
// infinityfree son los que da el panel en la parte de mysql
define("BD_USUARIO", "root");
define("BD_CLAVE", "");

// la clave de la api de gemini, que es la que usa el chat de ayuda para
// contestar, se saca gratis en aistudio.google.com entrando con una cuenta de
// google y creando una api key. aquí la dejamos vacía porque config.php no se
// sube al repositorio, cada uno pega su clave en su copia, y si queda vacía el
// chat sigue funcionando con las respuestas por palabra clave
define("IA_CLAVE", "");

// el modelo de gemini que le pedimos, elegimos el flash lite porque es el más
// rápido y el más barato, y para responder dudas del condominio alcanza
define("IA_MODELO", "gemini-3.5-flash-lite");

// mientras probamos en xampp lo dejamos en true para ver el error técnico,
// en el hosting va en false para que el vecino no vea detalles de la base
define("MODO_DESARROLLO", true);
