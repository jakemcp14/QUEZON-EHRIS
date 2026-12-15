<?php
require("fpdf181/fpdf.php");
function hex2dec($couleur = "#000000")
{
  $R = substr($couleur, 1, 2);
  $rouge = hexdec($R);
  $V = substr($couleur, 3, 2);
  $vert = hexdec($V);
  $B = substr($couleur, 5, 2);
  $bleu = hexdec($B);
  $tbl_couleur = array();
  $tbl_couleur['R'] = $rouge;
  $tbl_couleur['G'] = $vert;
  $tbl_couleur['B'] = $bleu;
  return $tbl_couleur;
}

//conversion pixel -> millimeter in 72 dpi
function px2mm($px)
{
  return $px * 25.4 / 72;
}

function txtentities($html)
{
  $trans = get_html_translation_table(HTML_ENTITIES);
  $trans = array_flip($trans);
  return strtr($html, $trans);
}


class ConductPDF extends FPDF
{

  public $footerBool;
  public $footerSystem;
  public $footerCoe;
  public $tableborder;
  public $tdbegin;
  public $tdwidth;
  public $tdheight;
  public $tdalign;
  public $tdbgcolor;
  public $oldx;
  public $oldy;
  public $fontlist;

  //Cell with horizontal scaling if text is too wide
  function CellFit($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '', $scale = false, $force = true)
  {

    //Get string width
    $str_width = $this->GetStringWidth($txt);

    //Calculate ratio to fit cell
    if ($w == 0)
      $w = $this->w - $this->rMargin - $this->x;
    $ratio = ($w - $this->cMargin * 2) / $str_width;

    $fit = ($ratio < 1 || ($ratio > 1 && $force));
    if ($fit) {
      if ($scale) {
        //Calculate horizontal scaling
        $horiz_scale = $ratio * 100.0;
        //Set horizontal scaling
        $this->_out(sprintf('BT %.2F Tz ET', $horiz_scale));
      } else {
        //Calculate character spacing in points
        $char_space = ($w - $this->cMargin * 2 - $str_width) / max(strlen($txt) - 1, 1) * $this->k;
        //Set character spacing
        $this->_out(sprintf('BT %.2F Tc ET', $char_space));
      }
      //Override user alignment (since text will fill up cell)
      $align = '';
    }

    //Pass on to Cell method
    $this->Cell($w, $h, $txt, $border, $ln, $align, $fill, $link);

    //Reset character spacing/horizontal scaling
    if ($fit) {

      $this->_out('BT ' . ($scale ? '100 Tz' : '0 Tc') . ' ET');
    }
  }

  // Method for numbered instruction items
  function InstructionItem($number, $text)
  {
    $this->SetFont('Arial', '', 10);

    // Save current position
    $x = $this->GetX();
    $y = $this->GetY();

    // Print number in cell
    $this->Cell(10, 6, $number, 0, 0, 'C');

    // Print text with MultiCell
    $this->MultiCell(0, 6, $text, 0, 'L');

    $this->Ln(1);
  }

  //Cell with horizontal scaling only if necessary
  function CellFitScale($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '')
  {
    $this->CellFit($w, $h, $txt, $border, $ln, $align, $fill, $link, true, false);
  }

  //Cell with horizontal scaling always
  function CellFitScaleForce($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '')
  {
    $this->CellFit($w, $h, $txt, $border, $ln, $align, $fill, $link, true, true);
  }

  //Cell with character spacing only if necessary
  function CellFitSpace($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '')
  {
    $this->CellFit($w, $h, $txt, $border, $ln, $align, $fill, $link, false, false);
  }

  //Cell with character spacing always
  function CellFitSpaceForce($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '')
  {
    //Same as calling CellFit directly
    $this->CellFit($w, $h, $txt, $border, $ln, $align, $fill, $link, false, true);
  }

  function IncludeJS($script)
  {
    $this->javascript = $script;
  }

  function _putjavascript()
  {
    $this->_newobj();
    $this->n_js = $this->n;
    $this->_out('<<');
    $this->_out('/Names [(EmbeddedJS) ' . ($this->n + 1) . ' 0 R]');
    $this->_out('>>');
    $this->_out('endobj');
    $this->_newobj();
    $this->_out('<<');
    $this->_out('/S /JavaScript');
    $this->_out('/JS ' . $this->_textstring($this->javascript));
    $this->_out('>>');
    $this->_out('endobj');
  }

  function _putresources()
  {
    parent::_putresources();
    if (!empty($this->javascript)) {
      $this->_putjavascript();
    }
  }

  function _putcatalog()
  {
    parent::_putcatalog();
    if (!empty($this->javascript)) {
      $this->_out('/Names <</JavaScript ' . ($this->n_js) . ' 0 R>>');
    }
  }

  function SetDash($black = null, $white = null)
  {
    if ($black !== null)
      $s = sprintf('[%.3F %.3F] 0 d', $black * $this->k, $white * $this->k);
    else
      $s = '[] 0 d';
    $this->_out($s);
  }

  function vcell($c_width, $c_height, $x_axis, $text)
  {

    $w_w = $c_height / 3;

    $w_w_1 = 7;

    $w_w1 = 14;

    $w_w2 = 21;

    $len = strlen($text); // check the length of the cell and splits the text into 7 character each and saves in a array 

    $lengthToSplit = 23;

    $lastSpace = strpos($text, ' ');

    // var_dump($lastSpace);
    if ($len > $lengthToSplit) {

      $w_text = str_split($text, $lengthToSplit);

      $this->SetX($x_axis);

      $this->Cell($c_width, $w_w_1, $w_text[0], 0, 0, 'C');

      if (isset($w_text[1])) {

        $this->SetX($x_axis);

        $this->Cell($c_width, $w_w1, $w_text[1], 0, 0, 'C');
      }
      if (isset($w_text[2])) {

        $this->SetX($x_axis);

        $this->Cell($c_width, $w_w2, $w_text[2], 0, 0, 'C');
      }

      $this->SetX($x_axis);

      $this->Cell($c_width, $c_height, '', 'LTRB', 0, 'C', 0);
    } else {

      $this->SetX($x_axis);
      $this->Cell($c_width, $c_height, $text, 'LTRB', 0, 'C', 0);
    }
  }

  function Footer()
  {

    if ($this->footerBool) {

      // Position at 1.5 cm from bottom

      $this->SetY(-15);

      // Arial italic 8

      $this->SetFont('Times', 'I', 8);

      // Page number=

      if ($this->footerSystem) {

        $this->Cell(0, 4, 'This is system generated report.', 0, 1, 'C');
      }

      $this->Cell(0, 4, 'Page ' . $this->PageNo() . '/{nb}', 0, 1, 'C');
    }

    if ($this->footerCoe) {

      // Position at 1.5 cm from bottom

      $this->SetY(-15);

      // Arial italic 8

      $this->SetFont('Times', '', 8);
      $this->SetTextColor(0, 128, 0);
      $this->Cell(0, 4, 'Trunklines: 8812-4911 | 8867-1063 | 8893-5638 | Direct Line: 8840-4011 | Telefax: 8893-7224', 0, 1, 'C');
    }
  }

  function SectionTitle($num, $title)
  {
    $this->SetFont('Arial', 'B', 10);
    $this->Cell(0, 6, $num . '. ' . $title, 0, 1);
    $this->Ln(2);
  }

  function SectionContent($text)
  {
    $this->SetFont('Arial', '', 9);
    $this->MultiCell(0, 5, $text);
    $this->Ln(2);
  }

  function BulletPoint($text)
  {
    $this->SetFont('Arial', '', 9);
    $this->Cell(5);
    $this->Cell(3, 5, chr(149), 0, 0);
    $x = $this->GetX();
    $y = $this->GetY();
    $this->MultiCell(0, 5, $text);
    $this->Ln(1);
  }
  function myCell($w, $h, $x, $t)
  {

    $height = $h / 3;
    $first = $height + 2;
    $second = $height + $height + $height + 3;
    $len = strlen($t);
    if ($len > 20) {
      $txt = str_split($t, 20);
      $this->SetX($x);
      $this->Cell($w, $first, $txt[0], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $second, $txt[1], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $h, '', 'LTRB', 0, 'C', 0);
    } else {
      $this->SetX($x);
      $this->Cell($w, $h, $t, 'LTRB', 0, 'C', 0);
    }
  }
  function myCell1($w, $h, $x, $t)
  {

    $height = $h / 3;
    $first = $height + 2;
    $second = $height + $height + $height + 3;
    $len = strlen($t);
    if ($len > 50) {
      $txt = str_split($t, 50);
      $this->SetX($x);
      $this->Cell($w, $first, $txt[0], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $second, $txt[1], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $h, '', 'LTRB', 0, 'C', 0);
    } else {
      $this->SetX($x);
      $this->Cell($w, $h, $t, 'LTRB', 0, 'C', 0);
    }
  }
  function myCell2($w, $h, $x, $t)
  {

    $height = $h / 3;
    $first = $height + 2;
    $second = $height + $height + $height + 3;
    $len = strlen($t);
    if ($len > 13) {
      $txt = str_split($t, 13);
      $this->SetX($x);
      $this->Cell($w, $first, $txt[0], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $second, $txt[1], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $h, '', 'LTRB', 0, 'C', 0);
    } else {
      $this->SetX($x);
      $this->Cell($w, $h, $t, 'LTRB', 0, 'C', 0);
    }
  }
  function myCell3($w, $h, $x, $t)
  {

    $height = $h / 3;
    $first = $height + 2;
    $second = $height + $height + $height + 3;
    $len = strlen($t);
    if ($len > 29) {
      $txt = str_split($t, 29);
      $this->SetX($x);
      $this->Cell($w, $first, $txt[0], 0, 0, 0);
      $this->SetX($x);
      $this->Cell($w, $second, $txt[1], 0, 0, 0);
      $this->SetX($x);
      $this->Cell($w, $h, '', 'LTRB', 0, 'L', 0);
    } else {
      $this->SetX($x);
      $this->Cell($w, $h, $t, 'LTRB', 0, 'L', 0);
    }
  }
  function myCell4($w, $h, $x, $t)
  {

    $height = $h / 3;
    $first = $height + 2;
    $second = $height + $height + $height + 3;
    $len = strlen($t);
    if ($len > 85) {
      $txt = str_split($t, 85);
      $this->SetX($x);
      $this->Cell($w, $first, $txt[0], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $second, $txt[1], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $h, '', 'LTRB', 0, 'C', 0);
    } else {
      $this->SetX($x);
      $this->Cell($w, $h, $t, 'LTRB', 0, 'C', 0);
    }
  }
  function myCell5($w, $h, $x, $t)
  {

    $height = $h / 3;
    $first = $height + 2;
    $second = $height + $height + $height + 3;
    $len = strlen($t);
    if ($len > 30) {
      $txt = str_split($t, 30);
      $this->SetX($x);
      $this->Cell($w, $first, $txt[0], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $second, $txt[1], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $h, '', 'LTRB', 0, 'C', 0);
    } else {
      $this->SetX($x);
      $this->Cell($w, $h, $t, 'LTRB', 0, 'C', 0);
    }
  }
  function myCell6($w, $h, $x, $t)
  {

    $height = $h / 3;
    $first = $height + 2;
    $second = $height + $height + $height + 3;
    $len = strlen($t);
    if ($len > 145) {
      $txt = str_split($t, 145);
      $this->SetX($x);
      $this->Cell($w, $first, $txt[0], 0, 0, '');
      $this->SetX($x);
      $this->Cell($w, $second, $txt[1], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $h, '', 'LTRB', 0, 'C', 0);
    } else {
      $this->SetX($x);
      $this->Cell($w, $h, $t, 'LTRB', 0, 'C', 0);
    }
  }
  function myCellmulti($w, $h, $x, $t)
  {

    $height = 2;
    $first = $height + 2;
    $second = $height + $height + $height + 3;
    $third = $second + 5;
    $forth = $third + 5;
    $fifth = $forth + 5;
    $sixth = $fifth + 5;
    $seven = $sixth + 5;
    $eight = $seven + 5;
    $len = strlen($t);
    if ($len > 30) {
      $txt = str_split($t, 30);
      $this->SetX($x);
      $this->Cell($w, $first, $txt[0], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $second, @$txt[1], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $third, @$txt[2], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $forth, @$txt[3], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $fifth, @$txt[4], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $sixth, @$txt[5], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $seven, @$txt[6], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $eight, @$txt[7], '', '', '');
      $this->SetX($x);
      $this->Cell($w, $h, '', 'LTRB', 0, 'C', 0);
    } else {
      $this->SetX($x);
      $this->Cell($w, $h, $t, 'LTRB', 0, 'C', 0);
    }
  }
  var $widths;
  var $aligns;

  function SetWidths($w)
  {
    //Set the array of column widths
    $this->widths = $w;
  }

  function SetAligns($a)
  {
    //Set the array of column alignments
    $this->aligns = $a;
  }

  function Row($data, $type = '')
  {
    //Calculate the height of the row
    $nb = 0;
    for ($i = 0; $i < count($data); $i++)
      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    $h = 5 * $nb;
    //Issue a page break first if needed
    $this->CheckPageBreak($h, $type);
    //Draw the cells of the row
    for ($i = 0; $i < count($data); $i++) {
      $w = $this->widths[$i];
      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
      //Save the current position
      $x = $this->GetX();
      $y = $this->GetY();
      //Draw the border
      $this->Rect($x, $y, $w, $h);
      //Print the text
      $this->MultiCell($w, 5, $data[$i], 0, $a);
      //Put the position to the right of the cell
      $this->SetXY($x + $w, $y);
    }
    //Go to the next line
    $this->Ln($h);
  }
  function Row3($data, $type = '')
  {
    //Calculate the height of the row
    $nb = 0;
    for ($i = 0; $i < count($data); $i++)
      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    $h = 4 * $nb;
    //Issue a page break first if needed
    $this->CheckPageBreak($h, $type);
    //Draw the cells of the row
    for ($i = 0; $i < count($data); $i++) {
      $w = $this->widths[$i];
      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
      //Save the current position
      $x = $this->GetX();
      $y = $this->GetY();
      //Draw the border
      $this->Rect(0, 0, 0, 0);
      //Print the text
      $this->MultiCell($w, 4, $data[$i], 0, $a);
      //Put the position to the right of the cell
      $this->SetXY($x + $w, $y);
    }
    //Go to the next line
    $this->Ln($h);
  }

  function Row2($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreak2($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function PagibigContribution($data, $date = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakPagibig($h, $date);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakPagibig($h, $date = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->SetMargins(5, 3, 5);
      $this->AddPage("P", "Letter", 0);
      $this->AliasNbPages();
      $this->SetFont("Arial", 'BI', 9);
      $this->Ln(2);
      $this->Cell(56, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'LBP INSURANCE BROKERAGE, INC.', 0, 0, 'L');
      $this->Ln(4);
      $this->Cell(56, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'HDMF CONTRIBUTIONS', 0, 0, 'L');
      $this->Ln(4);
      $this->Cell(56, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'FOR THE MONTH OF ' . strtoupper(fdate($date, 'F Y')), 0, 1, 'L');

      $this->SetFont("Arial", 'BI', 8);
      $this->Ln(2.5);
      $this->Cell(56, 5, '', 0, 0, 'L');
      $this->Cell(60, 5, 'NAME', 0, 0, 'C');
      $this->Cell(19, 5, 'EE', 0, 0, 'C');
      $this->Cell(25, 5, 'ER', 0, 0, 'C');
      $this->Cell(19, 5, 'TOTAL', 0, 0, 'C');
      $this->Ln(4);

      $this->Cell(116, 5, '', 0, 0, 'L');
      $this->Cell(19, 5, 'SHARE', 0, 0, 'C');
      $this->Cell(25, 5, 'SHARE', 0, 0, 'C');
      $this->SetLineWidth(0.5);
      $this->Line(61.5, $this->getY() + 4, 186, $this->getY() + 4);
      $this->SetLineWidth(0.2);

      $this->Ln(4);
      $this->Cell(29, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'CONTRACTUAL', 0, 0, 'L');
      $this->Ln(0);

      $this->SetFont("Arial", '', 7.5);
      $this->SetWidths(array(56, 60, 19, 25, 19));
      $this->SetAligns(array('C', 'L', 'R', 'R', 'R'));
    }
  }

  function RowRatingScale($data, $type = '')
  {
    //Calculate the height of the row
    $nb = 0;
    for ($i = 0; $i < count($data); $i++)
      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    $h = 5 * $nb;
    //Issue a page break first if needed
    $this->CheckPageBreakRatingScale($h, $type);
    //Draw the cells of the row
    for ($i = 0; $i < count($data); $i++) {
      if ($i == 0) {
        $this->SetFont("centurygothicb", '', 7);
      } else {
        $this->SetFont("centurygothic", '', 7);
      }
      $w = $this->widths[$i];
      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';
      //Save the current position
      $x = $this->GetX();
      $y = $this->GetY();
      //Draw the border
      $this->Rect($x, $y, $w, $h);
      //Print the text
      $this->MultiCell($w, 5, $data[$i], 0, $a);
      //Put the position to the right of the cell
      $this->SetXY($x + $w, $y);
    }
    //Go to the next line
    $this->Ln($h);
  }

  function CheckPageBreakRatingScale($h, $type = '')
  {

    if ($this->GetY() + $h > $this->PageBreakTrigger)
      $this->AddPage("P", "A4", 0);
  }

  function RowSaln($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakSaln($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakSaln($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("P", array(215.9, 330.2), 0);
    }
  }

  function PagibigPayable($data, $date = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4.5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakPagibigPayable($h, $date);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      if ($i == 2) {
        $this->SetFont("Arial", '', 9);
      } else {
        $this->SetFont("Arial", 'B', 9);
      }

      $this->MultiCell($w, 4.5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakPagibigPayable($h, $date = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->SetMargins(5, 5, 5);
      $this->AddPage("P", "Letter", 0);
    }
  }

  function PhilhealthContribution($data, $date = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakPhilhealth($h, $date);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakPhilhealth($h, $date = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->SetMargins(5, 3, 5);
      $this->AddPage("P", "Letter", 0);
      $this->AliasNbPages();
      $this->SetFont("Arial", 'BI', 7);
      $this->Ln(2);
      $this->Cell(34.5, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'LBP INSURANCE BROKERAGE, INC.', 0, 0, 'L');
      $this->Ln(3);
      $this->Cell(34.5, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'PHILHEALTH CONTRIBUTIONS', 0, 0, 'L');
      $this->Ln(3);
      $this->Cell(34.5, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'FOR THE MONTH OF ' . strtoupper(fdate($date, 'F Y')), 0, 0, 'L');

      $this->Ln(5.5);
      $this->SetFont("Arial", 'BI', 6.5);
      $this->Cell(34.5, 5, '', 0, 0, 'L');
      $this->Cell(36, 5, 'NAME', 0, 0, 'C');
      $this->Cell(24, 5, 'Employee', 0, 0, 'C');
      $this->SetFont("Arial", 'B', 6.5);
      $this->Cell(18, 5, 'GROSSPAY', 0, 0, 'C');
      $this->Cell(37, 5, 'MEDICARE', 0, 0, 'C');
      $this->Cell(28, 5, 'PHIL-HEALTH', 0, 0, 'C');
      $this->Ln(3);
      $this->SetFont("Arial", 'BI', 6.5);
      $this->Cell(34.5, 5, '', 0, 0, 'L');
      $this->Cell(36, 5, '', 0, 0, 'C');
      $this->Cell(24, 5, 'Philhealth No.', 0, 0, 'C');
      $this->SetFont("Arial", 'B', 6.5);
      $this->Cell(18, 5, '', 0, 0, 'C');
      $this->Cell(18.5, 5, 'EE', 0, 0, 'C');
      $this->Cell(18.5, 5, 'ER', 0, 0, 'C');
      $this->Cell(28, 5, '#20-0276-3-03266', 0, 0, 'C');

      $this->SetLineWidth(0.5);
      $this->Line(40, $this->getY() + 3.7, 180, $this->getY() + 3.7);
      $this->SetLineWidth(0.2);

      $this->Ln(3);
      $this->Cell(34.5, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'REGULAR', 0, 0, 'L');

      $this->Ln(3);
      $this->SetFont("Arial", '', 6);
      $this->SetWidths(array(34.5, 36, 24, 18, 18.5, 18.5, 25));
      $this->SetAligns(array('C', 'L', 'C', 'R', 'R', 'R', 'R'));
    }
  }

  function SssContribution($data, $date = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakSss($h, $date);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakSss($h, $date = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->SetMargins(5, 3, 5);
      $this->AddPage("L", "letter", 0);
      $this->AliasNbPages();
      $this->SetFont("Arial", 'BI', 7);
      $this->Ln(4);
      $this->Cell(4, 5, '', 0, 0, 'L');
      $this->Cell(310, 5, 'LBP INSURANCE BROKERAGE, INC.', 0, 0, 'L');
      $this->Ln(4);
      $this->Cell(4, 5, '', 0, 0, 'L');
      $this->Cell(310, 5, 'SSS PREMIUM PAYABLE', 0, 0, 'L');
      $this->Ln(4);
      $this->Cell(4, 5, '', 0, 0, 'L');
      $this->Cell(310, 5, 'FOR THE MONTH OF ' . strtoupper(fdate($date, 'F Y')), 0, 0, 'L');
      $this->Ln(2.5);

      $this->SetFont("Arial", 'BI', 7);
      $this->Cell(4, 5, '', 0, 0, 'L');
      $this->Cell(21, 15, 'SSS NO.', 0, 0, 'C');
      $this->Cell(32, 15, 'NAME', 0, 0, 'C');
      $this->Cell(20, 15, fdate($date, 'm') . '.15.' . fdate($date, 'y'), 0, 0, 'C');
      $this->Cell(17, 15, fdate($date, 'm.t.y'), 0, 0, 'C');
      $this->Cell(17, 15, 'GROSS PAY', 0, 0, 'C');
      $this->SetFont("Arial", 'B', 7);
      $this->Cell(43, 7.5, 'EE', 0, 0, 'C');
      $this->Cell(90, 7.5, 'EMPLOYER', 0, 0, 'C');
      $this->Cell(24, 15, 'Total', 0, 0, 'C');
      $this->Ln(5);
      $this->Cell(111, 5, '', 0, 0, 'C');
      $this->Cell(20, 5, 'REGULAR', 0, 0, 'C');
      $this->Cell(25, 5, 'MANDATORY', 0, 0, 'C');
      $this->Cell(17, 5, 'Total EE', 0, 0, 'C');
      $this->Cell(25, 5, 'REGULAR', 0, 0, 'C');
      $this->Cell(20, 5, 'MANDATORY', 0, 0, 'C');
      $this->Cell(13, 5, 'EC', 0, 0, 'C');
      $this->Cell(19, 5, 'Total ER', 0, 0, 'C');
      $this->Ln(5);
      $this->Cell(111, 5, '', 0, 0, 'C');
      $this->Cell(20, 3, 'SS', 0, 0, 'C');
      $this->Cell(25, 3, 'PROVIDENT FUND', 0, 0, 'C');
      $this->Cell(20, 3, '', 0, 0, 'C');
      $this->Cell(20, 3, 'SS', 0, 0, 'C');
      $this->Cell(25, 3, 'PROVIDENT FUND', 0, 0, 'C');
      $this->Cell(25, 3, '', '0', 0, 'C');
      $this->Cell(21, 3, 'Contribution', 0, 0, 'C');

      $this->SetLineWidth(0.5);
      $this->Line(29, $this->getY() + 3, 271, $this->getY() + 3);
      $this->SetLineWidth(0.2);

      $this->Ln();
      $this->Cell(4, 5, '', 0, 0, 'L');
      $this->Cell(175, 5, 'REGULAR', 0, 0, 'L');

      $this->Ln(4);
      $this->SetFont("Arial", '', 7);
      $this->SetWidths(array(6, 17.5, 31, 19, 20, 20, 22, 20, 23, 20, 20, 13, 17, 17));
      $this->SetAligns(array('C', 'C', 'L', 'R', 'R', 'R', 'R', 'R', 'R', 'R', 'R', 'R', 'R', 'R'));
    }
  }

  function SssPayable($data, $date = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4.5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakSssPayable($h, $date);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      $this->MultiCell($w, 4.5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakSssPayable($h, $date = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->SetMargins(5, 5, 5);
      $this->AddPage("P", "Letter", 0);
    }
  }

  function RowIpcr($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakIpcr($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakIpcr($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->SetMargins(10, 10, 10);

      $this->AddPage("L", "legal", 0);
    }
  }

  function RowAppointment($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakAppointment($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakAppointment($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "legal", 0);
    }
  }

  function RowAppointment2($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakAppointment2($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakAppointment2($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "A4", 0);
    }
  }

  function RowAppointmentPlantilla($data, $year = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakAppointmentPlantilla($h, $year);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakAppointmentPlantilla($h, $year = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->SetMargins(5, 5, 5);
      $this->AddPage("L", "A4", 0);
      $this->SetFont("Arial", 'B', 8);
      $this->Cell(0, 5, 'Republic of the Philippines', 0, 1, 'C');
      $this->Cell(0, 5, 'DEPARTMENT OF BUDGET AND MANAGEMENT', 0, 1, 'C');
      $this->SetFont("Arial", 'B', 9);
      $this->Cell(0, 5, 'PERSONAL SERVICES ITEMIZATION AND PLANTILLA OF PERSONNEL (PSIPOP)', 0, 1, 'C');
      $this->Cell(0, 5, 'for the Fiscal Year : ' . $year, 0, 1, 'C');
      $this->Ln(10);
      $this->Rect(5, $this->getY(), 156, 10);
      $this->Rect(161, $this->getY(), 132, 10);
      $this->SetFont("Arial", 'B', 7.5);
      $this->Cell(157, 5, 'Department : Department of Social Welfare and Development', 0, 0, 'L');
      $this->Cell(140, 5, 'Bureau/Agency : National Authority for Child Care', 0, 0, 'L');
      $this->Ln(10);
      $this->Cell(45, 5, '', 'LTR', 0, 'C');
      $this->Cell(40, 5, '', 'LTR', 0, 'C');
      $this->Cell(33, 5, '', 'LTR', 0, 'C');
      $this->Cell(4, 5, '', 'LTR', 0, 'C');
      $this->Cell(12, 5, 'AREA', 'LTR', 0, 'C');
      $this->Cell(4, 5, 'L', 'LTR', 0, 'C');
      $this->Cell(18, 5, '', 'LTR', 0, 'C');
      $this->Cell(37, 5, '', 'LTR', 0, 'C');
      $this->Cell(5, 5, '', 'LTR', 0, 'C');
      $this->Cell(14, 5, '', 'LTR', 0, 'C');
      $this->Cell(11, 5, '', 'LTR', 0, 'C');
      $this->Cell(20, 5, '', 'LTR', 0, 'C');
      $this->Cell(17, 5, '', 'LTR', 0, 'C');
      $this->Cell(7, 5, 'S', 'LTR', 0, 'C');
      $this->Cell(21, 5, '', 'LTR', 0, 'C');
      $this->Ln(4);
      $this->Cell(45, 5, '', 'LR', 0, 'C');
      $this->Cell(40, 5, '', 'LR', 0, 'C');
      $this->Cell(33, 5, '', 'LR', 0, 'C');
      $this->Cell(4, 5, 'S', 'LR', 0, 'C');
      $this->Cell(7, 5, 'C', 'LTR', 0, 'C');
      $this->Cell(5, 5, 'T', 'LTR', 0, 'C');
      $this->Cell(4, 5, 'E', 'LR', 0, 'C');
      $this->Cell(18, 5, '', 'LR', 0, 'C');
      $this->Cell(37, 5, '', 'LR', 0, 'C');
      $this->Cell(5, 5, 'S', 'LR', 0, 'C');
      $this->Cell(14, 5, 'DATE', 'LR', 0, 'C');
      $this->Cell(11, 5, '', 'LR', 0, 'C');
      $this->Cell(20, 5, 'DATE OF', 'LR', 0, 'C');
      $this->Cell(17, 5, 'DATE OF', 'LR', 0, 'C');
      $this->Cell(7, 5, 'T', 'LR', 0, 'C');
      $this->Cell(21, 5, 'CIVIL', 'LR', 0, 'C');
      $this->Ln(4);
      $this->Cell(45, 5, '', 'LR', 0, 'C');
      $this->Cell(40, 5, 'POSITION TITLE and', 'LR', 0, 'C');
      $this->Cell(33, 5, 'ANNUAL SALARY', 'LR', 0, 'C');
      $this->Cell(4, 5, 'T', 'LR', 0, 'C');
      $this->Cell(7, 5, 'O', 'LR', 0, 'C');
      $this->Cell(5, 5, 'Y', 'LR', 0, 'C');
      $this->Cell(4, 5, 'V', 'LR', 0, 'C');
      $this->Cell(18, 5, 'P/P/A', 'LR', 0, 'C');
      $this->Cell(37, 5, 'NAME OF INCUMBENT', 'LR', 0, 'C');
      $this->Cell(5, 5, 'E', 'LR', 0, 'C');
      $this->Cell(14, 5, 'OF', 'LR', 0, 'C');
      $this->Cell(11, 5, 'TIN', 'LR', 0, 'C');
      $this->Cell(20, 5, 'ORIGINAL', 'LR', 0, 'C');
      $this->Cell(17, 5, 'LAST', 'LR', 0, 'C');
      $this->Cell(7, 5, 'A', 'LR', 0, 'C');
      $this->Cell(21, 5, 'SERVICE', 'LR', 0, 'C');
      $this->Ln(4);
      $this->Cell(45, 5, 'ITEM NUMBER', 'LR', 0, 'C');
      $this->Cell(40, 5, 'SALARY GRADE', 'LR', 0, 'C');
      $this->Cell(18, 5, 'AUTHORIZED', 'LTR', 0, 'C');
      $this->Cell(15, 5, 'ACTUAL', 'LTR', 0, 'C');
      $this->Cell(4, 5, 'E', 'LR', 0, 'C');
      $this->Cell(7, 5, 'D', 'LR', 0, 'C');
      $this->Cell(5, 5, 'P', 'LR', 0, 'C');
      $this->Cell(4, 5, 'E', 'LR', 0, 'C');
      $this->Cell(18, 5, 'ATTRIBUTION', 'LR', 0, 'C');
      $this->Cell(37, 5, '', 'LR', 0, 'C');
      $this->Cell(5, 5, 'X', 'LR', 0, 'C');
      $this->Cell(14, 5, 'BIRTH', 'LR', 0, 'C');
      $this->Cell(11, 5, '', 'LR', 0, 'C');
      $this->Cell(20, 5, 'APPOINTMENT', 'LR', 0, 'C');
      $this->Cell(17, 5, 'PROMOTION', 'LR', 0, 'C');
      $this->Cell(7, 5, 'T', 'LR', 0, 'C');
      $this->Cell(21, 5, 'ELIGIBILITY', 'LR', 0, 'C');
      $this->Ln(4);
      $this->Cell(45, 5, '', 'LR', 0, 'C');
      $this->Cell(40, 5, '', 'LR', 0, 'C');
      $this->Cell(18, 5, '', 'LR', 0, 'C');
      $this->Cell(15, 5, '', 'LR', 0, 'C');
      $this->Cell(4, 5, 'P', 'LR', 0, 'C');
      $this->Cell(7, 5, 'E', 'LR', 0, 'C');
      $this->Cell(5, 5, 'E', 'LR', 0, 'C');
      $this->Cell(4, 5, 'L', 'LR', 0, 'C');
      $this->Cell(18, 5, '', 'LR', 0, 'C');
      $this->Cell(37, 5, '', 'LR', 0, 'C');
      $this->Cell(5, 5, '', 'LR', 0, 'C');
      $this->Cell(14, 5, '', 'LR', 0, 'C');
      $this->Cell(11, 5, '', 'LR', 0, 'C');
      $this->Cell(20, 5, '', 'LR', 0, 'C');
      $this->Cell(17, 5, '', 'LR', 0, 'C');
      $this->Cell(7, 5, 'U', 'LR', 0, 'C');
      $this->Cell(21, 5, '', 'LR', 0, 'C');
      $this->Ln(4);
      $this->Cell(45, 5, '', 'LR', 0, 'C');
      $this->Cell(40, 5, '', 'LR', 0, 'C');
      $this->Cell(18, 5, '', 'LR', 0, 'C');
      $this->Cell(15, 5, '', 'LR', 0, 'C');
      $this->Cell(4, 5, '', 'LR', 0, 'C');
      $this->Cell(7, 5, '', 'LR', 0, 'C');
      $this->Cell(5, 5, '', 'LR', 0, 'C');
      $this->Cell(4, 5, '', 'LR', 0, 'C');
      $this->Cell(18, 5, '', 'LR', 0, 'C');
      $this->Cell(37, 5, '', 'LR', 0, 'C');
      $this->Cell(5, 5, '', 'LR', 0, 'C');
      $this->Cell(14, 5, '', 'LR', 0, 'C');
      $this->Cell(11, 5, '', 'LR', 0, 'C');
      $this->Cell(20, 5, '', 'LR', 0, 'C');
      $this->Cell(17, 5, '', 'LR', 0, 'C');
      $this->Cell(7, 5, 'S', 'LR', 0, 'C');
      $this->Cell(21, 5, '', 'LR', 0, 'C');
      $this->Ln();
      $this->Cell(45, 5, '(1)', 'LBR', 0, 'C');
      $this->Cell(40, 5, '(2)', 'LBR', 0, 'C');
      $this->Cell(18, 5, '(3)', 'LBR', 0, 'C');
      $this->Cell(15, 5, '(4)', 'LBR', 0, 'C');
      $this->Cell(4, 5, '(5)', 'LBR', 0, 'C');
      $this->Cell(7, 5, '(6)', 'LBR', 0, 'C');
      $this->Cell(5, 5, '(7)', 'LBR', 0, 'C');
      $this->Cell(4, 5, '(8)', 'LBR', 0, 'C');
      $this->Cell(18, 5, '(9)', 'LBR', 0, 'C');
      $this->Cell(37, 5, '(10)', 'LBR', 0, 'C');
      $this->Cell(5, 5, '(11)', 'LBR', 0, 'C');
      $this->Cell(14, 5, '(12)', 'LBR', 0, 'C');
      $this->Cell(11, 5, '(13)', 'LBR', 0, 'C');
      $this->Cell(20, 5, '(14)', 'LBR', 0, 'C');
      $this->Cell(17, 5, '(15)', 'LBR', 0, 'C');
      $this->Cell(7, 5, '(16)', 'LBR', 0, 'C');
      $this->Cell(21, 5, '(17)', 'LBR', 0, 'C');
      $this->Ln();
      $this->SetFont("Arial", '', 6.5);
      $this->SetWidths(array(45, 41, 17, 15, 4, 7, 5, 3, 23, 34, 3, 14, 18, 14, 17, 7, 21));
      $this->SetAligns(array('L', 'L', 'R', 'R', 'L', 'L', 'L', 'L', 'L', 'L', 'L', 'L', 'L', 'L', 'C', 'C', 'C'));
    }
  }

  function RowPublic($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakPublic($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }



  function RowReport($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 1.5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakReport($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      $this->MultiCell($w, 2.5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakReport($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "Letter", 0);
    }
  }

  function CheckPageBreakPublic($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "A4", 0);
    }
  }

  function RowLegal($data, $type = '', $lineHeight = 5)
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = $lineHeight * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakLegal($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, $lineHeight, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakLegal($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "Legal", 0);
    }
  }

  function RowAttendanceReport($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakAttendanceReport($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      if ($i <= 17) {

        $w = $this->widths[$i];

        $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

        //Save the current position

        $x = $this->GetX();

        $y = $this->GetY();

        //Draw the border

        $this->Rect($x, $y, $w, $h);

        //Print the text

        $this->MultiCell($w, 5, $data[$i], 0, $a);

        //Put the position to the right of the cell

        $this->SetXY($x + $w, $y);
      } else {

        $w = $this->widths[$i];

        $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

        //Save the current position

        $x = $this->GetX();

        $y = $this->GetY();

        //Draw the border

        $this->Rect($x, $y, $w, $h + $h);

        //Print the text

        $this->MultiCell($w, 5, $data[$i], 0, $a);

        //Put the position to the right of the cell

        $this->SetXY($x + $w, $y);
      }
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakAttendanceReport($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "Legal", 0);
    }
  }

  function RowAttendanceReport2($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakAttendanceReport2($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      if ($i <= 17) {

        $w = $this->widths[$i];

        $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

        //Save the current position

        $x = $this->GetX();

        $y = $this->GetY();

        //Draw the border

        $this->Rect($x, $y, $w, $h);

        //Print the text

        $this->MultiCell($w, 5, $data[$i], 0, $a);

        //Put the position to the right of the cell

        $this->SetXY($x + $w, $y);
      } else {

        $w = $this->widths[$i];

        $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

        //Save the current position

        $x = $this->GetX();

        $y = $this->GetY();

        //Draw the border

        // $this->Rect($x,$y,$w,$h);

        //Print the text

        $this->MultiCell($w, 5, $data[$i], 0, $a);

        //Put the position to the right of the cell

        $this->SetXY($x + $w, $y);
      }
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakAttendanceReport2($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "Legal", 0);
    }
  }

  function RowLegalP($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakLegalP($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      // $this->Rect($x,$y,$w,$h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakLegalP($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("P", "Legal", 0);
    }
  }

  function RowPayroll($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 3 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakPayroll($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 3, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakPayroll($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", array(215.9, 330.2), 0);
    }
  }

  function RowPayroll2($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakPayroll2($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakPayroll2($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "Legal", 0);
    }
  }

  function RowA4Por($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakA4Por($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakA4Por($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("P", "A4", 0);
    }
  }

  function RowA4Land($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakA4Land($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakA4Land($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "A4", 0);
    }
  }

  function RowA4($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 4 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakA4($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakA4($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "A4", 0);
    }
  }

  function RowA4Ar($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakA4Ar($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 4, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakA4Ar($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "A4", 0);
    }
  }

  function RowEmployee($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakEmployee($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakEmployee($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("L", "Letter", 0);
    }
  }

  function CheckPageBreak2($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("P", "legal", 0);
    }
  }



  function RowPayrollRata($data, $type = '')
  {

    //Calculate the height of the row

    $nb = 0;

    for ($i = 0; $i < count($data); $i++) {

      $nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
    }

    $h = 5 * $nb;

    //Issue a page break first if needed

    $this->CheckPageBreakPayrollRata($h, $type);

    //Draw the cells of the row

    for ($i = 0; $i < count($data); $i++) {

      $w = $this->widths[$i];

      $a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

      //Save the current position

      $x = $this->GetX();

      $y = $this->GetY();

      //Draw the border

      $this->Rect($x, $y, $w, $h);

      //Print the text

      $this->MultiCell($w, 5, $data[$i], 0, $a);

      //Put the position to the right of the cell

      $this->SetXY($x + $w, $y);
    }

    //Go to the next line

    $this->Ln($h);
  }

  function CheckPageBreakPayrollRata($h, $type = '')
  {

    //If the height h would cause an overflow, add a new page immediately

    if ($this->GetY() + $h > $this->PageBreakTrigger) {

      $this->AddPage("P", "A4", 0);
    }
  }

  function CheckPageBreak($h, $type = '')
  {
    if ($type == 'L') {
      //If the height h would cause an overflow, add a new page immediately
      if ($this->GetY() + $h > $this->PageBreakTrigger)
        $this->AddPage("L", "A4", 0);
    } else {
      //If the height h would cause an overflow, add a new page immediately
      if ($this->GetY() + $h > $this->PageBreakTrigger)
        $this->AddPage("P", "A4", 0);
    }
  }

  function NbLines($w, $txt)
  {
    //Computes the number of lines a MultiCell of width w will take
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


  //variables of html parser
  protected $B;
  protected $I;
  protected $U;
  protected $HREF;
  protected $fontList;
  protected $issetfont;
  protected $issetcolor;

  function __construct($orientation = 'P', $unit = 'mm', $format = 'A4')
  {
    //Call parent constructor
    parent::__construct($orientation, $unit, $format);

    //Initialization
    $this->B = 0;
    $this->I = 0;
    $this->U = 0;
    $this->HREF = '';

    $this->tableborder = 0;
    $this->tdbegin = false;
    $this->tdwidth = 0;
    $this->tdheight = 0;
    $this->tdalign = "L";
    $this->tdbgcolor = false;

    $this->oldx = 0;
    $this->oldy = 0;

    $this->fontlist = array("arial", "times", "courier", "helvetica", "symbol");
    $this->issetfont = false;
    $this->issetcolor = false;
  }

  //////////////////////////////////////
  //html parser


  function WriteHTML($html)
  {
    $html = strip_tags($html, "<b><u><i><a><img><p><br><strong><em><font><tr><blockquote><hr><td><tr><table><sup>"); //remove all unsupported tags
    $html = str_replace("\n", '', $html); //replace carriage returns with spaces
    $html = str_replace("\t", '', $html); //replace carriage returns with spaces
    $a = preg_split('/<(.*)>/U', $html, -1, PREG_SPLIT_DELIM_CAPTURE); //explode the string
    foreach ($a as $i => $e) {
      if ($i % 2 == 0) {
        //Text
        if ($this->HREF)
          $this->PutLink($this->HREF, $e);
        elseif ($this->tdbegin) {
          if (trim($e) != '' && $e != "&nbsp;") {
            $this->Cell($this->tdwidth, $this->tdheight, $e, $this->tableborder, '', $this->tdalign, $this->tdbgcolor);
          } elseif ($e == "&nbsp;") {
            $this->Cell($this->tdwidth, $this->tdheight, '', $this->tableborder, '', $this->tdalign, $this->tdbgcolor);
          }
        } else
          $this->Write(5, stripslashes(txtentities($e)));
      } else {
        //Tag
        if ($e[0] == '/')
          $this->CloseTag(strtoupper(substr($e, 1)));
        else {
          //Extract attributes
          $a2 = explode(' ', $e);
          $tag = strtoupper(array_shift($a2));
          $attr = array();
          foreach ($a2 as $v) {
            if (preg_match('/([^=]*)=["\']?([^"\']*)/', $v, $a3))
              $attr[strtoupper($a3[1])] = $a3[2];
          }
          $this->OpenTag($tag, $attr);
        }
      }
    }
  }

  function OpenTag($tag, $attr)
  {
    //Opening tag
    switch ($tag) {

      case 'SUP':
        if (!empty($attr['SUP'])) {
          //Set current font to 6pt     
          $this->SetFont('', '', 6);
          //Start 125cm plus width of cell to the right of left margin         
          //Superscript "1" 
          $this->Cell(2, 2, $attr['SUP'], 0, 0, 'L');
        }
        break;

      case 'TABLE': // TABLE-BEGIN
        if (!empty($attr['BORDER'])) $this->tableborder = $attr['BORDER'];
        else $this->tableborder = 0;
        break;
      case 'TR': //TR-BEGIN
        break;
      case 'TD': // TD-BEGIN
        if (!empty($attr['WIDTH'])) $this->tdwidth = ($attr['WIDTH'] / 4);
        else $this->tdwidth = 40; // Set to your own width if you need bigger fixed cells
        if (!empty($attr['HEIGHT'])) $this->tdheight = ($attr['HEIGHT'] / 6);
        else $this->tdheight = 6; // Set to your own height if you need bigger fixed cells
        if (!empty($attr['ALIGN'])) {
          $align = $attr['ALIGN'];
          if ($align == 'LEFT') $this->tdalign = 'L';
          if ($align == 'CENTER') $this->tdalign = 'C';
          if ($align == 'RIGHT') $this->tdalign = 'R';
        } else $this->tdalign = 'L'; // Set to your own
        if (!empty($attr['BGCOLOR'])) {
          $coul = hex2dec($attr['BGCOLOR']);
          $this->SetFillColor($coul['R'], $coul['G'], $coul['B']);
          $this->tdbgcolor = true;
        }
        $this->tdbegin = true;
        break;

      case 'HR':
        if (!empty($attr['WIDTH']))
          $Width = $attr['WIDTH'];
        else
          $Width = $this->w - $this->lMargin - $this->rMargin;
        $x = $this->GetX();
        $y = $this->GetY();
        $this->SetLineWidth(0.2);
        $this->Line($x, $y, $x + $Width, $y);
        $this->SetLineWidth(0.2);
        $this->Ln(1);
        break;
      case 'STRONG':
        $this->SetStyle('B', true);
        break;
      case 'EM':
        $this->SetStyle('I', true);
        break;
      case 'B':
      case 'I':
      case 'U':
        $this->SetStyle($tag, true);
        break;
      case 'A':
        $this->HREF = $attr['HREF'];
        break;
      case 'IMG':
        if (isset($attr['SRC']) && (isset($attr['WIDTH']) || isset($attr['HEIGHT']))) {
          if (!isset($attr['WIDTH']))
            $attr['WIDTH'] = 0;
          if (!isset($attr['HEIGHT']))
            $attr['HEIGHT'] = 0;
          $this->Image($attr['SRC'], $this->GetX(), $this->GetY(), px2mm($attr['WIDTH']), px2mm($attr['HEIGHT']));
        }
        break;
      case 'BLOCKQUOTE':
      case 'BR':
        $this->Ln(5);
        break;
      case 'P':
        $this->Ln(10);
        break;
      case 'FONT':
        if (isset($attr['COLOR']) && $attr['COLOR'] != '') {
          $coul = hex2dec($attr['COLOR']);
          $this->SetTextColor($coul['R'], $coul['G'], $coul['B']);
          $this->issetcolor = true;
        }
        if (isset($attr['FACE']) && in_array(strtolower($attr['FACE']), $this->fontlist)) {
          $this->SetFont(strtolower($attr['FACE']));
          $this->issetfont = true;
        }
        if (isset($attr['FACE']) && in_array(strtolower($attr['FACE']), $this->fontlist) && isset($attr['SIZE']) && $attr['SIZE'] != '') {
          $this->SetFont(strtolower($attr['FACE']), '', $attr['SIZE']);
          $this->issetfont = true;
        }
        break;
    }
  }

  function CloseTag($tag)
  {
    //Closing tag
    if ($tag == 'SUP') {
    }

    if ($tag == 'TD') { // TD-END
      $this->tdbegin = false;
      $this->tdwidth = 0;
      $this->tdheight = 0;
      $this->tdalign = "L";
      $this->tdbgcolor = false;
    }
    if ($tag == 'TR') { // TR-END
      $this->Ln();
    }
    if ($tag == 'TABLE') { // TABLE-END
      $this->tableborder = 0;
    }

    if ($tag == 'STRONG')
      $tag = 'B';
    if ($tag == 'EM')
      $tag = 'I';
    if ($tag == 'B' || $tag == 'I' || $tag == 'U')
      $this->SetStyle($tag, false);
    if ($tag == 'A')
      $this->HREF = '';
    if ($tag == 'FONT') {
      if ($this->issetcolor == true) {
        $this->SetTextColor(0);
      }
      if ($this->issetfont) {
        $this->SetFont('arial');
        $this->issetfont = false;
      }
    }
  }

  function SetStyle($tag, $enable)
  {
    //Modify style and select corresponding font
    $this->$tag += ($enable ? 1 : -1);
    $style = '';
    foreach (array('B', 'I', 'U') as $s) {
      if ($this->$s > 0)
        $style .= $s;
    }
    $this->SetFont('', $style);
  }

  function PutLink($URL, $txt)
  {
    //Put a hyperlink
    $this->SetTextColor(0, 0, 255);
    $this->SetStyle('U', true);
    $this->Write(5, $txt, $URL);
    $this->SetStyle('U', false);
    $this->SetTextColor(0);
  }
  function WordWrap(&$text, $maxwidth)
  {
    $text = trim($text);
    if ($text === '')
      return 0;
    $space = $this->GetStringWidth(' ');
    $lines = explode("\n", $text);
    $text = '';
    $count = 0;

    foreach ($lines as $line) {
      $words = preg_split('/ +/', $line);
      $width = 0;

      foreach ($words as $word) {
        $wordwidth = $this->GetStringWidth($word);
        if ($wordwidth > $maxwidth) {
          // Word is too long, we cut it
          for ($i = 0; $i < strlen($word); $i++) {
            $wordwidth = $this->GetStringWidth(substr($word, $i, 1));
            if ($width + $wordwidth <= $maxwidth) {
              $width += $wordwidth;
              $text .= substr($word, $i, 1);
            } else {
              $width = $wordwidth;
              $text = rtrim($text) . "\n" . substr($word, $i, 1);
              $count++;
            }
          }
        } elseif ($width + $wordwidth <= $maxwidth) {
          $width += $wordwidth + $space;
          $text .= $word . ' ';
        } else {
          $width = $wordwidth + $space;
          $text = $text . "\n" . $word . ' ';
          $count++;
        }
      }
      $text = $text . "\n";
      $count++;
    }
    $text = $text;
    return $count;
  }

    //   function SectionTitle2($title) {
    //     $this->SetFillColor(255, 255, 255);
    //     $this->SetFont('Arial', 'B', 12);
    //     $this->Cell(0, 8, $title, 1, 1, 'L', true);
    //     $this->Ln(1);
    // }


 function FormLabelInline($label, $note = '', $labelWidth = 35) {
        $this->SetFont('Arial', 'B', 9);
        $this->Cell($labelWidth, 6, strtoupper($label), 0, 0, 'L');
        
        if ($note != '') {
            $this->SetFont('Arial', 'I', 8);
            $this->Write(6, ' ' . $note);
        }
    }
    
    // Input Box with border
    // function InputBox($width, $height = 6, $value = '', $border = 1) {
    //     $x = $this->GetX();
    //     $y = $this->GetY();
        
    //     if ($value != '') {
    //         $this->SetFont('Arial', '', 10);
    //         $this->Cell($width, $height, $value, $border, 0, 'L');
    //     } else {
    //         $this->Cell($width, $height, '', $border, 0, 'L');
    //     }
    // }


    
    // Textarea Box
    function TextareaBox($width, $height = 20, $value = '') {
        $x = $this->GetX();
        $y = $this->GetY();
        $this->Rect($x, $y, $width, $height);
        
        if ($value != '') {
            $this->SetFont('Arial', '', 9);
            $this->MultiCell($width, 4, $value, 0, 'L');
        } else {
            $this->Cell($width, $height, '', 0, 0, 'L');
        }
    }
    
    // Checkbox with Label
    function CheckboxItem($label, $checked = false, $indent = 0) {
        $this->SetX($this->GetX() + $indent);
        
        // Draw checkbox
        $x = $this->GetX();
        $y = $this->GetY();
        $this->Rect($x, $y + 0.5, 3.5, 3.5);
        
        if ($checked) {
            $this->SetFont('Arial', 'B', 9);
            $this->SetXY($x + 0.3, $y - 0.8);
            $this->Cell(3.5, 3.5, 'X', 0, 0, 'C');
        }
        
        // Label
        $this->SetXY($x + 5, $y);
        $this->SetFont('Arial', '', 9);
        $this->MultiCell(0, 4, $label, 0, 'L');
    }
    
    // Radio Button with Label
    function RadioButton($label, $checked = false, $indent = 0) {
        $this->SetX($this->GetX() + $indent);
        
        // Draw circle
        $x = $this->GetX();
        $y = $this->GetY();
        $this->Circle($x + 2, $y + 2.5, 1.8);
        
        if ($checked) {
            $this->SetFillColor(0, 0, 0);
            $this->Circle($x + 2, $y + 2.5, 1, 'F');
        }
        
        // Label
        $this->SetXY($x + 5, $y);
        $this->SetFont('Arial', '', 9);
        $this->MultiCell(0, 4, $label, 0, 'L');
    }
    
    // Circle for radio buttons
    function Circle($x, $y, $r, $style = 'D') {
        $this->Ellipse($x, $y, $r, $r, $style);
    }
    
    // Ellipse
    function Ellipse($x, $y, $rx, $ry, $style = 'D') {
        if ($style == 'F')
            $op = 'f';
        elseif ($style == 'FD' || $style == 'DF')
            $op = 'B';
        else
            $op = 'S';
        
        $lx = 4/3 * (M_SQRT2 - 1) * $rx;
        $ly = 4/3 * (M_SQRT2 - 1) * $ry;
        
        $this->_out(sprintf('%.2F %.2F m %.2F %.2F %.2F %.2F %.2F %.2F c',
            ($x + $rx) * $this->k, ($this->h - $y) * $this->k,
            ($x + $rx) * $this->k, ($this->h - ($y - $ly)) * $this->k,
            ($x + $lx) * $this->k, ($this->h - ($y - $ry)) * $this->k,
            $x * $this->k, ($this->h - ($y - $ry)) * $this->k));
        
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
            ($x - $lx) * $this->k, ($this->h - ($y - $ry)) * $this->k,
            ($x - $rx) * $this->k, ($this->h - ($y - $ly)) * $this->k,
            ($x - $rx) * $this->k, ($this->h - $y) * $this->k));
        
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
            ($x - $rx) * $this->k, ($this->h - ($y + $ly)) * $this->k,
            ($x - $lx) * $this->k, ($this->h - ($y + $ry)) * $this->k,
            $x * $this->k, ($this->h - ($y + $ry)) * $this->k));
        
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c %s',
            ($x + $lx) * $this->k, ($this->h - ($y + $ry)) * $this->k,
            ($x + $rx) * $this->k, ($this->h - ($y + $ly)) * $this->k,
            ($x + $rx) * $this->k, ($this->h - $y) * $this->k,
            $op));
    }
    
    function SectionTitle2($title) {
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(0, 6, $title, 0, 1, 'L');
    }
    
    // Field Label with gray background
    function FieldLabel($text, $width, $height = 6, $note = '') {
        $this->SetFillColor(220, 220, 220);
        $this->SetFont('Arial', 'B', 7);
        $this->Cell($width, $height, strtoupper($text) . ' ', 0, 0, 'L', true);
        
        if ($note != '') {
            $this->SetFont('Arial', 'I', 7);
            $this->Write($height, $note);
        }
    }
    
    // Input Box
    function InputBox($width, $height = 6, $border = 1) {
        $this->Cell($width, $height, '', $border, 0, 'L');
    }
    
    // Checkbox
    function Checkbox($label, $checked = false, $width = 5) {
        $x = $this->GetX();
        $y = $this->GetY();
        
        // Draw checkbox
        $this->Rect($x, $y + 0.5, 3.5, 3.5);
        
        if ($checked) {
            $this->SetFont('Arial', 'B', 8);
            $this->SetXY($x + 0.3, $y - 0.5);
            $this->Cell(3.5, 3.5, 'X', 0, 0, 'C');
        }
        
        // Label
        $this->SetXY($x + 4.5, $y);
        $this->SetFont('Arial', '', 8);
        $this->Cell($width, 4, $label, 0, 0, 'L');
        $this->SetX($x + $width + 4.5);
    }
    
    // Text area with border
    function TextBox($width, $height) {
        $x = $this->GetX();
        $y = $this->GetY();
        $this->Rect($x, $y, $width, $height);
        $this->Cell($width, $height, '', 0, 0, 'L');
    }

    // Highlight Box (Yellow background)
    function HighlightBox($text) {
        $this->SetFillColor(255, 250, 205);
        $x = $this->GetX();
        $y = $this->GetY();
        
        // Draw box with border
        $this->Rect($x, $y, 190, 18, 'FD');
        
        // Add text with inline input
        $this->SetXY($x + 2, $y + 2);
        $this->SetFont('Arial', 'I', 9);
        
        $this->Write(4, 'I accept the allocated ');
        
        // Small input box inline
        $currentX = $this->GetX();
        $currentY = $this->GetY();
        // $this->Rect($currentX, $currentY - 1, 12, 5);
        $this->SetX($currentX + 13);
        
        $this->Write(4, ' days of the 105-days maternity leave from the');
        $this->Ln(4);
        $this->SetX($x + 2);
        $this->Write(4, 'abovementioned female employee and I/we submit the attached proof of our relationship. It is understood');
        $this->Ln(4);
        $this->SetX($x + 2);
        $this->Write(4, 'that the allocated maternity leave is for the care of our/her newborn child.');
        
        $this->SetY($y + 20);
    }

  //MultiCell with bullet
  function MultiCellBlt($w, $h, $blt, $txt, $border = 0, $align = 'J', $fill = false)
  {

    //Get bullet width including margins
    $blt_width = $this->GetStringWidth($blt) + $this->cMargin * 2;

    //Save x
    $bak_x = $this->x;

    //Output bullet
    $this->Cell($blt_width, $h, $blt, 0, '', $fill);

    //Output text
    $this->MultiCell($w - $blt_width, $h, $txt, $border, $align, $fill);

    //Restore x
    $this->x = $bak_x;
  }

  function WriteTag($w, $h, $txt, $border = 0, $align = "J", $fill = false, $padding = 0)
  {
    $this->wLine = $w;
    $this->hLine = $h;
    $this->Text = trim($txt);
    $this->Text = preg_replace("/\n|\r|\t/", "", $this->Text);
    $this->border = $border;
    $this->align = $align;
    $this->fill = $fill;
    $this->Padding = $padding;

    $this->Xini = $this->GetX();
    $this->href = "";
    $this->PileStyle = array();
    $this->TagHref = array();
    $this->LastLine = false;
    $this->NextLineBegin = array();

    $this->SetSpace();
    $this->Padding();
    $this->LineLength();
    $this->BorderTop();

    while ($this->Text != "") {

      $this->MakeLine();

      $this->PrintLine();
    }

    $this->BorderBottom();
  }

  function SetStyle2($tag, $family, $style, $size, $color, $indent = -1, $bullet = '')
  {

    $tag = trim($tag);

    $this->TagStyle[$tag]['family'] = trim($family);

    $this->TagStyle[$tag]['style'] = trim($style);

    $this->TagStyle[$tag]['size'] = trim($size);

    $this->TagStyle[$tag]['color'] = trim($color);

    $this->TagStyle[$tag]['indent'] = $indent;

    $this->TagStyle[$tag]['bullet'] = $bullet;
  }

  // Private Functions

  function SetSpace()
  {

    $tag = $this->Parser($this->Text);

    $this->FindStyle($tag[2], 0);

    $this->DoStyle(0);

    $this->Space = $this->GetStringWidth(" ");
  }

  function Padding()
  {

    if (preg_match("/^.+,/", $this->Padding)) {
      $tab = explode(",", $this->Padding);
      $this->lPadding = $tab[0];
      $this->tPadding = $tab[1];
      if (isset($tab[2]))
        $this->bPadding = $tab[2];
      else
        $this->bPadding = $this->tPadding;
      if (isset($tab[3]))
        $this->rPadding = $tab[3];
      else
        $this->rPadding = $this->lPadding;
    } else {
      $this->lPadding = $this->Padding;
      $this->tPadding = $this->Padding;
      $this->bPadding = $this->Padding;
      $this->rPadding = $this->Padding;
    }
    if ($this->tPadding < $this->LineWidth)
      $this->tPadding = $this->LineWidth;
  }

  function LineLength()
  {
    if ($this->wLine == 0)
      $this->wLine = $this->w - $this->Xini - $this->rMargin;

    $this->wTextLine = $this->wLine - $this->lPadding - $this->rPadding;
  }

  function BorderTop()
  {
    $border = 0;
    if ($this->border == 1)
      $border = "TLR";
    $this->Cell($this->wLine, $this->tPadding, "", $border, 0, 'C', $this->fill);
    $y = $this->GetY() + $this->tPadding;
    $this->SetXY($this->Xini, $y);
  }

  function BorderBottom()
  {
    $border = 0;
    if ($this->border == 1)
      $border = "BLR";
    $this->Cell($this->wLine, $this->bPadding, "", $border, 0, 'C', $this->fill);
  }

  function DoStyle($ind)
  {
    if (!isset($this->TagStyle[$ind]))
      return;

    $this->SetFont(
      $this->TagStyle[$ind]['family'],
      $this->TagStyle[$ind]['style'],
      $this->TagStyle[$ind]['size']
    );

    $tab = explode(",", $this->TagStyle[$ind]['color']);
    if (count($tab) == 1)
      $this->SetTextColor($tab[0]);
    else
      $this->SetTextColor($tab[0], $tab[1], $tab[2]);
  }

  function FindStyle($tag, $ind)
  {
    $tag = trim($tag);

    // Family
    if ($this->TagStyle[$tag]['family'] != "")
      $family = $this->TagStyle[$tag]['family'];
    else {
      foreach ($this->PileStyle as $val) {
        $val = trim($val);
        if ($this->TagStyle[$val]['family'] != "") {
          $family = $this->TagStyle[$val]['family'];
          break;
        }
      }
    }

    // Style
    $style = "";
    $style1 = strtoupper($this->TagStyle[$tag]['style']);
    if ($style1 != "N") {
      $bold = false;
      $italic = false;
      $underline = false;
      foreach ($this->PileStyle as $val) {
        $val = trim($val);
        $style1 = strtoupper($this->TagStyle[$val]['style']);
        if ($style1 == "N")
          break;
        else {
          if (strpos($style1, "B") !== false)
            $bold = true;
          if (strpos($style1, "I") !== false)
            $italic = true;
          if (strpos($style1, "U") !== false)
            $underline = true;
        }
      }
      if ($bold)
        $style .= "B";
      if ($italic)
        $style .= "I";
      if ($underline)
        $style .= "U";
    }

    // Size
    if ($this->TagStyle[$tag]['size'] != 0)
      $size = $this->TagStyle[$tag]['size'];
    else {
      foreach ($this->PileStyle as $val) {
        $val = trim($val);
        if ($this->TagStyle[$val]['size'] != 0) {
          $size = $this->TagStyle[$val]['size'];
          break;
        }
      }
    }

    // Color
    if ($this->TagStyle[$tag]['color'] != "")
      $color = $this->TagStyle[$tag]['color'];
    else {
      foreach ($this->PileStyle as $val) {
        $val = trim($val);
        if ($this->TagStyle[$val]['color'] != "") {
          $color = $this->TagStyle[$val]['color'];
          break;
        }
      }
    }

    // Result
    $this->TagStyle[$ind]['family'] = $family;
    $this->TagStyle[$ind]['style'] = $style;
    $this->TagStyle[$ind]['size'] = $size;
    $this->TagStyle[$ind]['color'] = $color;
    $this->TagStyle[$ind]['indent'] = $this->TagStyle[$tag]['indent'];
  }

  function Parser($text)
  {
    $tab = array();
    // Closing tag
    if (preg_match("|^(</([^>]+)>)|", $text, $regs)) {
      $tab[1] = "c";
      $tab[2] = trim($regs[2]);
    }
    // Opening tag
    else if (preg_match("|^(<([^>]+)>)|", $text, $regs)) {
      $regs[2] = preg_replace("/^a/", "a ", $regs[2]);
      $tab[1] = "o";
      $tab[2] = trim($regs[2]);

      // Presence of attributes
      if (preg_match("/(.+) (.+)='(.+)'/", $regs[2])) {
        $tab1 = preg_split("/ +/", $regs[2]);
        $tab[2] = trim($tab1[0]);
        foreach ($tab1 as $i => $couple) {
          if ($i > 0) {
            $tab2 = explode("=", $couple);
            $tab2[0] = trim($tab2[0]);
            $tab2[1] = trim($tab2[1]);
            $end = strlen($tab2[1]) - 2;
            $tab[$tab2[0]] = substr($tab2[1], 1, $end);
          }
        }
      }
    }
    // Space
    else if (preg_match("/^( )/", $text, $regs)) {
      $tab[1] = "s";
      $tab[2] = ' ';
    }
    // Text
    else if (preg_match("/^([^< ]+)/", $text, $regs)) {
      $tab[1] = "t";
      $tab[2] = trim($regs[1]);
    }

    $begin = strlen($regs[1]);
    $end = strlen($text);
    $text = substr($text, $begin, $end);
    $tab[0] = $text;

    return $tab;
  }

  function MakeLine()
  {
    $this->Text .= " ";
    $this->LineLength = array();
    $this->TagHref = array();
    $Length = 0;
    $this->nbSpace = 0;

    $i = $this->BeginLine();
    $this->TagName = array();

    if ($i == 0) {
      $Length = $this->StringLength[0];
      $this->TagName[0] = 1;
      $this->TagHref[0] = $this->href;
    }

    while ($Length < $this->wTextLine) {
      $tab = $this->Parser($this->Text);
      $this->Text = $tab[0];
      if ($this->Text == "") {
        $this->LastLine = true;
        break;
      }

      if ($tab[1] == "o") {
        array_unshift($this->PileStyle, $tab[2]);
        $this->FindStyle($this->PileStyle[0], $i + 1);

        $this->DoStyle($i + 1);
        $this->TagName[$i + 1] = 1;
        if ($this->TagStyle[$tab[2]]['indent'] != -1) {
          $Length += $this->TagStyle[$tab[2]]['indent'];
          $this->Indent = $this->TagStyle[$tab[2]]['indent'];
          $this->Bullet = $this->TagStyle[$tab[2]]['bullet'];
        }
        if ($tab[2] == "a")
          $this->href = $tab['href'];
      }

      if ($tab[1] == "c") {
        array_shift($this->PileStyle);
        if (isset($this->PileStyle[0])) {
          $this->FindStyle($this->PileStyle[0], $i + 1);
          $this->DoStyle($i + 1);
        }
        $this->TagName[$i + 1] = 1;
        if ($this->TagStyle[$tab[2]]['indent'] != -1) {
          $this->LastLine = true;
          $this->Text = trim($this->Text);
          break;
        }
        if ($tab[2] == "a")
          $this->href = "";
      }

      if ($tab[1] == "s") {
        $i++;
        $Length += $this->Space;
        $this->Line2Print[$i] = "";
        if ($this->href != "")
          $this->TagHref[$i] = $this->href;
      }

      if ($tab[1] == "t") {
        $i++;
        $this->StringLength[$i] = $this->GetStringWidth($tab[2]);
        $Length += $this->StringLength[$i];
        $this->LineLength[$i] = $Length;
        $this->Line2Print[$i] = $tab[2];
        if ($this->href != "")
          $this->TagHref[$i] = $this->href;
      }
    }

    trim($this->Text);
    if ($Length > $this->wTextLine || $this->LastLine == true)
      $this->EndLine();
  }

  function BeginLine()
  {
    $this->Line2Print = array();
    $this->StringLength = array();

    if (isset($this->PileStyle[0])) {
      $this->FindStyle($this->PileStyle[0], 0);
      $this->DoStyle(0);
    }

    if (count($this->NextLineBegin) > 0) {
      $this->Line2Print[0] = $this->NextLineBegin['text'];
      $this->StringLength[0] = $this->NextLineBegin['length'];
      $this->NextLineBegin = array();
      $i = 0;
    } else {
      preg_match("/^(( *(<([^>]+)>)* *)*)(.*)/", $this->Text, $regs);
      $regs[1] = str_replace(" ", "", $regs[1]);
      $this->Text = $regs[1] . $regs[5];
      $i = -1;
    }

    return $i;
  }

  function EndLine()
  {
    if (end($this->Line2Print) != "" && $this->LastLine == false) {
      $this->NextLineBegin['text'] = array_pop($this->Line2Print);
      $this->NextLineBegin['length'] = end($this->StringLength);
      array_pop($this->LineLength);
    }

    while (end($this->Line2Print) === "")
      array_pop($this->Line2Print);

    $this->Delta = $this->wTextLine - end($this->LineLength);

    $this->nbSpace = 0;
    for ($i = 0; $i < count($this->Line2Print); $i++) {
      if ($this->Line2Print[$i] == "")
        $this->nbSpace++;
    }
  }

  function PrintLine()
  {
    $border = 0;
    if ($this->border == 1)
      $border = "LR";
    $this->Cell($this->wLine, $this->hLine, "", $border, 0, 'C', $this->fill);
    $y = $this->GetY();
    $this->SetXY($this->Xini + $this->lPadding, $y);

    if ($this->Indent > 0) {
      if ($this->Bullet != '')
        $this->SetTextColor(0);
      $this->Cell($this->Indent, $this->hLine, $this->Bullet);
      $this->Indent = -1;
      $this->Bullet = '';
    }

    $space = $this->LineAlign();
    $this->DoStyle(0);
    for ($i = 0; $i < count($this->Line2Print); $i++) {
      if (isset($this->TagName[$i]))
        $this->DoStyle($i);
      if (isset($this->TagHref[$i]))
        $href = $this->TagHref[$i];
      else
        $href = '';
      if ($this->Line2Print[$i] == "")
        $this->Cell($space, $this->hLine, "         ", 0, 0, 'C', false, $href);
      else
        $this->Cell($this->StringLength[$i], $this->hLine, $this->Line2Print[$i], 0, 0, 'C', false, $href);
    }

    $this->LineBreak();
    if ($this->LastLine && $this->Text != "")
      $this->EndParagraph();
    $this->LastLine = false;
  }

  function LineAlign()
  {
    $space = $this->Space;
    if ($this->align == "J") {
      if ($this->nbSpace != 0)
        $space = $this->Space + ($this->Delta / $this->nbSpace);
      if ($this->LastLine)
        $space = $this->Space;
    }

    if ($this->align == "R")
      $this->Cell($this->Delta, $this->hLine);

    if ($this->align == "C")
      $this->Cell($this->Delta / 2, $this->hLine);

    return $space;
  }

  function LineBreak()
  {
    $x = $this->Xini;
    $y = $this->GetY() + $this->hLine;
    $this->SetXY($x, $y);
  }

  function EndParagraph()
  {
    $border = 0;
    if ($this->border == 1)
      $border = "LR";
    $this->Cell($this->wLine, $this->hLine / 2, "", $border, 0, 'C', $this->fill);
    $x = $this->Xini;
    $y = $this->GetY() + $this->hLine / 2;
    $this->SetXY($x, $y);
  }

  
}


