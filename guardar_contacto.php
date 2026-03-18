<?php
// ================== CONFIGURACIÓN ==================

$host = "localhost";
$usuario = "contactos_user";
$password = "gorditosybonitos777";
$base = "contactos_web";

// DESTINATARIO PRINCIPAL (VISIBLE)
$correoDestino = "ventas@dmfindustrial.com.mx";

// COPIA OCULTA (BCC)
$copiaOculta = "j.comezana@dmfindustrial.com.mx";

// REMITENTE (CORREO DEL DOMINIO)
$correoRemitente = "info@dmfindustrial.com.mx";

// ==================================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: index.html");
  exit;
}

// DATOS DEL FORMULARIO
$nombre  = trim($_POST['nombre']);
$correo  = trim($_POST['correo']);
$empresa = trim($_POST['empresa']);
$asunto  = trim($_POST['asunto']);
$mensajeUsuario = trim($_POST['mensaje']);

// CONEXIÓN BD
$conn = new mysqli($host, $usuario, $password, $base);
if ($conn->connect_error) {
  die("Error de conexión con la base de datos");
}

// GUARDAR EN BD
$stmt = $conn->prepare(
  "INSERT INTO contactos (nombre, correo, empresa, motivo)
   VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $nombre, $correo, $empresa, $mensajeUsuario);
$stmt->execute();

// CORREO
$asuntoCorreo = "Contacto web: " . $asunto;

$mensajeCorreo = "
Nuevo mensaje desde el sitio web

Nombre: $nombre
Correo: $correo
Empresa: $empresa

Asunto: $asunto

Mensaje:
$mensajeUsuario
";

// HEADERS CORRECTOS
$headers  = "From: Sitio Web <$correoRemitente>\r\n";
$headers .= "Reply-To: $correo\r\n";
$headers .= "Bcc: $copiaOculta\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8";

// ENVIAR
mail($correoDestino, $asuntoCorreo, $mensajeCorreo, $headers);

// CERRAR
$stmt->close();
$conn->close();

// REDIRIGIR (OPCIONAL)
header("Location: gracias.html");
exit;
?>
