<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$lib = dirname(__DIR__) . '/assets/vendor/php-email-form/php-email-form.php';
echo "Probando incluir: $lib<br>";

if (!file_exists($lib)) {
  exit("NO ENCONTRADO");
}

require $lib;

if (class_exists('PHP_Email_Form')) {
  echo "LIB OK";
} else {
  echo "LIB CARGADA PERO SIN CLASE";
}
