<?php
require_once('fpdf.php');
class tFPDF extends FPDF {
    function WriteUTF8($txt) {
        $this->Write(5, utf8_decode($txt));
    }
}
?>