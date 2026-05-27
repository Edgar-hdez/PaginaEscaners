<?php
require('fpdf.php');

class PDF extends FPDF
{
    function Header()
    {
        
        $this->SetFont('Arial','B',15);
        $this->Cell(50);
        $this->Cell(90, 10, 'REPORTE DE ESCANERES' , 1, 0, 'C');
        $this->Ln(20);

        // Encabezados
        $this->SetFont('Arial','B',11);
        $this->Cell(35,10,'Nombre',1,0,'C');
        $this->Cell(65,10,'Descripcion',1,0,'C');
        $this->Cell(25,10,'Precio',1,0,'C');
        $this->Cell(35,10,'Marca',1,0,'C');
        $this->Cell(30,10,'Categoria',1,1,'C');
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Página '.$this->PageNo().'/{nb}',0,0,'C');
    }

    // Función para imprimir fila completa alineada
    function FancyRow($data, $widths, $lineHeight = 5)
    {
        $nb = 0;
        foreach($data as $i => $txt){
            $nb = max($nb, $this->NbLines($widths[$i], utf8_decode($txt)));
        }
        $h = $lineHeight * $nb;

        // Salto de página si no cabe
        if($this->GetY() + $h > $this->PageBreakTrigger)
            $this->AddPage($this->CurOrientation);

        $x = $this->GetX();
        $y = $this->GetY();

        foreach($data as $i => $txt){
            $w = $widths[$i];
            $this->Rect($x, $y, $w, $h);
            $this->MultiCell($w, $lineHeight, utf8_decode($txt), 0, 'L');
            $x += $w;
            $this->SetXY($x, $y);
        }

        $this->Ln($h);
    }

    function NbLines($w, $txt)
    {
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0)
            $w = $this->w - $this->rMargin - $this->x;
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 and $s[$nb - 1] == "\n")
            $nb--;
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ')
                $sep = $i;
            $l += $cw[$c];
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j)
                        $i++;
                } else
                    $i = $sep + 1;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else
                $i++;
        }
        return $nl;
    }
}

// GENERACIÓN DEL REPORTE
include 'conexion.php';
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);

$sql = "SELECT escanners.nomescanner, escanners.descescanner, escanners.precioescanner,
               marcas.nommarcas, categorias.nomcategorias
        FROM escanners
        INNER JOIN marcas ON escanners.marcas_idmarcas = marcas.idmarcas
        INNER JOIN categorias ON escanners.categorias_idcategorias = categorias.idcategorias";
$result = $conexion->query($sql);

$widths = [35, 65, 25, 35, 30];

while($row = $result->fetch_assoc()){
    $data = [
        $row['nomescanner'],
        $row['descescanner'],
        '$'.number_format($row['precioescanner'], 2),
        $row['nommarcas'],
        $row['nomcategorias']
    ];
    $pdf->FancyRow($data, $widths);
}

$pdf->Output();
?>


