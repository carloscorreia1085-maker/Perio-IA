<?php
// DESACTIVAR ERRORES EN PANTALLA (Para evitar que warnings rompan el PDF)
error_reporting(0);
ini_set('display_errors', 0);

// Iniciar buffer de salida
if (ob_get_length()) ob_clean();
ob_start();

header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

// Incluir librerías
require_once('tcpdf/tcpdf.php');
include 'conexion.php';
$conn->set_charset("utf8mb4");

// Limpiar buffer después de los includes por si conexion.php tiene espacios
ob_end_clean();
ob_start();

// Validar ID del paciente
if (!isset($_GET['id_paciente'])) { 
    die('<div style="font-family:sans-serif; text-align:center; padding:50px; color:#c62828;">Error: Debe proporcionar un ID de paciente.</div>'); 
}

$id_paciente = $conn->real_escape_string($_GET['id_paciente']);

// ---------------------------------------------------------
// 1. OBTENCIÓN DE DATOS
// ---------------------------------------------------------

// Datos del Paciente
$sql = "SELECT * FROM paciente WHERE id_paciente = '$id_paciente'";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) { 
    die('<div style="font-family:sans-serif; text-align:center; padding:50px; color:#c62828;">Error: Paciente no encontrado en la base de datos.</div>'); 
}

$paciente = $result->fetch_assoc();

// Calcular edad exacta
$edad = 'N/A';
if (!empty($paciente['fecha_nacimiento'])) {
    $fn = new DateTime($paciente['fecha_nacimiento']);
    $hoy = new DateTime();
    $edad = $hoy->diff($fn)->y . ' años';
}

// Datos de Diagnósticos (con radiografía asociada si existe)
$sql_diag = "SELECT d.*, r.ruta_archivo 
             FROM diagnostico d 
             LEFT JOIN radiografia r ON d.id_radiografia = r.id_radiografia 
             WHERE d.id_paciente = '$id_paciente' 
             ORDER BY d.fecha_diagnostico DESC";
$result_diag = $conn->query($sql_diag);

// Datos de Radiografías (todas las asociadas)
$sql_rad = "SELECT r.* 
            FROM radiografia r 
            INNER JOIN diagnostico d ON r.id_radiografia = d.id_radiografia 
            WHERE d.id_paciente = '$id_paciente' 
            GROUP BY r.id_radiografia
            ORDER BY r.id_radiografia DESC";
$result_rad = $conn->query($sql_rad);

// ---------------------------------------------------------
// 2. CONFIGURACIÓN DEL PDF
// ---------------------------------------------------------

class DentalPDF extends TCPDF {
    // Cabecera personalizada
    public function Header() {
        // Fondo del header
        $this->SetFillColor(250, 250, 250);
        $this->Rect(0, 0, 210, 45, 'F');
        
        // Franja superior azul
        $this->SetFillColor(13, 71, 161); // Azul oscuro corporativo
        $this->Rect(0, 0, 210, 5, 'F');
        
        // Logo / Icono Dental (Simulado con formas geométricas)
        $this->SetFillColor(255, 255, 255);
        $this->SetDrawColor(33, 150, 243);
        $this->SetLineWidth(0.5);
        $this->Circle(25, 25, 12, 0, 360, 'DF');
        // Diente estilizado
        $this->SetFillColor(33, 150, 243);
        $this->RoundedRect(19, 21, 12, 14, 2, '1111', 'F');
        $this->RoundedRect(16, 18, 5, 8, 1, '1111', 'F'); // Raíz 1
        $this->RoundedRect(29, 18, 5, 8, 1, '1111', 'F'); // Raíz 2
        
        // Título de la Clínica
        $this->SetFont('helvetica', 'B', 20);
        $this->SetTextColor(13, 71, 161);
        $this->SetXY(45, 15);
        $this->Cell(0, 10, 'CLÍNICA DENTAL INTEGRAL', 0, 1, 'L');
        
        // Título del Documento
        $this->SetFont('helvetica', 'I', 12);
        $this->SetTextColor(84, 110, 122);
        $this->SetXY(45, 25);
        $this->Cell(0, 10, 'Informe Clínico y Diagnóstico Periodontal', 0, 1, 'L');
        
        // Fecha y Hora
        $this->SetFont('helvetica', '', 9);
        $this->SetXY(-55, 15);
        $this->Cell(40, 5, 'Fecha: ' . date('d/m/Y'), 0, 1, 'R');
        $this->SetXY(-55, 20);
        $this->Cell(40, 5, 'Hora: ' . date('H:i'), 0, 1, 'R');
        
        // Línea separadora
        $this->SetDrawColor(207, 216, 220);
        $this->Line(10, 42, 200, 42);
    }

    // Pie de página personalizado
    public function Footer() {
        $this->SetY(-15);
        // Línea superior del footer
        $this->SetDrawColor(33, 150, 243);
        $this->SetLineWidth(0.5);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        
        // Información de contacto o legal
        $this->SetFont('helvetica', '', 8);
        $this->SetTextColor(120, 144, 156);
        $this->Cell(0, 10, 'Informe generado automáticamente por el Sistema de Gestión Dental - Confidencial', 0, 0, 'L');
        
        // Número de página
        $this->SetFont('helvetica', 'B', 9);
        $this->SetTextColor(13, 71, 161);
        $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . ' / ' . $this->getAliasNbPages(), 0, 0, 'R');
    }
}

// Inicializar PDF
$pdf = new DentalPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Metadatos
$pdf->SetCreator('Sistema Dental');
$pdf->SetAuthor('Dr. Odontólogo');
$pdf->SetTitle('Informe Paciente - ' . $paciente['cedula_paciente']);
$pdf->SetSubject('Informe Médico');
$pdf->SetKeywords('Dental, Informe, Paciente, Diagnóstico');

// Márgenes y Auto-salto
$pdf->SetMargins(15, 45, 15);
$pdf->SetHeaderMargin(0);
$pdf->SetFooterMargin(15);
$pdf->SetAutoPageBreak(TRUE, 20);
$pdf->SetFont('helvetica', '', 11);

// Definición de Colores para HTML
$c_azul_fuerte = '#0D47A1';
$c_azul_claro = '#E3F2FD';
$c_borde = '#BBDEFB';
$c_texto = '#455A64';
$c_titulo = '#1565C0';

// ---------------------------------------------------------
// SECCIÓN 1: INFORMACIÓN DEL PACIENTE
// ---------------------------------------------------------
$pdf->AddPage();

// Estilo CSS inline para tablas
$style_titulo_seccion = 'background-color: '.$c_azul_fuerte.'; color: white; border-radius: 5px; font-weight: bold; font-size: 14pt; padding: 8px;';
$style_label = 'color: #90A4AE; font-size: 9pt; font-weight: bold;';
$style_valor = 'color: #37474F; font-size: 11pt;';
$style_card = 'background-color: #F5F5F5; border-radius: 8px; border-left: 5px solid '.$c_azul_fuerte.';';

// Título Sección
$html = '<table width="100%" cellpadding="5">
    <tr><td style="'.$style_titulo_seccion.'">DATOS DEL PACIENTE</td></tr>
</table>';
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Ln(5);

// Procesamiento de la Imagen (BINARIO / BASE64 INTELIGENTE)
$img_data = $paciente['fotografia_paciente'];
$len_img = strlen($img_data);
$tipo_img = '';
$tiene_foto = false;

if ($len_img > 0) {
    // 1. LIMPIEZA DE BASE64 (Si viene con cabecera data:image...)
    // Verifica si parece una cadena base64 (solo caracteres válidos y/o prefijo común)
    if (strpos($img_data, 'base64') !== false || ctype_print($img_data)) {
        // Quitar prefijo si existe (ej: "data:image/jpeg;base64,")
        $img_limpia = preg_replace('#^data:image/[^;]+;base64,#', '', $img_data);
        // Intentar decodificar
        $img_decoded = base64_decode($img_limpia, true);
        
        if ($img_decoded !== false) {
            $img_data = $img_decoded; // Reemplazamos con los datos binarios reales
        }
    }
    
    // 2. DETECCIÓN DE FORMATO (Sobre los datos binarios finales)
    $header = substr($img_data, 0, 4);
    
    if (strpos($header, "\xFF\xD8\xFF") === 0) {
        $tipo_img = 'JPEG';
        $tiene_foto = true;
    } elseif (strpos($header, "\x89PNG") === 0) {
        $tipo_img = 'PNG';
        $tiene_foto = true;
    } elseif (strpos($header, "GIF") === 0) {
        $tipo_img = 'GIF';
        $tiene_foto = true;
    } elseif (substr($header, 0, 2) === 'BM') { 
        $tipo_img = 'BMP'; // Bitmap Windows
        $tiene_foto = true;
    }
    
    // Fallback con getimagesizefromstring si la detección manual falla
    if (!$tiene_foto && function_exists('getimagesizefromstring')) {
        $info = @getimagesizefromstring($img_data);
        if ($info) {
             switch ($info['mime']) {
                case 'image/jpeg': $tipo_img = 'JPEG'; $tiene_foto = true; break;
                case 'image/png':  $tipo_img = 'PNG'; $tiene_foto = true; break;
                case 'image/gif':  $tipo_img = 'GIF'; $tiene_foto = true; break;
                case 'image/bmp':  $tipo_img = 'BMP'; $tiene_foto = true; break;
                case 'image/webp': $tipo_img = 'JPEG'; $tiene_foto = true; break; // TCPDF a veces lee WebP como JPEG si es básico
            }
        }
    }
}

// Layout Foto y Datos Básicos
$y_inicio = $pdf->GetY() + 5; 
$x_foto = 15;
$ancho_foto = 45;
$alto_foto = 55;

// Dibujar borde del marco (Encima de la imagen para tapar cortes feos)
// Lo dibujaremos DESPUÉS de la imagen, pero definimos la posición aquí.

if ($tiene_foto) {
    try {
        // --- ALGORITMO DE RECORTE (OBJECT-FIT: COVER) ---
        
        // 1. Obtener dimensiones originales de la imagen
        $info_dim = @getimagesizefromstring($img_data);
        $w_orig = $info_dim[0];
        $h_orig = $info_dim[1];
        
        if ($w_orig > 0 && $h_orig > 0) {
            // 2. Calcular proporciones
            $ratio_marco = $ancho_foto / $alto_foto;
            $ratio_img = $w_orig / $h_orig;
            
            $new_w = $ancho_foto;
            $new_h = $alto_foto;
            $x_img = $x_foto;
            $y_img = $y_inicio;
            
            // Si la imagen es más ancha que el marco (proporcionalmente)
            if ($ratio_img > $ratio_marco) {
                // Ajustar por altura (llenar alto) y recortar ancho
                $new_h = $alto_foto;
                $new_w = $alto_foto * $ratio_img; // Ancho proporcional
                $x_img = $x_foto - ($new_w - $ancho_foto) / 2; // Centrar horizontalmente
            } else {
                // Ajustar por ancho (llenar ancho) y recortar alto
                $new_w = $ancho_foto;
                $new_h = $ancho_foto / $ratio_img; // Alto proporcional
                $y_img = $y_inicio - ($new_h - $alto_foto) / 2; // Centrar verticalmente
            }
            
            // 3. Aplicar MÁSCARA DE RECORTE (Clipping Mask)
            $pdf->StartTransform();
            // Definir el rectángulo visible (el marco)
            $pdf->Rect($x_foto, $y_inicio, $ancho_foto, $alto_foto, 'CNZ'); 
            
            // 4. Dibujar la imagen (posiblemente más grande que el marco)
            $pdf->Image('@'.$img_data, $x_img, $y_img, $new_w, $new_h, $tipo_img, '', '', false, 300, '', false, false, 0, false, false, false);
            
            $pdf->StopTransform();
            
        } else {
            // Fallback si no podemos leer dimensiones: Estirar (Stretch)
            $pdf->Image('@'.$img_data, $x_foto, $y_inicio, $ancho_foto, $alto_foto, $tipo_img, '', '', false, 300, '', false, false, 0, false, false, false);
        }
        
    } catch(Exception $e) {
        $pdf->SetFont('helvetica', '', 7);
        $pdf->SetXY($x_foto, $y_inicio + 25);
        $pdf->Cell($ancho_foto, 5, 'Error Render', 0, 0, 'C');
    }
} else {
    // Placeholder - Diseño Silueta
    $pdf->SetFillColor(250, 250, 250);
    $pdf->Rect($x_foto, $y_inicio, $ancho_foto, $alto_foto, 'F');
    
    // Silueta simple
    $pdf->SetFillColor(224, 224, 224);
    $pdf->Circle($x_foto + ($ancho_foto/2), $y_inicio + 20, 8, 0, 360, 'F'); 
    $pdf->Ellipse($x_foto + ($ancho_foto/2), $y_inicio + 52, 16, 14, 0, 0, 360, 'F'); 
    
    // Recortar lo que se sale
    $pdf->SetFillColor(255, 255, 255);
    $pdf->Rect($x_foto, $y_inicio + $alto_foto, $ancho_foto, 10, 'F');
    
    $pdf->SetFont('helvetica', '', 7);
    $pdf->SetTextColor(158, 158, 158);
    $pdf->SetXY($x_foto, $y_inicio + 25);
    $pdf->Cell($ancho_foto, 5, 'SIN', 0, 0, 'C');
    $pdf->Cell(-$ancho_foto, 15, 'FOTO', 0, 0, 'C');
    $pdf->SetFont('helvetica', '', 11); 
}

// Dibujar el borde azul decorativo ENCIMA de todo para un acabado limpio
$pdf->SetLineStyle(array('width' => 0.8, 'color' => array(33, 150, 243))); 
$pdf->RoundedRect($x_foto, $y_inicio, $ancho_foto, $alto_foto, 3, '1111', 'D');

// Datos personales a la derecha de la foto
$pdf->SetLeftMargin(65); // Mover margen para texto
$pdf->SetY($y_inicio);

$nombre_completo = mb_strtoupper($paciente['nombre_paciente'] . ' ' . $paciente['apellido_paciente']);
$cedula = $paciente['cedula_paciente'];
$genero = ucfirst($paciente['genero'] ?? 'No especificado');
$telefono = $paciente['telefono_paciente'] ?? 'No registrado';
$fecha_nac = !empty($paciente['fecha_nacimiento']) ? date('d/m/Y', strtotime($paciente['fecha_nacimiento'])) : 'N/A';

$html_datos = '<table cellpadding="4" cellspacing="0" border="0">
    <tr>
        <td colspan="2"><span style="font-size: 16pt; font-weight: bold; color: #1565C0;">'.$nombre_completo.'</span></td>
    </tr>
    <tr>
        <td width="30%"><span style="'.$style_label.'">CÉDULA:</span></td>
        <td width="70%"><span style="'.$style_valor.'">'.$cedula.'</span></td>
    </tr>
    <tr>
        <td><span style="'.$style_label.'">EDAD:</span></td>
        <td><span style="'.$style_valor.'">'.$edad.'</span></td>
    </tr>
     <tr>
        <td><span style="'.$style_label.'">FECHA NAC.:</span></td>
        <td><span style="'.$style_valor.'">'.$fecha_nac.'</span></td>
    </tr>
    <tr>
        <td><span style="'.$style_label.'">GÉNERO:</span></td>
        <td><span style="'.$style_valor.'">'.$genero.'</span></td>
    </tr>
    <tr>
        <td><span style="'.$style_label.'">TELÉFONO:</span></td>
        <td><span style="'.$style_valor.'">'.$telefono.'</span></td>
    </tr>
</table>';

$pdf->writeHTML($html_datos, true, false, true, false, '');

$pdf->SetLeftMargin(15); // Restaurar margen izquierdo
$pdf->SetY($y_inicio + $alto_foto + 10); // Bajar cursor bajo la foto

// Historial Médico (Cuadros de Resumen con iconos/texto grande)
$diabetes = strtoupper($paciente['diabetes_paciente'] ?? 'NO');
$fumador = strtoupper($paciente['fumador_paciente'] ?? 'NO');
$alergias = ucfirst($paciente['alergias_paciente'] ?? 'Ninguna');

$color_diabetes = ($diabetes === 'SI') ? '#FFCDD2' : '#C8E6C9'; // Rojo suave / Verde suave
$color_fumador = ($fumador === 'SI') ? '#FFCDD2' : '#C8E6C9';
$texto_color_alerta = ($diabetes === 'SI' || $fumador === 'SI') ? '#B71C1C' : '#1B5E20';

// Usamos una tabla para distribuir los 3 cuadros
$html_historial = '
<h3 style="color: #455A64; border-bottom: 2px solid #E0E0E0;">HISTORIAL MÉDICO</h3>
<table width="100%" cellpadding="5" cellspacing="5">
    <tr>
        <td width="33%" style="background-color: '.$color_diabetes.'; border-radius: 8px; text-align: center;">
             <span style="font-size: 10pt; color: #555;">DIABETES</span><br/>
             <span style="font-size: 14pt; font-weight: bold; color: '.$texto_color_alerta.';">'.$diabetes.'</span>
        </td>
        <td width="33%" style="background-color: '.$color_fumador.'; border-radius: 8px; text-align: center;">
             <span style="font-size: 10pt; color: #555;">FUMADOR</span><br/>
             <span style="font-size: 14pt; font-weight: bold; color: '.$texto_color_alerta.';">'.$fumador.'</span>
        </td>
        <td width="34%" style="background-color: #E3F2FD; border-radius: 8px; text-align: center;">
             <span style="font-size: 10pt; color: #555;">ALERGIAS</span><br/>
             <span style="font-size: 11pt; font-weight: bold; color: #0D47A1;">'.$alergias.'</span>
        </td>
    </tr>
</table>
<br>';
$pdf->writeHTML($html_historial, true, false, true, false, '');

// ---------------------------------------------------------
// SECCIÓN 2: RADIOGRAFÍAS (Galería)
// ---------------------------------------------------------
// Verificar si hay radiografías independientes o usar las de diagnósticos si no hay tabla separada
if ($result_rad->num_rows > 0) {
    
    // Título Sección
    $html = '<table width="100%" cellpadding="5">
        <tr><td style="'.$style_titulo_seccion.'">GALERÍA DE RADIOGRAFÍAS</td></tr>
    </table>';
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Ln(5);
    
    // Grid de imágenes (2 columnas)
    $columna = 0;
    while ($rad = $result_rad->fetch_assoc()) {
        $ruta_rad = $rad['ruta_archivo'];
        // Ajuste de ruta si es relativa
        if (file_exists($ruta_rad)) {
            $ancho_col = 85; 
            
            // Si estamos en col 0 (izquierda), guardamos posición Y inicial
            if ($columna == 0) {
                // Verificar si cabe en la página, si no, nueva página
                if ($pdf->GetY() > 220) {
                    $pdf->AddPage();
                    $pdf->SetY(50); // Ajuste post-header
                }
                $pdf->SetX(15);
                $y_fila = $pdf->GetY();
            } else {
                $pdf->SetXY(110, $y_fila); // Columna derecha
            }
            
            // Marco de la imagen
            $html_img = '<table border="0" cellpadding="2" style="border: 1px solid #ddd;">
                <tr><td align="center"><img src="'.$ruta_rad.'" width="250" height="200" style="object-fit: contain;"></td></tr>
                <tr><td align="center" style="font-size:8pt; color:#666;">ID Radiografía: '.$rad['id_radiografia'].'</td></tr>
            </table>';
            $pdf->writeHTML($html_img, true, false, true, false, '');
            
            $columna++;
            if ($columna > 1) {
                $columna = 0;
                $pdf->Ln(10); // Espacio entre filas
            }
        }
    }
    // Si terminó en columna impar, hacer salto de línea para evitar superposiciones
    if ($columna == 1) $pdf->Ln(70); 
    $pdf->Ln(10);
}

// ---------------------------------------------------------
// SECCIÓN 3: DIAGNÓSTICOS (Uno por página)
// ---------------------------------------------------------

$result_diag->data_seek(0); // Reiniciar puntero para diagnósticos

if ($result_diag->num_rows > 0) {
    while ($row_diag = $result_diag->fetch_assoc()) {
        $pdf->AddPage(); // NUEVA PÁGINA POR DIAGNÓSTICO
        
        $fecha_diag = date('d/m/Y H:i', strtotime($row_diag['fecha_diagnostico']));
        $id_diagnostico = $row_diag['id_diagnostico'];
        $descripcion = nl2br(htmlspecialchars($row_diag['descripcion_diagnostico']));
        $ruta_img_diag = $row_diag['ruta_archivo'];

        // Encabezado del Diagnóstico
        $html_header_diag = '<table width="100%" cellpadding="8">
            <tr>
                <td width="70%" style="background-color: '.$c_azul_fuerte.'; color: white; border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                    <span style="font-size: 14pt; font-weight: bold;">DIAGNÓSTICO #'.$id_diagnostico.'</span>
                </td>
                <td width="30%" style="background-color: '.$c_azul_claro.'; color: '.$c_azul_fuerte.'; border-top-right-radius: 8px; border-bottom-right-radius: 8px; text-align: right;">
                    <span style="font-size: 10pt; font-weight: bold;">'.$fecha_diag.'</span>
                </td>
            </tr>
        </table>';
        $pdf->writeHTML($html_header_diag, true, false, true, false, '');
        $pdf->Ln(5);

        // Contenido del Diagnóstico (Descripción)
        // Usamos un fondo suave para la descripción
        $html_desc = '<div style="background-color: #FAFAFA; border: 1px solid #EEE; padding: 15px; border-radius: 5px;">
            <span style="color: #1976D2; font-weight: bold; font-size: 12pt;">Detalle del Hallazgo:</span><br/><br/>
            <div style="color: #333; line-height: 1.6; text-align: justify;">
            '.$descripcion.'
            </div>
        </div>';
        $pdf->writeHTML($html_desc, true, false, true, false, '');
        $pdf->Ln(10);

        // Imagen de Evidencia (Si existe para este diagnóstico específico)
        if (!empty($ruta_img_diag) && file_exists($ruta_img_diag)) {
            $html_evidence = '<table width="100%">
                <tr>
                    <td style="border-bottom: 2px solid '.$c_azul_fuerte.'; font-weight: bold; color: '.$c_azul_fuerte.'; font-size: 11pt;">Evidencia Radiográfica Vinculada</td>
                </tr>
                <tr><td></td></tr>
            </table>';
            $pdf->writeHTML($html_evidence, true, false, true, false, '');
            
            // Centrar imagen grande
            // Calculamos posición para centrar horizontalmente
            $ancho_max_img = 160;
            $x_centered = (210 - $ancho_max_img) / 2;
            
            $pdf->Image($ruta_img_diag, $x_centered, $pdf->GetY(), $ancho_max_img, 0, '', '', '', true, 300, 'C', false, false, 0, false, false, true);
        }
    }
} else {
    // Página informativa si no hay diagnósticos
    $pdf->AddPage();
    $html_vacio = '<div style="text-align: center; color: #999; margin-top: 50px;">
        <h2 style="color: #B0BEC5;">Sin Diagnósticos Registrados</h2>
        <p>Este paciente no cuenta con registros diagnósticos en el sistema actual.</p>
    </div>';
    $pdf->writeHTML($html_vacio, true, false, true, false, '');
}

// Limpiar archivos temporales
if ($tiene_foto && file_exists($ruta_foto_temp)) {
    @unlink($ruta_foto_temp);
}

// Limpiar buffer de salida por última vez antes de generar PDF
// Esto borra cualquier HTML o espacio que se haya generado en el proceso
ob_end_clean();

// Salida del PDF
$pdf->Output('Reporte_Dental_' . $id_paciente . '.pdf', 'I');
?>
