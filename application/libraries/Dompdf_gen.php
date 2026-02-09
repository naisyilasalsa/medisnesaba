<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

// Load autoload dari dompdf
require_once(APPPATH . 'third_party/dompdf/autoload.inc.php');

use Dompdf\Dompdf;

class Dompdf_gen
{
    protected $dompdf;

    public function __construct()
    {
        $this->dompdf = new Dompdf();
    }

    /**
     * Buat PDF dari HTML
     * @param string $html Konten HTML
     * @param string $filename Nama file PDF yang dihasilkan
     * @param bool $stream true untuk langsung ditampilkan, false untuk return output
     * @param string $paper ukuran kertas (default A4)
     * @param string $orientation orientasi (portrait/landscape)
     */
    public function createPDF($html, $filename = 'file', $stream = true, $paper = 'A4', $orientation = 'portrait')
    {
        $this->dompdf->setPaper($paper, $orientation);
        $this->dompdf->loadHtml($html);
        $this->dompdf->render();

        if ($stream) {
            $this->dompdf->stream($filename . ".pdf", ["Attachment" => false]);
        } else {
            return $this->dompdf->output();
        }
    }
}
