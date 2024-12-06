<?php
include '../../Reporteria/pdf/plantilla.php';
include_once '../../../config/Connection.php';
include_once '../Models/reporte.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    echo "No se recibieron los parámetros necesarios.";
}


// Creamos el objeto
$pdf = new PDF();



# caputa e instanciamientos
$reportes = new mdlReportes();
$datosReportes = $reportes->custodio($id);

// Verificar si se obtuvo un resultado
if (!$datosReportes || count($datosReportes) == 0) {
    echo "No se encontraron datos para el ID proporcionado.";
    exit();
}

// Accedemos directamente al primer y único registro
$fila = $datosReportes[0];

// Adicionamos una página en blanco
$pdf->AddPage();

// Contenido del documento (Título)
$pdf->Ln(4);
$pdf->SetXY(58, 40);
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(90, 10, 'HOJA DE RESPONSABILIDAD DE EQUIPO', 0, 1);
#línea divisora
$pdf->SetLineWidth(0.5);
$pdf->SetDrawColor(150, 152, 154);



// Establecer fuente Arial, negrita, tamaño 16
$pdf->SetFont('Arial', 'B', 12);


/* DATOS GENERALES */
$pdf->Ln();
$pdf->SetXY(20, 54);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(100, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'I.   Datos del Responsable'));
$x_start = 20;  // Coordenada X donde empieza la línea
$y_start = $pdf->GetY() + 6;  // Coordenada Y justo debajo del texto (ajústala si es necesario)
$x_end = 190;  // Longitud de la línea (ajústala según tu necesidad)

// Dibujar la línea
$pdf->Line($x_start, $y_start, $x_end, $y_start);





$pdf->Ln();
$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetXY(20, 62);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(45, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Código de Empleado'), 0, 0, 'C', 1);
// Columna en blanco
$pdf->Cell(5, 6, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm

$pdf->Cell(70, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Nombre Completo'), 0, 0, 'C', 1);
$pdf->Cell(5, 6, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm
$pdf->Cell(45, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Fecha de Solicitud'), 0, 0, 'C', 1);


$pdf->Ln();
$pdf->SetFillColor(230, 230, 230);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(20);
$pdf->Cell(45, 10, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['codigoEmpleado']), 0, 0, 'C', 1);
$pdf->Cell(5, 10, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm
$pdf->Cell(70, 10, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['Asignado']), 0, 0, 'C', 1);
$pdf->Cell(5, 10, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm
$pdf->Cell(45, 10, iconv("UTF-8", "ISO-8859-1//TRANSLIT", ($fila['fechaAsignacion'])), 0, 0, 'C', 1);



$pdf->Ln();
$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetXY(20, 75);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(45, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Fecha de ingreso'), 0, 0, 'C', 1);
$pdf->Cell(5, 10, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm
$pdf->Cell(70, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Cargo'), 0, 0, 'C', 1);
$pdf->Cell(5, 10, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm
$pdf->Cell(45, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Proyecto'), 0, 0, 'C', 1);

$pdf->Ln();
$pdf->SetFillColor(230, 230, 230);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(20);
$pdf->Cell(45, 10, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['ingreso']), 0, 0, 'C', 1);
$pdf->Cell(5, 10, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm
$pdf->Cell(70, 10, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['cargo']), 0, 0, 'C', 1);
$pdf->Cell(5, 10, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm
$pdf->Cell(45, 10, iconv("UTF-8", "ISO-8859-1//TRANSLIT", ($fila['proyectoEmpleado'])), 0, 0, 'C', 1);


/* DATOS DEL EQUIPO - Sección II con una columna en blanco después de la segunda columna */
$pdf->Ln(4);
$pdf->SetXY(20, 100);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(100, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'II.   Datos del equipo'));
$x_start = 20;  // Coordenada X donde empieza la línea
$y_start = $pdf->GetY() + 6;  // Coordenada Y justo debajo del texto (ajústala si es necesario)
$x_end = 190;  // Longitud de la línea (ajústala según tu necesidad)
$pdf->Line($x_start, $y_start, $x_end, $y_start);

// Encabezado de la tabla
$pdf->Ln();
$pdf->SetFillColor(209, 209, 209); // Color de fondo para las columnas 2 y 4
$pdf->SetTextColor(0, 0, 0);
$pdf->SetXY(20, 110);
$pdf->SetFont('Arial', 'B', 9);

// Columna 1 (Encabezado) y Columna 2 (Datos, sombreada)
$pdf->Cell(25, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Marca:'), 0, 0, 'R');
$pdf->SetFont('Arial', '', 9); // Sin negrita
$pdf->SetFillColor(230, 230, 230); // Sombra gris
$pdf->Cell(58, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['nombreMarca']), 0, 0, 'L', 1); // Sin borde, con sombreado

// Columna en blanco
$pdf->Cell(5, 9, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm

// Columna 3 (Encabezado) y Columna 4 (Datos, sombreada)
$pdf->SetFont('Arial', 'B', 9); // Negrita
$pdf->SetFillColor(255, 255, 255); // Volver al color blanco para el encabezado
$pdf->Cell(25, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Modelo:'), 0, 0, 'R');
$pdf->SetFont('Arial', '', 9); // Sin negrita
$pdf->SetFillColor(230, 230, 230); // Sombra gris para la celda de datos
$pdf->Cell(58, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['nombreModelo']), 0, 0, 'L', 1); // Sin borde, con sombreado

$pdf->Ln();
$pdf->Ln(); // Fila en blanco para separación

// Segunda fila de datos
$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', 'B', 9);

// Columna 1 (Encabezado) y Columna 2 (Datos, sombreada)
$pdf->SetX(20);
$pdf->Cell(25, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Serie:'), 0, 0, 'R');
$pdf->SetFont('Arial', '', 9); // Sin negrita
$pdf->SetFillColor(230, 230, 230); // Sombra gris para los datos
$pdf->Cell(58, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['serie']), 0, 0, 'L', 1); // Sin borde, con sombreado

// Columna en blanco
$pdf->Cell(5, 7, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm

// Columna 3 (Encabezado) y Columna 4 (Datos, sombreada)
$pdf->SetFont('Arial', 'B', 9); // Negrita
$pdf->SetFillColor(255, 255, 255); // Volver al color blanco para el encabezado
$pdf->Cell(25, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Código SAP:'), 0, 0, 'R');
$pdf->SetFont('Arial', '', 9); // Sin negrita
$pdf->SetFillColor(230, 230, 230); // Sombra gris para los datos
$pdf->Cell(58, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['codigoSAP']), 0, 0, 'L', 1); // Sin borde, con sombreado

$pdf->Ln();
$pdf->Ln(); // Fila en blanco para separación

// Tercera fila de datos
$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', 'B', 9);

// Columna 1 (Encabezado) y Columna 2 (Datos, sombreada)
$pdf->SetX(20);
$pdf->Cell(25, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Valor:'), 0, 0, 'R');

// Sombrear datos de la columna 2
$pdf->SetFillColor(230, 230, 230);
$pdf->SetFont('Arial', '', 9); // Sin negrita
$pdf->Cell(58, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", number_format($fila['precioAdquisicion'], 2) . ' L'), 0, 0, 'L', 1); // Sin borde, con sombreado

// Columna en blanco
$pdf->Cell(5, 7, '', 0, 0, 'L'); // Columna en blanco con ancho de 5 mm

// Columna 3 (Encabezado) y Columna 4 (Datos, sombreada)
$pdf->SetFont('Arial', 'B', 9); // Negrita
$pdf->SetFillColor(255, 255, 255); // Volver al color blanco para el encabezado
$pdf->Cell(25, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Proyecto:'), 0, 0, 'R');
$pdf->SetFillColor(230, 230, 230); // Sombra gris para los datos
$pdf->SetFont('Arial', '', 9); // Sin negrita
$pdf->Cell(58, 7, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['proyectoEquipo']), 0, 0, 'L', 1); // Sin borde, con sombreado

$pdf->Ln();
$pdf->Ln(); // Fila en blanco para separación



// Segunda tabla de ancho completo para "Observaciones"
$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetX(20); // Ajusta la posición X si es necesario
$pdf->Cell(170, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Observaciones'), 0, 0, 'L', 1);

$pdf->Ln(); // Salto de línea para la fila de contenido
$pdf->SetFillColor(230, 230, 230);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(20);

// Fila para el contenido de las observaciones
$pdf->MultiCell(170, 10, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['observaciones']), 0, 'L', 1);

// Segunda tabla de ancho completo para "Observaciones"
$pdf->SetFillColor(255, 255, 255);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetX(20); // Ajusta la posición X si es necesario
$pdf->Cell(170, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Descripcion General'), 0, 0, 'L', 1);

$pdf->Ln(); // Salto de línea para la fila de contenido
$pdf->SetFillColor(230, 230, 230);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(20);

// Fila para el contenido de las observaciones
$pdf->MultiCell(170, 10, iconv("UTF-8", "ISO-8859-1//TRANSLIT", $fila['descripcionGeneral']), 0, 'L', 1);


$pdf->Ln();
$pdf->SetXY(20, 190);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(100, 6, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'III.   Riesgos y Responsabilidades'));
$x_start = 20;  // Coordenada X donde empieza la línea
$y_start = $pdf->GetY() + 6;  // Coordenada Y justo debajo del texto (ajústala si es necesario)
$x_end = 190;  // Longitud de la línea (ajústala según tu necesidad)
// Dibujar la línea
$pdf->Line($x_start, $y_start, $x_end, $y_start);


$pdf->Ln(10); // Salto de línea para la fila de contenido
$pdf->SetFillColor(230, 230, 230);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->SetX(20);
$pdf->MultiCell(170, 5, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 
    "La compañía no se responsabiliza por la pérdida o daño del equipo proporcionado. Es responsabilidad exclusiva del empleado mantener el equipo en un lugar seguro y privado.\n" .
    "Los dispositivos móviles proporcionados por la Fundación en caso de robo deben ser reportados dentro de las 24 horas.\n" .
    "El gerente inmediato, el jefe de IT y Administración deben ser notificados de la pérdida del dispositivo de TI.\n" .
    "En caso de incumplimiento de la política, la empresa se reserva el derecho de tomar medidas disciplinarias.\n" .
    "La Fundación espera que el empleado utilice estos medios de manera ética y dentro de los límites del trabajo."), 0, 'L', 1);

// Espacio adicional ajustado
$pdf->Ln(5); // Espacio reducido
// Obtener el ancho total de la página
$pageWidth = $pdf->GetPageWidth();

// Definir el ancho de cada celda
$lineWidth = 80;
$spacing = 30; // Espacio entre las dos firmas

// Calcular la posición X inicial para centralizar ambas firmas
$startX = ($pageWidth - (2 * $lineWidth + $spacing)) / 2;

// Espacio antes de las líneas de firma
$pdf->Ln(20);
// Líneas de firma ajustadas
$pdf->SetX($startX); // Posicionar la línea en el eje X centrado
$pdf->Cell($lineWidth, 8, '______________________________', 0, 0, 'C'); // Línea de firma "Entregado por"
$pdf->Cell($spacing); // Espacio entre las dos firmas
$pdf->Cell($lineWidth, 8, '______________________________', 0, 1, 'C'); // Línea de firma "Recibido por"

// Texto "Entregado por" y "Recibido por" ajustado
$pdf->SetX($startX); // Posicionar el texto en el eje X centrado
$pdf->Cell($lineWidth, 4, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Entregado por'), 0, 0, 'C');
$pdf->Cell($spacing); // Espacio entre las dos firmas
$pdf->Cell($lineWidth, 4, iconv("UTF-8", "ISO-8859-1//TRANSLIT", 'Recibido por'), 0, 1, 'C');



$pdf->Output('Custodio.pdf', 'I');

function limitar_cadena($cadena, $limite, $sufijo)
{
    // Si la longitud es mayor que el límite...
    if (strlen($cadena) > $limite) {
        // Entonces corta la cadena y ponle el sufijo
        return substr($cadena, 0, $limite) . $sufijo;
    }

    // Si no, entonces devuelve la cadena normal
    return $cadena;
}
