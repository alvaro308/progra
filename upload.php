<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Formulario de Datos de Cliente</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; max-width: 700px; margin: auto; }
    label { display:block; margin-top:12px; font-weight:700; }
    input, textarea, select { width:100%; padding:8px; margin-top:6px; box-sizing:border-box; }
    .small { font-size:0.9em; color:#555; }
    .error { color:#b00020; font-weight:700; }
    button { margin-top:14px; padding:10px 16px; }
  </style>
</head>
<body>
  <h3>Solicitud de Datos de Cliente</h3>

  <form id="clientForm" action="upload.php" method="post" enctype="multipart/form-data" novalidate>
    <label for="nombre">Nombre completo</label>
    <input id="nombre" name="nombre" type="text" required maxlength="100" />

    <label for="email">Correo electrónico</label>
    <input id="email" name="email" type="email" required maxlength="150" />

    <label for="telefono">Teléfono</label>
    <input id="telefono" name="telefono" type="tel" pattern="^[0-9+\-\s()]{7,20}$" />

    <label for="empresa">Empresa</label>
    <input id="empresa" name="empresa" type="text" maxlength="100" />

    <label for="direccion">Dirección</label>
    <input id="direccion" name="direccion" type="text" maxlength="200" />

    <label for="tipo">Tipo de cliente</label>
    <select id="tipo" name="tipo" required>
      <option value="">Seleccione...</option>
      <option value="particular">Particular</option>
      <option value="empresa">Empresa</option>
      <option value="proveedor">Proveedor</option>
    </select>

    <label for="notas">Notas adicionales</label>
    <textarea id="notas" name="notas" rows="4" maxlength="1000"></textarea>

    <label for="archivo">Subir archivo compatible <span class="small">(.pdf, .jpg, .png) — máximo 10 MB</span></label>
    <input id="archivo" name="archivo" type="file" accept=".pdf,image/png,image/jpeg" required />

    <div id="fileInfo" class="small"></div>
    <div id="formError" class="error" role="alert" aria-live="polite"></div>

    <button type="submit">Enviar</button>
  </form>

  <script>
    const form = document.getElementById('clientForm');
    const fileInput = document.getElementById('archivo');
    const fileInfo = document.getElementById('fileInfo');
    const formError = document.getElementById('formError');
    const MAX_BYTES = 10 * 1024 * 1024; // 10 MB

    fileInput.addEventListener('change', () => {
      formError.textContent = '';
      fileInfo.textContent = '';
      const f = fileInput.files[0];
      if (!f) return;
      const sizeMB = (f.size / (1024*1024)).toFixed(2);
      fileInfo.textContent = `Archivo: ${f.name} — ${sizeMB} MB`;
      if (f.size > MAX_BYTES) {
        formError.textContent = 'El archivo excede el tamaño máximo permitido de 10 MB.';
      }
    });

    form.addEventListener('submit', (e) => {
      formError.textContent = '';
      // Validación nativa
      if (!form.checkValidity()) {
        formError.textContent = 'Por favor, complete los campos obligatorios correctamente.';
        e.preventDefault();
        return;
      }
      // Validación de archivo
      const f = fileInput.files[0];
      if (!f) {
        formError.textContent = 'Debe seleccionar un archivo.';
        e.preventDefault();
        return;
      }
      if (f.size > MAX_BYTES) {
        formError.textContent = 'El archivo excede el tamaño máximo permitido de 10 MB.';
        e.preventDefault();
        return;
      }
      // Opcional: comprobar tipo MIME básico
      const allowed = ['application/pdf','image/png','image/jpeg'];
      if (!allowed.includes(f.type)) {
        formError.textContent = 'Tipo de archivo no permitido.';
        e.preventDefault();
        return;
      }
      // Si todo está bien, el formulario se envía al servidor
    });
  </script>
</body>
</html>


<?php
// upload.php
// Asegúrate de ajustar permisos y rutas según tu servidor
$maxBytes = 10 * 1024 * 1024; // 10 MB
$uploadDir = __DIR__ . '/uploads/';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo "Método no permitido.";
  exit;
}

if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
  echo "Error en la subida del archivo.";
  exit;
}

$file = $_FILES['archivo'];
if ($file['size'] > $maxBytes) {
  echo "El archivo excede el tamaño máximo permitido de 10 MB.";
  exit;
}

$allowed = ['application/pdf','image/png','image/jpeg'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mime, $allowed)) {
  echo "Tipo de archivo no permitido.";
  exit;
}

// Generar nombre seguro
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$base = bin2hex(random_bytes(8));
$target = $uploadDir . $base . '.' . $ext;

if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if (move_uploaded_file($file['tmp_name'], $target)) {
  // Aquí puedes guardar los demás datos del formulario en la base de datos
  echo "Archivo subido correctamente.";
} else {
  echo "Error al mover el archivo.";
}
