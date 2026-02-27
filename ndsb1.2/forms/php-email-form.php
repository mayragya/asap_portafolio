<?php
// assets/vendor/php-email-form/php-email-form.php
class PHP_Email_Form {
  public $to;
  public $from_name;
  public $from_email;
  public $subject;
  public $ajax = true;
  private $messages = [];

  public function add_message($message, $label, $length = 0) {
    if(!$message) return;
    $this->messages[] = ($label ? "$label: " : "") . trim($message);
  }

  public function send() {
    if(!$this->to) return 'Error: destinatario vacío.';
    $body = implode("\n\n", $this->messages);

    $headers  = "From: {$this->from_name} <{$this->from_email}>\r\n";
    $headers .= "Reply-To: {$this->from_email}\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    return mail($this->to, $this->subject, $body, $headers) ? 'OK' : 'Error: no se pudo enviar el correo.';
  }
}
