<?php
use Dompdf\Dompdf;

function pdf_create($html, $filename = '', $paper = 'A4', $orientation = 'portrait')
{
    require_once APPPATH.'third_party/dompdf/autoload.inc.php';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper($paper, $orientation);
    $dompdf->render();
    $dompdf->stream($filename, ['Attachment' => 1]);
}
