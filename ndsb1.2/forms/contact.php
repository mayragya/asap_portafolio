<?php
// /desarrollo/forms/contact.php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

function respond($m){ echo $m; exit; }

// Cargar librería con ruta absoluta
$lib = dirname(__DIR__) . '/assets/vendor/php-email-form/php-email-form.php';
if (!file_exists($lib)) respond('ERROR: no encuentro la librería en: ' . $lib);
require $lib;

// Datos POST
$name    = isset($_POST['name'])    ? $_POST['name']    : '';
$email   = isset($_POST['email'])   ? $_POST['email']   : '';
$subject = isset($_POST['subject']) ? $_POST['subject'] : 'Mensaje desde el sitio';
$message = isset($_POST['message']) ? $_POST['message'] : '';

if ($name === '' || $email === '' || $message === '') respond('ERROR: datos incompletos');

// Destino (pon aquí el que quieras recibir)
$receiving_email_address = 'contacto@ndes.com.mx';

$contact = new PHP_Email_Form;
$contact->to         = $receiving_email_address;
$contact->from_name  = $name;
$contact->from_email = 'no-reply@ndes.com.mx';   // remitente del dominio
$contact->reply_to   = $email;                   // <-- para que al responder vaya al usuario
$contact->subject    = $subject;

$contact->add_message($name,    'Nombre');
$contact->add_message($email,   'Email');
$contact->add_message($message, 'Mensaje');

echo $contact->send(); // 'OK' o mensaje de error
