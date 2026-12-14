<?php
App::uses('BalanceSheetsController', 'Controller');
App::uses('SavingsController', 'Controller');
App::uses('AccountingEntriesController', 'Controller');
App::uses('TrialBalancesController', 'Controller');
App::uses('DividendsController', 'Controller');
App::uses('MembersController', 'Controller');
App::uses('InterestIncomesController', 'Controller');
App::uses('DailyPaymentsController', 'Controller');
App::uses('PaymentNotificationsController', 'Controller');
App::uses('CollectionReportsController', 'Controller');
App::uses('IncomeStatementsController', 'Controller');
App::uses('LoansController', 'Controller');
App::uses('ShareCapitalsController', 'Controller');
App::uses('CategoriesController', 'Controller');
App::uses('StatementOfOperationsController', 'Controller');
App::uses('ReportsController', 'Controller');

class PrintController extends AppController
{
  public $uses = array(
    'Loan',
    'Collection',
    'AccountingBook',
    'CollectionSub',
    'ShareCapital',
    'Member',
    'MemberCertificationSignee',
    'ConfidentialBackgroundInvestigation',
    'ConfidentialBackgroundInvestigationSub',
    'Saving',
    'SaranaySaving',
    'SavingSub',
    'Member',
    'AccountingEntrySub',
    'UserLog',
    'Category',
    'Account',
    'PatronageRefund',
    'Collection',
    'CustomerLog',
    'LoyaltyRequest'
  );
  public $layout = null;


  public function CollectionList()
  {



    $conditions = array();

    $conditions['search'] = '';

    if (isset($this->request->query['search'])) {

      $search = $this->request->query['search'];

      $conditions['search'] = $search;
    }

    $conditions['date'] = '';

    if (isset($this->request->query['date'])) {

      $date = date('Y-m-d', strtotime($this->request->query['date']));

      $conditions['date'] = "AND Collection.date = '$date'";
    }

    // advance search
    if (isset($this->request->query['startDate'])) {

      $start = date('Y-m-d', strtotime($this->request->query['startDate']));

      $end = date('Y-m-d', strtotime($this->request->query['endDate']));

      $conditions['date'] = "AND Collection.date >= '$start' AND Collection.date <= '$end'";
    }



    $data = $this->Collection->query($this->Collection->getAll($conditions));

    // $this->set(compact('data'));

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10, 10, 10);
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "legal", 0);
    $pdf->footerBool = true;
    $pdf->footerSystem = true;
    $pdf->Image($this->serverUrl() . '/assets/img/porac.png', 52, 7, 21, 20);
    $pdf->SetFont("Times", '', 11);
    $pdf->Cell(0, 5, 'Republic of the Philippines', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Province of Pampanga', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Municipality of Porac', 0, 0, 'C');
    $pdf->Ln(15);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Electronic Treasury System', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date('F d, Y'), 0, 0, 'R');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Porac, Pampanga', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date("h:i:s A"), 0, 0, 'R');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(0, 5, "COLLECTION LIST", 0, 0, 'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 8);
    $pdf->SetFillColor(217, 237, 247);
    $pdf->Cell(10, 5, '#', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'CODE', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'DATE', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'AMOUNT', 1, 0, 'C', 1);
    $pdf->Cell(95, 5, 'PAYOR', 1, 0, 'C', 1);
    $pdf->Ln();
    $pdf->SetFont("Times", '', 8);
    $pdf->SetWidths(array(10, 30, 30, 30, 95));
    $pdf->SetAligns(array('C', 'C', 'C', 'R', 'L'));

    if (!empty($data)) {

      foreach ($data as $key => $datas) {

        $pdf->RowLegalP(array(

          $key + 1,

          $datas['Collection']['code'],

          fdate($datas['Collection']['date'], 'm/d/Y'),

          fnumber($datas['Collection']['amount'], 2),

          strtoupper($datas['Collection']['name']),

        ));
      }
    } else {

      $pdf->Cell(195, 5, 'No data available.', 1, 1, 'C');
    }

    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(23, 5, 'Prepared By:', 0, 0, 'L');
    $pdf->Cell(165, 5, $full_name, 0, 0, 'L');

    $pdf->output();
    exit();
  }

  public function FrontDesk()
  {

    $data = $this->CustomerLog->find('all', array(

      'conditions' => array(

        'CustomerLog.visible' => true

      ),

      'order'      => array(
        'CustomerLog.id' => 'DESC'
      )
    ));

    // $this->set(compact('data'));

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10, 10, 10);
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "legal", 0);
    $pdf->footerBool = true;
    $pdf->footerSystem = true;
    $pdf->Image($this->serverUrl() . '/assets/img/porac.png', 52, 7, 21, 20);
    $pdf->SetFont("Times", '', 11);
    $pdf->Cell(0, 5, 'Republic of the Philippines', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Province of Pampanga', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Municipality of Porac', 0, 0, 'C');
    $pdf->Ln(15);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Electronic Treasury System', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date('F d, Y'), 0, 0, 'R');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Porac, Pampanga', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date("h:i:s A"), 0, 0, 'R');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(0, 5, "FRONT DESK", 0, 0, 'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 8);
    $pdf->SetFillColor(217, 237, 247);
    $pdf->Cell(10, 5, '#', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'DATE/TIME', 1, 0, 'C', 1);
    $pdf->Cell(45, 5, 'DEPARTMENT', 1, 0, 'C', 1);
    $pdf->Cell(70, 5, 'GUEST NAME', 1, 0, 'C', 1);
    $pdf->Cell(40, 5, 'CONCERN', 1, 0, 'C', 1);
    $pdf->Ln();
    $pdf->SetFont("Times", '', 8);
    $pdf->SetWidths(array(10, 30, 45, 70, 40));
    $pdf->SetAligns(array('C', 'C', 'C', 'L', 'L'));

    if (!empty($data)) {

      foreach ($data as $key => $datas) {

        $tmp = $datas['CustomerLog'];

        $pdf->RowLegalP(array(

          $key + 1,

          $tmp['modified'] != null ? fdate($tmp['created'], 'm/d/Y h:i:s') : fdate($tmp['modified'], 'm/d/Y h:i A'),

          $tmp['department'],

          $tmp['name'],

          $tmp['concern'],

        ));
      }
    } else {

      $pdf->Cell(195, 5, 'No data available.', 1, 1, 'C');
    }

    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(23, 5, 'Prepared By:', 0, 0, 'L');
    $pdf->Cell(165, 5, $full_name, 0, 0, 'L');

    $pdf->output();
    exit();
  }

  public function dailyCollection()
  {
    $defDate = date('Y-m-d');
    $conditions['date'] = "Collection.date = '$defDate' AND";
    $date = "Collection.date = '$defDate' AND";

    $nameOfDay = date('l', strtotime($defDate));
    $myDate = $nameOfDay . ', ' . date('F d, Y');
    $date_pure = date('F d, Y');
    // date
    if (isset($this->request->query['date'])) {
      $date = $this->request->query['date'];
      $nameOfDay = date('l', strtotime($date));
      $myDate = $nameOfDay . ', ' . fdate($date, 'F d, Y');
      $date_pure = fdate($date, 'F d, Y');

      $conditions['date'] = "Collection.date = '$date' AND";
      $date = "Collection.date = '$date' AND";
    }

    $this->loadModel('Report');
    $tmpData = $this->Report->query($this->Report->getAll($conditions));

    $data = array();



    if (!empty($tmpData)) {
      foreach ($tmpData as $key => $value) {
        $collection_id = $value['Collection']['id'];

        $sub = $this->CollectionSub->query("

          SELECT 

            Account.name,

            CollectionSub.amount

          FROM 

            collection_subs as CollectionSub LEFT JOIN 

            accounts as Account ON Account.id = CollectionSub.account_id

          WHERE 

            CollectionSub.collection_id = $collection_id AND 

            CollectionSub.visible = true AND 

            Account.visible = true

        ");
        $data[] = array(
          'id'     => $value['Collection']['id'],
          'payor'  => $value['Collection']['name'],
          'amount' => $value['Collection']['amount'],
          'or'     => $value['Collection']['code'],
          'sub' => $sub
        );
      }
    }

    $total = $this->Report->query("
      SELECT
        IFNULL(SUM(IFNULL(CollectionSub.amount,0)),0)  as total
      FROM
        collections as Collection LEFT JOIN

        collection_subs as CollectionSub ON Collection.id = CollectionSub.collection_id

      WHERE

        $date

        CollectionSub.visible = true
    ");

    $this->UserLog->addLogs('Daily Collection Report', 'Print ');
    $response = array(
      'data'           => @$data,
      'total'          => @$total[0][0]['total'],
      'myDate'         => $myDate,
      'date_pure'      => $date_pure
    );
    $user = $this->User->findById($this->Session->read('Auth.User.id'));
    $userName = $user['User']['first_name'] . ' ' . $user['User']['last_name'];
    // $this->set(compact('response','userName'));

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10, 10, 10);
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "legal", 0);
    $pdf->footerBool = true;
    $pdf->footerSystem = true;
    $pdf->SetFont("Times", 'B', 11);
    $pdf->Cell(0, 10, 'REPORT OF DAILY COLLECTION', 'LTR', 0, 'C');
    $pdf->Ln(7);
    $pdf->SetFont("Times", 'B', 9);
    $pdf->Cell(0, 5, ' BPLO - Porac Pampanga', 'LR', 0, 'C');
    $pdf->Ln(2);
    $pdf->SetFont("Times", 'BU', 7);
    $pdf->Cell(0, 10, $myDate, 'LBR', 0, 'C');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 8);
    $pdf->Cell(32, 5, 'A. COLLECTION ', 'LTR', 0, 'L');
    $pdf->Cell(53, 15, 'PAYOR', 1, 0, 'C');
    $pdf->Cell(85, 15, 'PARTICULARS', 1, 0, 'C');
    $pdf->Cell(26, 15, 'AMOUNT', 1, 0, 'C');
    $pdf->Ln(5);
    $pdf->Cell(32, 5, 'Official Receipt No.', 'LR', 0, 'L');
    $pdf->Ln(5);
    $pdf->Cell(32, 5, '(From to)', 'LBR', 0, 'L');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 7);
    $pdf->SetWidths(array(32, 53, 85, 26));
    $pdf->SetAligns(array('C', 'L', 'L', 'R'));

    $total = 0;

    if (!empty($tmpData)) {

      foreach ($tmpData as $key => $value) {

        $collection_id = $value['Collection']['id'];

        $sub = $this->CollectionSub->query("

          SELECT 

            Account.name,

            CollectionSub.amount

          FROM 

            collection_subs as CollectionSub LEFT JOIN 

            accounts as Account ON Account.id = CollectionSub.account_id

          WHERE 

            CollectionSub.collection_id = $collection_id AND 

            CollectionSub.visible = true AND 

            Account.visible = true

        ");

        $particulars = '';

        $amount = '';

        if (!empty($sub)) {

          foreach ($sub as $key => $data) {

            $total += $data['CollectionSub']['amount'];

            $particulars .= $data['Account']['name'] . "\n";

            $amount .= fnumber($data['CollectionSub']['amount'], 2) . "\n";
          }
        }

        $pdf->RowLegalP(array(

          $value['Collection']['code'],

          strtoupper(@$value['Collection']['name'] . @$value[0]['full_name']),

          $particulars,

          $amount

        ));
      }

      $pdf->SetFont("Times", 'B', 7);
      $pdf->Cell(170, 5, 'Total', 1, 0, 'R');
      $pdf->Cell(26, 5, fnumber($total, 2), 1, 0, 'R');
      $pdf->Rect(10, $pdf->GetY() + 5, 85, 33);
      $pdf->Rect(95, $pdf->GetY() + 5, 111, 33);
      $pdf->Ln();
      $pdf->Cell(85, 5, 'PREPARED BY', 0, 0, 'L');
      $pdf->Cell(175, 5, 'CERTIFICATION', 0, 0, 'L');
      $pdf->Ln();
      $pdf->Cell(85, 5, '', 0, 0, 'L');
      $pdf->Cell(175, 5, 'I hereby certify that the foregoing report if collections and deposits', 0, 0, 'L');
      $pdf->Ln(3);
      $pdf->Cell(85, 5, '', 0, 0, 'L');
      $pdf->Cell(175, 5, 'and accountability for accountable form is true and correct.', 0, 0, 'L');
      $pdf->Ln();
      $pdf->Cell(101, 5, '', 0, 0, 'L');
      $pdf->Cell(50, 5, 'P                    ' . fnumber($total, 2), 0, 0, 'R');
      $pdf->Line(140, $pdf->GetY() + 5, 160, $pdf->GetY() + 5);
      $pdf->Ln();
      $pdf->Cell(115, 5, '', 0, 0, 'L');
      $pdf->Cell(50, 5, 'Amount', 0, 0, 'C');
      $pdf->Ln(8);
      $pdf->Cell(40, 5, strtoupper($full_name), 0, 0, 'L');
      $pdf->SetFont("Times", 'BU', 7);
      $pdf->Cell(35, 5, $date_pure, 0, 0, 'C');
      $pdf->SetFont("Times", 'B', 7);
      $pdf->Cell(10, 5, '', 0, 0, 'L');
      $pdf->Cell(35, 5, 'LRCO I', 0, 0, 'L');
      $pdf->SetFont("Times", 'BU', 7);
      $pdf->Cell(35, 5, $date_pure, 0, 0, 'C');
      $pdf->Ln(3);
      $pdf->SetFont("Times", 'B', 7);
      $pdf->Cell(40, 5, 'Name and Signature', 0, 0, 'L');
      $pdf->Cell(35, 5, 'Date', 0, 0, 'C');
      $pdf->Cell(45, 5, '', 0, 0, 'L');
      $pdf->Cell(35, 5, 'Date', 0, 0, 'C');
    } else {

      $pdf->Cell(196, 5, 'No data available.', 1, 1, 'C');
    }

    $pdf->output();
    exit();
  }

  public function comparative()
  {

    $prev_year = date("Y", strtotime("-1 year"));

    $yearfilter = date('Y');

    if (isset($this->request->query['yearfilter'])) {

      $yearfilter = $this->request->query['yearfilter'];

      $prev_year = $yearfilter - 1;
    }
    $months = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');

    $data = array();

    $firstTotal = 0;
    $secondTotal = 0;
    $thirdTotal = 0;
    $forthTotal = 0;
    $fifthTotal = 0;
    $sixthTotal = 0;
    $seventhTotal = 0;
    $eightTotal = 0;
    $nineTotal = 0;
    $tenTotal = 0;

    $first = 0;
    $second = 0;
    $third = 0;
    $forth = 0;
    $fifth = 0;
    $sixth = 0;
    $seventh = 0;
    $eight = 0;
    $nine = 0;
    $ten = 0;
    foreach ($months as $key => $value) {

      $i = $key + 1;

      if ($i + 1 < 10) {

        $startDateCurrent = $yearfilter . '-0' . $i . '-01';

        $endDateCurrent = $yearfilter . '-0' . $i . '-31';

        $startDateLast = $prev_year . '-0' . $i . '-01';

        $endDateLast = $prev_year . '-0' . $i . '-31';
      } else {

        $startDateCurrent = $yearfilter . '-' . $i . '-01';

        $endDateCurrent = $yearfilter . '-' . $i . '-31';

        $startDateLast = $prev_year . '-' . $i . '-01';

        $endDateLast = $prev_year . '-' . $i . '-31';
      }

      $condition_date = '';
      $condition_dates = '';

      $condition_date = "AND Collection.date >= '$startDateCurrent' AND Collection.date <= '$endDateCurrent'";

      $condition_dates = "AND Collection.date >= '$startDateLast' AND Collection.date <= '$endDateLast'";

      $fees = $this->Collection->query("

        SELECT 

          IFNULL(SUM(IF(CollectionSub.account_id = 1, CollectionSub.amount, 0)),0) as totalTax,

          IFNULL(SUM(IF(CollectionSub.account_id = 2, CollectionSub.amount, 0)),0) as totalMfee,

          IFNULL(SUM(IF(CollectionSub.account_id = 5, CollectionSub.amount, 0)),0) as totalOccupation,

          IFNULL(SUM(IF(CollectionSub.account_id = 10, CollectionSub.amount, 0)),0) as totalWeight,

          IFNULL(SUM(IF(CollectionSub.account_id = 4, CollectionSub.amount, 0)),0) as totalHealth,

          IFNULL(SUM(IF(CollectionSub.account_id = 6, CollectionSub.amount, 0)),0) as totalZoning,

          IFNULL(SUM(IF(CollectionSub.account_id = 8, CollectionSub.amount, 0)),0) as totalGarbage,

          IFNULL(SUM(IF(CollectionSub.account_id = 14, CollectionSub.amount, 0)),0) as totalPen,

          IFNULL(SUM(IF(CollectionSub.account_id NOT IN (1,2,5,10,4,6,8,14), CollectionSub.amount, 0)),0) as totalOther

        FROM

          collections as Collection LEFT JOIN

          collection_subs as CollectionSub ON Collection.id = CollectionSub.collection_id

        WHERE  

          CollectionSub.visible = true $condition_date AND

          Collection.visible = true 

      ");

      $fees_last = $this->Collection->query("

        SELECT 

          IFNULL(SUM(IF(CollectionSub.account_id = 1, CollectionSub.amount, 0)),0) as totalTax,

          IFNULL(SUM(IF(CollectionSub.account_id = 2, CollectionSub.amount, 0)),0) as totalMfee,

          IFNULL(SUM(IF(CollectionSub.account_id = 5, CollectionSub.amount, 0)),0) as totalOccupation,

          IFNULL(SUM(IF(CollectionSub.account_id = 10, CollectionSub.amount, 0)),0) as totalWeight,

          IFNULL(SUM(IF(CollectionSub.account_id = 4, CollectionSub.amount, 0)),0) as totalHealth,

          IFNULL(SUM(IF(CollectionSub.account_id = 6, CollectionSub.amount, 0)),0) as totalZoning,

          IFNULL(SUM(IF(CollectionSub.account_id = 8, CollectionSub.amount, 0)),0) as totalGarbage,

          IFNULL(SUM(IF(CollectionSub.account_id = 14, CollectionSub.amount, 0)),0) as totalPen,

          IFNULL(SUM(IF(CollectionSub.account_id NOT IN (1,2,5,10,4,6,8,14), CollectionSub.amount, 0)),0) as totalOther

        FROM

          collections as Collection LEFT JOIN

          collection_subs as CollectionSub ON Collection.id = CollectionSub.collection_id

        WHERE  

          CollectionSub.visible = true $condition_dates AND

          Collection.visible = true 

      ");

      $firstTotal += (float)($fees[0][0]['totalTax']);
      $secondTotal += (float)($fees[0][0]['totalMfee']);
      $thirdTotal += (float)($fees[0][0]['totalOccupation']);
      $forthTotal += (float)($fees[0][0]['totalWeight']);
      $fifthTotal += (float)($fees[0][0]['totalHealth']);
      $sixthTotal += (float)($fees[0][0]['totalZoning']);
      $seventhTotal += (float)($fees[0][0]['totalGarbage']);
      $eightTotal += (float)($fees[0][0]['totalPen']);
      $nineTotal += (float)($fees[0][0]['totalOther']);
      $tenTotal += (float)(@$fees[0][0]['totalTax']) + (float)(@$fees[0][0]['totalMfee']) + (float)(@$fees[0][0]['totalOccupation']) + (float)(@$fees[0][0]['totalWeight']) + (float)(@$fees[0][0]['totalHealth']) + (float)(@$fees[0][0]['totalZoning']) + (float)(@$fees[0][0]['totalGarbage']) + (float)(@$fees[0][0]['totalPen']) + (float)(@$fees[0][0]['totalOther']);

      $first += (float)($fees_last[0][0]['totalTax']);
      $second += (float)($fees_last[0][0]['totalMfee']);
      $third += (float)($fees_last[0][0]['totalOccupation']);
      $forth += (float)($fees_last[0][0]['totalWeight']);
      $fifth += (float)($fees_last[0][0]['totalHealth']);
      $sixth += (float)($fees_last[0][0]['totalZoning']);
      $seventh += (float)($fees_last[0][0]['totalGarbage']);
      $eight += (float)($fees_last[0][0]['totalPen']);
      $nine += (float)($fees_last[0][0]['totalOther']);
      $ten += (float)(@$fees_last[0][0]['totalTax']) + (float)(@$fees_last[0][0]['totalMfee']) + (float)(@$fees_last[0][0]['totalOccupation']) + (float)(@$fees_last[0][0]['totalWeight']) + (float)(@$fees_last[0][0]['totalHealth']) + (float)(@$fees_last[0][0]['totalZoning']) + (float)(@$fees_last[0][0]['totalGarbage']) + (float)(@$fees_last[0][0]['totalPen']) + (float)(@$fees_last[0][0]['totalOther']);



      $data[] = array(
        'month'            => $value,
        'totalTax'         => @$fees[0][0]['totalTax'],
        'totalMfee'        => @$fees[0][0]['totalMfee'],
        'totalOccupation'  => @$fees[0][0]['totalOccupation'],
        'totalWeight'      => @$fees[0][0]['totalWeight'],
        'totalParking'     => @$fees[0][0]['totalHealth'],
        'totalZoning'      => @$fees[0][0]['totalZoning'],
        'totalGarbage'     => @$fees[0][0]['totalGarbage'],
        'totalPen'         => @$fees[0][0]['totalPen'],
        'totalOther'       => @$fees[0][0]['totalOther'],
        'total'            => (float)(@$fees[0][0]['totalTax']) + (float)(@$fees[0][0]['totalMfee']) + (float)(@$fees[0][0]['totalOccupation']) + (float)(@$fees[0][0]['totalWeight']) + (float)(@$fees[0][0]['totalHealth']) + (float)(@$fees[0][0]['totalZoning']) + (float)(@$fees[0][0]['totalGarbage']) + (float)(@$fees[0][0]['totalPen']) + (float)(@$fees[0][0]['totalOther'])
      );
    }

    $this->UserLog->addLogs('Comparative Report', 'Print ');

    $response = array(
      'response'       => true,
      'data'           => @$data,
      'prev_year'      => $prev_year,
      'total'          => array(
        'firstTotal' => $firstTotal,
        'secondTotal' => $secondTotal,
        'thirdTotal' => $thirdTotal,
        'forthTotal' => $forthTotal,
        'fifthTotal' => $fifthTotal,
        'sixthTotal' => $sixthTotal,
        'seventhTotal' => $seventhTotal,
        'eightTotal' => $eightTotal,
        'nineTotal' => $nineTotal,
        'tenTotal' => $tenTotal,
      ),
      'total_last'          => array(
        'first' => $first,
        'second' => $second,
        'third' => $third,
        'forth' => $forth,
        'fifth' => $fifth,
        'sixth' => $sixth,
        'seventh' => $seventh,
        'eight' => $eight,
        'nine' => $nine,
        'ten' => $ten,
      ),
      'message'        => 'Getting data successful.',
    );
    // $this->set(compact('response'));

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10, 5, 10);
    $pdf->AddPage("L", "legal", 0);
    $pdf->SetAutoPageBreak(false);
    $pdf->AliasNbPages();
    $pdf->footerBool = true;
    $pdf->footerSystem = true;
    $pdf->Image($this->serverUrl() . '/assets/img/porac.png', 120, 7, 22, 20);
    $pdf->SetFont("Times", '', 11);
    $pdf->Cell(0, 5, 'Republic of the Philippines', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Province of Pampanga', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Municipality of Porac', 0, 0, 'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(315, 5, 'Electronic Treasury System', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date('F d, Y'), 0, 0, 'R');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(315, 5, 'Porac, Pampanga', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date("h:i:s A"), 0, 0, 'R');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 12);
    $pdf->Cell(0, 5, 'COMPARATIVE INCOME FROM BUSINESS', 0, 1, 'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 9);
    $pdf->Cell(350, 8, $prev_year, 1, 0, 'C');
    $pdf->Ln(8);
    $pdf->Cell(30, 16, 'MONTH', 1, 0, 'C');
    $pdf->Cell(30, 8, $first > 0 ? fnumber($first, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(35, 8, $second > 0 ? fnumber($second, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $third > 0 ? fnumber($third, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $forth > 0 ? fnumber($forth, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(35, 8, $fifth > 0 ? fnumber($fifth, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $sixth > 0 ? fnumber($sixth, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $seventh > 0 ? fnumber($seventh, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $eight > 0 ? fnumber($eight, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $nine > 0 ? fnumber($nine, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(40, 8, $ten > 0 ? fnumber($ten, 2) : '0.00', 1, 0, 'R');
    $pdf->Ln(8);
    $pdf->Cell(30, 8, '', 0, 0, 'C');
    $pdf->Cell(30, 8, 'BUSINESS TAX', 1, 0, 'C');
    $pdf->Cell(35, 4, "MAYOR'S", 'LTR', 0, 'C');
    $pdf->Cell(30, 4, 'OCCUPATION', 'LTR', 0, 'C');
    $pdf->Cell(30, 4, 'WEIGHT &', 'LTR', 0, 'C');
    $pdf->Cell(35, 4, 'HEALTH PERMIT', 'LTR', 0, 'C');
    $pdf->Cell(30, 4, 'ZONING/', 'LTR', 0, 'C');
    $pdf->Cell(30, 8, 'GARBAGE FEE', 1, 0, 'C');
    $pdf->Cell(30, 4, 'FINES &', 'LTR', 0, 'C');
    $pdf->Cell(30, 8, 'OTHER FEES', 1, 0, 'C');
    $pdf->Cell(40, 8, 'TOTAL', 1, 0, 'C');
    $pdf->Ln(4);
    $pdf->Cell(60, 4, '', 0, 0, 'C');
    $pdf->Cell(35, 4, 'PERMIT', 'LBR', 0, 'C');
    $pdf->Cell(30, 4, 'FEE', 'LBR', 0, 'C');
    $pdf->Cell(30, 4, 'MEASURE', 'LBR', 0, 'C');
    $pdf->Cell(35, 4, 'FEE', 'LBR', 0, 'C');
    $pdf->Cell(30, 4, 'LOCATION', 'LBR', 0, 'C');
    $pdf->Cell(30, 4, '', 0, 0, 'C');
    $pdf->Cell(30, 4, 'PENALTIES', 'LBR', 0, 'C');

    $pdf->Ln(4);
    if (!empty($data)) {
      foreach ($data as $datas) {
        $pdf->SetFont("Times", 'B', 8);
        $pdf->Cell(30, 8, $datas['month'], 1, 0, 'C');
        $pdf->SetFont("Times", '', 8);
        $pdf->Cell(30, 8, $datas['totalTax'] > 0 ? fnumber($datas['totalTax'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(35, 8, $datas['totalMfee'] > 0 ? fnumber($datas['totalMfee'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(30, 8, $datas['totalOccupation'] > 0 ? fnumber($datas['totalOccupation'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(30, 8, $datas['totalWeight'] > 0 ? fnumber($datas['totalWeight'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(35, 8, $datas['totalParking'] > 0 ? fnumber($datas['totalParking'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(30, 8, $datas['totalZoning'] > 0 ? fnumber($datas['totalZoning'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(30, 8, $datas['totalGarbage'] > 0 ? fnumber($datas['totalGarbage'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(30, 8, $datas['totalPen'] > 0 ? fnumber($datas['totalPen'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(30, 8, $datas['totalOther'] > 0 ? fnumber($datas['totalOther'], 2) : '0.00', 1, 0, 'R');
        $pdf->Cell(40, 8, $datas['total'] > 0 ? fnumber($datas['total'], 2) : '0.00', 1, 1, 'R');
      }
    }

    $pdf->SetFont("Times", 'B', 8);
    $pdf->Cell(30, 8, 'Total', 1, 0, 'C');
    $pdf->Cell(30, 8, $firstTotal > 0 ? fnumber($firstTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(35, 8, $secondTotal > 0 ? fnumber($secondTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $thirdTotal > 0 ? fnumber($thirdTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $forthTotal > 0 ? fnumber($forthTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(35, 8, $fifthTotal > 0 ? fnumber($fifthTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $sixthTotal > 0 ? fnumber($sixthTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $seventhTotal > 0 ? fnumber($seventhTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $eightTotal > 0 ? fnumber($eightTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(30, 8, $nineTotal > 0 ? fnumber($nineTotal, 2) : '0.00', 1, 0, 'R');
    $pdf->Cell(40, 8, $tenTotal > 0 ? fnumber($tenTotal, 2) : '0.00', 1, 0, 'R');

    $pdf->Ln(13);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(23, 5, 'Prepared By:', 0, 0, 'L');
    $pdf->Cell(165, 5, $full_name, 0, 0, 'L');

    $pdf->output();
    exit();
  }
  public function export_comparative()
  {

    $prev_year = date("Y", strtotime("-1 year"));

    $yearfilter = date('Y');

    if (isset($this->request->query['yearfilter'])) {

      $yearfilter = $this->request->query['yearfilter'];

      $prev_year = $yearfilter - 1;
    }

    $months = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');

    $data = array();

    $firstTotal = 0;
    $secondTotal = 0;
    $thirdTotal = 0;
    $forthTotal = 0;
    $fifthTotal = 0;
    $sixthTotal = 0;
    $seventhTotal = 0;
    $eightTotal = 0;
    $nineTotal = 0;
    $tenTotal = 0;

    $first = 0;
    $second = 0;
    $third = 0;
    $forth = 0;
    $fifth = 0;
    $sixth = 0;
    $seventh = 0;
    $eight = 0;
    $nine = 0;
    $ten = 0;
    foreach ($months as $key => $value) {

      $i = $key + 1;

      if ($i + 1 < 10) {

        $startDateCurrent = $yearfilter . '-0' . $i . '-01';

        $endDateCurrent = $yearfilter . '-0' . $i . '-31';

        $startDateLast = $prev_year . '-0' . $i . '-01';

        $endDateLast = $prev_year . '-0' . $i . '-31';
      } else {

        $startDateCurrent = $yearfilter . '-' . $i . '-01';

        $endDateCurrent = $yearfilter . '-' . $i . '-31';

        $startDateLast = $prev_year . '-' . $i . '-01';

        $endDateLast = $prev_year . '-' . $i . '-31';
      }

      $condition_date = '';
      $condition_dates = '';

      $condition_date = "AND Collection.date >= '$startDateCurrent' AND Collection.date <= '$endDateCurrent'";

      $condition_dates = "AND Collection.date >= '$startDateLast' AND Collection.date <= '$endDateLast'";


      $fees = $this->Collection->query("

        SELECT 

          IFNULL(SUM(IF(CollectionSub.account_id = 1, CollectionSub.amount, 0)),0) as totalTax,

          IFNULL(SUM(IF(CollectionSub.account_id = 2, CollectionSub.amount, 0)),0) as totalMfee,

          IFNULL(SUM(IF(CollectionSub.account_id = 5, CollectionSub.amount, 0)),0) as totalOccupation,

          IFNULL(SUM(IF(CollectionSub.account_id = 10, CollectionSub.amount, 0)),0) as totalWeight,

          IFNULL(SUM(IF(CollectionSub.account_id = 4, CollectionSub.amount, 0)),0) as totalHealth,

          IFNULL(SUM(IF(CollectionSub.account_id = 6, CollectionSub.amount, 0)),0) as totalZoning,

          IFNULL(SUM(IF(CollectionSub.account_id = 8, CollectionSub.amount, 0)),0) as totalGarbage,

          IFNULL(SUM(IF(CollectionSub.account_id = 14, CollectionSub.amount, 0)),0) as totalPen,

          IFNULL(SUM(IF(CollectionSub.account_id NOT IN (1,2,5,10,4,6,8,14), CollectionSub.amount, 0)),0) as totalOther

        FROM

          collections as Collection LEFT JOIN

          collection_subs as CollectionSub ON Collection.id = CollectionSub.collection_id

        WHERE  

          CollectionSub.visible = true $condition_date AND

          Collection.visible = true 

      ");

      $fees_last = $this->Collection->query("

        SELECT 

          IFNULL(SUM(IF(CollectionSub.account_id = 1, CollectionSub.amount, 0)),0) as totalTax,

          IFNULL(SUM(IF(CollectionSub.account_id = 2, CollectionSub.amount, 0)),0) as totalMfee,

          IFNULL(SUM(IF(CollectionSub.account_id = 5, CollectionSub.amount, 0)),0) as totalOccupation,

          IFNULL(SUM(IF(CollectionSub.account_id = 10, CollectionSub.amount, 0)),0) as totalWeight,

          IFNULL(SUM(IF(CollectionSub.account_id = 4, CollectionSub.amount, 0)),0) as totalHealth,

          IFNULL(SUM(IF(CollectionSub.account_id = 6, CollectionSub.amount, 0)),0) as totalZoning,

          IFNULL(SUM(IF(CollectionSub.account_id = 8, CollectionSub.amount, 0)),0) as totalGarbage,

          IFNULL(SUM(IF(CollectionSub.account_id = 14, CollectionSub.amount, 0)),0) as totalPen,

          IFNULL(SUM(IF(CollectionSub.account_id NOT IN (1,2,5,10,4,6,8,14), CollectionSub.amount, 0)),0) as totalOther

        FROM

          collections as Collection LEFT JOIN

          collection_subs as CollectionSub ON Collection.id = CollectionSub.collection_id

        WHERE  

          CollectionSub.visible = true $condition_dates AND

          Collection.visible = true 

      ");

      $firstTotal += (float)($fees[0][0]['totalTax']);
      $secondTotal += (float)($fees[0][0]['totalMfee']);
      $thirdTotal += (float)($fees[0][0]['totalOccupation']);
      $forthTotal += (float)($fees[0][0]['totalWeight']);
      $fifthTotal += (float)($fees[0][0]['totalHealth']);
      $sixthTotal += (float)($fees[0][0]['totalZoning']);
      $seventhTotal += (float)($fees[0][0]['totalGarbage']);
      $eightTotal += (float)($fees[0][0]['totalPen']);
      $nineTotal += (float)($fees[0][0]['totalOther']);
      $tenTotal += (float)(@$fees[0][0]['totalTax']) + (float)(@$fees[0][0]['totalMfee']) + (float)(@$fees[0][0]['totalOccupation']) + (float)(@$fees[0][0]['totalWeight']) + (float)(@$fees[0][0]['totalHealth']) + (float)(@$fees[0][0]['totalZoning']) + (float)(@$fees[0][0]['totalGarbage']) + (float)(@$fees[0][0]['totalPen']) + (float)(@$fees[0][0]['totalOther']);

      $first += (float)($fees_last[0][0]['totalTax']);
      $second += (float)($fees_last[0][0]['totalMfee']);
      $third += (float)($fees_last[0][0]['totalOccupation']);
      $forth += (float)($fees_last[0][0]['totalWeight']);
      $fifth += (float)($fees_last[0][0]['totalHealth']);
      $sixth += (float)($fees_last[0][0]['totalZoning']);
      $seventh += (float)($fees_last[0][0]['totalGarbage']);
      $eight += (float)($fees_last[0][0]['totalPen']);
      $nine += (float)($fees_last[0][0]['totalOther']);
      $ten += (float)(@$fees_last[0][0]['totalTax']) + (float)(@$fees_last[0][0]['totalMfee']) + (float)(@$fees_last[0][0]['totalOccupation']) + (float)(@$fees_last[0][0]['totalWeight']) + (float)(@$fees_last[0][0]['totalHealth']) + (float)(@$fees_last[0][0]['totalZoning']) + (float)(@$fees_last[0][0]['totalGarbage']) + (float)(@$fees_last[0][0]['totalPen']) + (float)(@$fees_last[0][0]['totalOther']);



      $data[] = array(
        'month'            => $value,
        'totalTax'         => @$fees[0][0]['totalTax'],
        'totalMfee'        => @$fees[0][0]['totalMfee'],
        'totalOccupation'  => @$fees[0][0]['totalOccupation'],
        'totalWeight'      => @$fees[0][0]['totalWeight'],
        'totalParking'     => @$fees[0][0]['totalHealth'],
        'totalZoning'      => @$fees[0][0]['totalZoning'],
        'totalGarbage'     => @$fees[0][0]['totalGarbage'],
        'totalPen'         => @$fees[0][0]['totalPen'],
        'totalOther'       => @$fees[0][0]['totalOther'],
        'total'            => (float)(@$fees[0][0]['totalTax']) + (float)(@$fees[0][0]['totalMfee']) + (float)(@$fees[0][0]['totalOccupation']) + (float)(@$fees[0][0]['totalWeight']) + (float)(@$fees[0][0]['totalHealth']) + (float)(@$fees[0][0]['totalZoning']) + (float)(@$fees[0][0]['totalGarbage']) + (float)(@$fees[0][0]['totalPen']) + (float)(@$fees[0][0]['totalOther'])
      );
    }
    $response = array(
      'response'       => true,
      'data'           => @$data,
      'prev_year'      => $prev_year,
      'total'          => array(
        'firstTotal' => $firstTotal,
        'secondTotal' => $secondTotal,
        'thirdTotal' => $thirdTotal,
        'forthTotal' => $forthTotal,
        'fifthTotal' => $fifthTotal,
        'sixthTotal' => $sixthTotal,
        'seventhTotal' => $seventhTotal,
        'eightTotal' => $eightTotal,
        'nineTotal' => $nineTotal,
        'tenTotal' => $tenTotal,
      ),
      'total_last'          => array(
        'first' => $first,
        'second' => $second,
        'third' => $third,
        'forth' => $forth,
        'fifth' => $fifth,
        'sixth' => $sixth,
        'seventh' => $seventh,
        'eight' => $eight,
        'nine' => $nine,
        'ten' => $ten,
      ),
      'message'        => 'Getting data successful.',
    );
    $this->set(compact('response'));
  }
  public function collection_report()
  {

    $conditions = array();

    $conditions['date'] = '';
    // date range search conditions
    if (isset($this->request->query['dateFrom']) && ($this->request->query['dateTo'])) {
      $dateFrom = $this->request->query['dateFrom'];
      $dateTo   = $this->request->query['dateTo'];
      $conditions['date'] = "AND Collection.date >= '$dateFrom' AND Collection.date <= '$dateTo'";
    }

    $this->loadModel('Report');

    $tmp = $this->Report->query($this->Report->getAllCollection($conditions));

    $total = 0;

    $total = $this->Report->getTotal($conditions);
    $allData = array();


    $this->UserLog->addLogs('Collection Report', 'Print ');
    // $this->set(compact('allData','total'));

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10, 10, 10);
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "legal", 0);
    $pdf->footerBool = true;
    $pdf->footerSystem = true;
    $pdf->Image($this->serverUrl() . '/assets/img/porac.png', 52, 7, 21, 20);
    $pdf->SetFont("Times", '', 11);
    $pdf->Cell(0, 5, 'Republic of the Philippines', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Province of Pampanga', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Municipality of Porac', 0, 0, 'C');
    $pdf->Ln(15);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Electronic Treasury System', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date('F d, Y'), 0, 0, 'R');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Porac, Pampanga', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date("h:i:s A"), 0, 0, 'R');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(0, 5, "COLLECTION REPORT", 0, 0, 'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 8);
    $pdf->SetFillColor(217, 237, 247);
    $pdf->Cell(10, 5, '#', 1, 0, 'C', 1);
    $pdf->Cell(90, 5, 'PAYOR', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'DATE', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'CODE', 1, 0, 'C', 1);
    $pdf->Cell(35, 5, 'AMOUNT', 1, 0, 'C', 1);
    $pdf->Ln();
    $pdf->SetFont("Times", '', 8);
    $pdf->SetWidths(array(10, 90, 30, 30, 35));
    $pdf->SetAligns(array('C', 'L', 'C', 'C', 'R'));

    if (!empty($tmp)) {

      foreach ($tmp as $key => $value) {

        $pdf->RowLegalP(array(

          $key + 1,

          strtoupper($value['Collection']['name']),

          strtoupper(fdate($value['Collection']['date'], 'F d, Y')),

          $value['Collection']['code'],

          fnumber($value['CollectionSub']['total'], 2),

        ));
      }

      $pdf->SetFont("Times", 'B', 8);
      $pdf->Cell(160, 5, 'TOTAL', 1, 0, 'L');
      $pdf->Cell(35, 5, fnumber($total, 2), 1, 0, 'R');
    } else {

      $pdf->Cell(195, 5, 'No data available.', 1, 1, 'C');
    }

    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(23, 5, 'Prepared By:', 0, 0, 'L');
    $pdf->Cell(165, 5, $full_name, 0, 0, 'L');

    $pdf->output();
    exit();
  }

  public function loyalty_requests()
  {

    $conditions = array();

    $conditions['date'] = '';
    // date range search conditions
    if (isset($this->request->query['dateFrom']) && ($this->request->query['dateTo'])) {
      $dateFrom = $this->request->query['dateFrom'];
      $dateTo   = $this->request->query['dateTo'];
      $conditions['date'] = "AND LoyaltyRequest.date >= '$dateFrom' AND LoyaltyRequest.date <= '$dateTo'";
    }

    // $this->loadModel('LoyaltyRequest');

    $tmp = $this->Report->query($this->Report->getAllLoyaltyRequest($conditions));

    $total = 0;

    $total = $this->Report->getTotal($conditions);
    $allData = array();


    $this->UserLog->addLogs('Loyalty Request Report', 'Print ');
    // $this->set(compact('allData','total'));

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10, 10, 10);
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "legal", 0);
    $pdf->footerBool = true;
    $pdf->footerSystem = true;
    $pdf->Image($this->serverUrl() . '/assets/img/porac.png', 52, 7, 21, 20);
    $pdf->SetFont("Times", '', 11);
    $pdf->Cell(0, 5, 'Republic of the Philippines', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Province of Pampanga', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Municipality of Porac', 0, 0, 'C');
    $pdf->Ln(15);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Electronic Treasury System', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date('F d, Y'), 0, 0, 'R');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Porac, Pampanga', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date("h:i:s A"), 0, 0, 'R');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(0, 5, "LOYALTY REQUEST REPORT", 0, 0, 'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 8);
    $pdf->SetFillColor(217, 237, 247);
    $pdf->Cell(10, 5, '#', 1, 0, 'C', 1);
    $pdf->Cell(90, 5, 'REF NO. ', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'EMPLOYEE NUMBER', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, ' EMPLOYEE NAME ', 1, 0, 'C', 1);
    $pdf->Cell(35, 5, 'OFFICE', 1, 0, 'C', 1);
    $pdf->Cell(35, 5, 'POSITION', 1, 0, 'C', 1);
    $pdf->Cell(35, 5, 'DATE FILED', 1, 0, 'C', 1);
    $pdf->Cell(35, 5, 'STATUS', 1, 0, 'C', 1);
    $pdf->Ln();
    $pdf->SetFont("Times", '', 8);
    $pdf->SetWidths(array(10, 90, 30, 30, 35));
    $pdf->SetAligns(array('C', 'L', 'C', 'C', 'R'));

    if (!empty($tmp)) {

      foreach ($tmp as $key => $value) {

        $pdf->RowLegalP(array(

          $key + 1,

          strtoupper($value['LoyaltyRequest']['name']),

          strtoupper(fdate($value['LoyaltyRequest']['date'], 'F d, Y')),

          $value['LoyaltyRequest']['code'],


        ));
      }

      $pdf->SetFont("Times", 'B', 8);
      $pdf->Cell(160, 5, 'TOTAL', 1, 0, 'L');
      $pdf->Cell(35, 5, fnumber($total, 2), 1, 0, 'R');
    } else {

      $pdf->Cell(195, 5, 'No data available.', 1, 1, 'C');
    }

    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(23, 5, 'Prepared By:', 0, 0, 'L');
    $pdf->Cell(165, 5, $full_name, 0, 0, 'L');

    $pdf->output();
    exit();
  }

  public function monthly_collection_report_receipt()
  {

    $conditions = array();

    $defDate = date('Y-m');

    $start = $defDate . '-01';

    $end = $defDate . '-31';

    $conditions['date'] = "AND DATE(Collection.date) >= '$start' AND DATE(Collection.date) <= '$end'";

    // date range search conditions
    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $myDate = strtoupper(date('F Y'));

      $conditions['date'] = "AND DATE(Collection.date) >= '$start' AND DATE(Collection.date) <= '$end'";
    }

    $this->loadModel('Report');

    $tmp = $this->Report->query($this->Report->getallMonthlyCollectionReport($conditions));

    $total = 0;

    $myDate = strtoupper(date('F Y'));

    $total = $this->Report->getTotal($conditions);

    $allData = array();


    $this->UserLog->addLogs('Collection Report', 'Print ');
    // $this->set(compact('allData','total'));

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();

    if (!empty($tmp)) {

      foreach ($tmp as $key => $value) {

        $entry = $this->Collection->find('first', array(

          'contain' => array(

            'CollectionSub' => array(

              'Account' => array('name', 'code'),

              'conditions' => array(

                'CollectionSub.visible' => true
              )
            ),

          ),

          'conditions' => array(

            'Collection.visible' => true,

            'Collection.id' => $value['Collection']['id']

          )

        ));

        $pdf->AddPage("P", array(110, 210), 0);
        $pdf->SetAutoPageBreak(false);
        $pdf->Ln(13);
        $pdf->SetFont("Times", 'B', 12);
        $pdf->Cell(0, 10, "PORAC, PAMPANGA", 0, 0, 'C');
        $pdf->Ln(18);
        $pdf->SetFont("Times", 'B', 10);
        $pdf->Cell(45, 5, "", 0, 0, 'R');
        $pdf->Cell(50, 5, @$entry['Collection']['code'], 0, 0, 'C');
        $pdf->Ln();
        $pdf->SetFont("Times", 'B', 14);
        $pdf->Cell(0, 14, fdate(@$entry['Collection']['date'], 'm-d-Y'), 0, 1, 'L');
        $pdf->Cell(0, 0, '', 0, 1, 'C');

        $pdf->Ln(4);
        $pdf->SetFont("Times", 'B', 15);
        $line = 0;
        $cellWidth = 70;
        $cellHeight = 5;
        $text = strtoupper($entry['Collection']['name']);
        if ($pdf->GetStringWidth($text) < $cellWidth) {
        } else {
          $textLength = strlen($text);
          $errMargin = 10;
          $startChar = 0;
          $maxChar = 0;
          $textArray = array();
          $tmpString = "";
          while ($startChar < $textLength) {
            while ($pdf->GetStringWidth($tmpString) < ($cellWidth - $errMargin) && ($startChar + $maxChar) < $textLength) {
              $maxChar++;
              $tmpString = substr($text, $startChar, $maxChar);
            }
            $startChar = $startChar + $maxChar;
            array_push($textArray, $tmpString);
            $maxChar = 0;
            $tmpString = '';
          }
          $line = count($textArray);
        }
        $xpos = $pdf->GetX();
        $ypos = $pdf->GetY();
        if (@$line == 6) {
          $pdf->SetFont("Times", 'B', 4);
        } elseif (@$line == 5) {
          $pdf->SetFont("Times", 'B', 6);
        } elseif (@$line == 4) {
          $pdf->SetFont("Times", 'B', 8);
        } elseif (@$line == 3) {
          $pdf->SetFont("Times", 'B', 10);
        } elseif (@$line == 2) {
          $pdf->SetFont("Times", 'B', 12);
        }
        $xpos = $pdf->GetX();
        $ypos = $pdf->GetY();
        $pdf->MultiCell($cellWidth, $cellHeight, $text, 0, 'L');

        $pdf->SetXY($xpos + $cellWidth, $ypos);

        $pdf->Cell(0, 8, '', 0, 1, 'R');
        $count = 55;
        foreach ($entry['CollectionSub'] as $sub) {
          $pdf->Ln();
          $pdf->SetFont("Times", 'I', 12);
          $line = 0;
          $cellWidth = 40;
          $cellHeight = 6;
          $text = strtoupper($sub['Account']['name'] . '' . ($sub['quantity'] == null ? '(1)' : '(' . $sub['quantity'] . ')'));
          if ($pdf->GetStringWidth($text) < $cellWidth) {
          } else {
            $textLength = strlen($text);
            $errMargin = 10;
            $startChar = 0;
            $maxChar = 0;
            $textArray = array();
            $tmpString = "";
            while ($startChar < $textLength) {
              while ($pdf->GetStringWidth($tmpString) < ($cellWidth - $errMargin) && ($startChar + $maxChar) < $textLength) {
                $maxChar++;
                $tmpString = substr($text, $startChar, $maxChar);
              }
              $startChar = $startChar + $maxChar;
              array_push($textArray, $tmpString);
              $maxChar = 0;
              $tmpString = '';
            }
            $line = count($textArray);
          }
          $xpos = $pdf->GetX();
          $ypos = $pdf->GetY();
          if (@$line == 6) {
            $pdf->SetFont("Times", 'I', 6);
          } elseif (@$line == 5) {
            $pdf->SetFont("Times", 'I', 6);
          } elseif (@$line == 4) {
            $pdf->SetFont("Times", 'I', 7);
          } elseif (@$line == 3) {
            $pdf->SetFont("Times", 'I', 8);
          }

          $pdf->Cell(45, 6, strtoupper($sub['Account']['name'] . '' . ($sub['quantity'] == null ? '(1)' : '(' . $sub['quantity'] . ')')), 0, 0, 'L');

          $pdf->SetFont("Times", 'I', 12);
          $pdf->Cell(45, 6, fnumber($sub['amount'], 2), 0, 0, 'R');
          $count = $count - 6;
        }

        $totalAmount = $this->Global->TotalArr($entry['CollectionSub'], 'amount');

        $pdf->Ln();
        $pdf->SetFont("Times", 'B', 15);
        $pdf->Cell(0, $count, '', 0, 1, 'R');
        $pdf->Cell(0, 8, fnumber($totalAmount), 0, 1, 'R');
        $pdf->SetFont("Times", 'I', 10);


        $cellWidth = 95;
        $cellHeight = 5;
        $text = $totalAmount > 0 ? strtoupper(numberTowords($totalAmount) . " ONLY") : 'ZERO PESOS ONLY';
        if ($pdf->GetStringWidth($text) < $cellWidth) {
        } else {
          $textLength = strlen($text);
          $errMargin = 10;
          $startChar = 0;
          $maxChar = 0;
          $textArray = array();
          $tmpString = "";
          while ($startChar < $textLength) {
            while ($pdf->GetStringWidth($tmpString) < ($cellWidth - $errMargin) && ($startChar + $maxChar) < $textLength) {
              $maxChar++;
              $tmpString = substr($text, $startChar, $maxChar);
            }
            $startChar = $startChar + $maxChar;
            array_push($textArray, $tmpString);
            $maxChar = 0;
            $tmpString = '';
          }
          $line = count($textArray);
        }
        $xpos = $pdf->GetX();
        $ypos = $pdf->GetY();

        $text = $totalAmount > 0 ? strtoupper(numberTowords($totalAmount) . " ONLY") : 'ZERO PESOS ONLY';
        // $nb=$pdf->WordWrap($text,100);
        // var_dump($line);
        if (@$line == 2) {
          $pdf->SetFont("Times", 'I', 8);
        } else if (@$line == 3) {
          $pdf->SetFont("Times", 'I', 6);
        }
        $pdf->Cell(35, 5, '', 0, 0, 'L');
        $pdf->Cell(95, 5, $pdf->Write(5, $text), 0, 0, 'L');

        $pdf->Ln(7);


        $cash = '';
        $check = '';
        $order = '';

        if ($entry['Collection']['payment_type'] == 'Check') {
          $check = 4;
        } else if ($entry['Collection']['payment_type'] == 'Money Order') {
          $order = 4;
        } else {
          $cash = 4;
        }

        $pdf->SetFont('ZapfDingbats', '', 'Arial');
        $pdf->Cell(0, 3, '', 0, 1, 'R');
        $pdf->Cell(2, 0, '', 0, 0, 'R');
        $pdf->Cell(5, 5, $cash, 0, 1);

        $pdf->SetFont('ZapfDingbats', '', 'Arial');
        $pdf->Cell(2, 0, '', 0, 0, 'R');
        $pdf->Cell(5, 5, $check, 0, 0);
        $pdf->Cell(27, 5, '', 0, 0, 'R');
        $pdf->SetFont("Times", 'I', 10);
        $pdf->Cell(18, 5, $entry['Collection']['drawee_bank'], 0, 0, 'C');
        $pdf->Cell(22, 5, $entry['Collection']['check_number'], 0, 0, 'C');
        $pdf->Cell(20, 5, $entry['Collection']['check_date'], 0, 1, 'C');


        $pdf->SetFont('ZapfDingbats', '', 'Arial');
        $pdf->Cell(2, 0, '', 0, 0, 'R');
        $pdf->Cell(5, 5, $order, 0, 0);
        $pdf->Cell(27, 5, '', 0, 0, 'R');
        +$pdf->SetFont("Times", 'I', 10);
        $pdf->Cell(18, 5, '', 0, 0, 'R');
        $pdf->Cell(22, 5, $entry['Collection']['order_number'], 0, 0, 'R');
        $pdf->Cell(20, 5, $entry['Collection']['order_date'], 0, 1, 'R');



        // $pdf->Ln();
        $pdf->SetFont("Times", 'B', 10);
        $pdf->Cell(0, 12, '', 0, 1, 'R');
        $cellWidth = 55;
        $cellHeight = 5;
        $text = strtoupper(@$userName);
        if ($pdf->GetStringWidth($text) < $cellWidth) {
        } else {
          $textLength = strlen($text);
          $errMargin = 10;
          $startChar = 0;
          $maxChar = 0;
          $textArray = array();
          $tmpString = "";
          while ($startChar < $textLength) {
            while ($pdf->GetStringWidth($tmpString) < ($cellWidth - $errMargin) && ($startChar + $maxChar) < $textLength) {
              $maxChar++;
              $tmpString = substr($text, $startChar, $maxChar);
            }
            $startChar = $startChar + $maxChar;
            array_push($textArray, $tmpString);
            $maxChar = 0;
            $tmpString = '';
          }
          $line = count($textArray);
        }
        $xpos = $pdf->GetX();
        $ypos = $pdf->GetY();
        $pdf->MultiCell($cellWidth, $cellHeight, $text, 0, 'L');

        $pdf->SetXY($xpos + $cellWidth, $ypos);

        $pdf->SetFont("Times", 'B', 10);
        $pdf->Cell(30, 6, "BERNADETTE C. DUYA", 0, 0, 'C');


        $pdf->Ln();
        $pdf->SetFont("Times", 'I', 11);
        $pdf->Cell(0, 0, 'Municipal Treasurer', 0, 1, 'R');
      }
    }

    $pdf->output();
    exit();
  }

  public function monthly_collection_report()
  {

    $defDate = date('Y-m');

    $start = $defDate . '-01';

    $end = $defDate . '-31';

    $conditions['date'] = "AND DATE(Collection.date) >= '$start' AND DATE(Collection.date) <= '$end'";

    $myDate = date('F Y');

    $month = fdate($start, 'F d, Y') . ' - ' . fdate($end, 'F d, Y');

    if (isset($this->request->query['startDate'])) {

      $start = $this->request->query['startDate'];

      $end = $this->request->query['endDate'];

      $myDate = date('F Y', strtotime($start));

      $conditions['date'] = "AND DATE(Collection.date) >= '$start' AND DATE(Collection.date) <= '$end'";

      $month = fdate($start, 'F d, Y') . ' - ' . fdate($end, 'F d, Y');
    }

    $this->loadModel('Report');

    $tmp = $this->Report->query($this->Report->getallMonthlyCollectionReport($conditions));

    $total = $this->Report->getTotal($conditions);

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10, 10, 10);
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "legal", 0);
    $pdf->footerBool = true;
    $pdf->footerSystem = true;
    $pdf->SetFont("Times", 'B', 11);
    $pdf->Cell(0, 10, 'REPORT OF MONTHLY COLLECTION', 'LTR', 0, 'C');
    $pdf->Ln(7);
    $pdf->SetFont("Times", 'B', 9);
    $pdf->Cell(0, 5, ' BPLO - Porac Pampanga', 'LR', 0, 'C');
    $pdf->Ln(2);
    $pdf->SetFont("Times", 'BU', 7);
    $pdf->Cell(0, 10, $myDate, 'LBR', 0, 'C');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 8);
    $pdf->Cell(32, 5, 'A. COLLECTION ', 'LTR', 0, 'L');
    $pdf->Cell(53, 15, 'PAYOR', 1, 0, 'C');
    $pdf->Cell(85, 15, 'PARTICULARS', 1, 0, 'C');
    $pdf->Cell(26, 15, 'AMOUNT', 1, 0, 'C');
    $pdf->Ln(5);
    $pdf->Cell(32, 5, 'Official Receipt No.', 'LR', 0, 'L');
    $pdf->Ln(5);
    $pdf->Cell(32, 5, '(From to)', 'LBR', 0, 'L');
    $pdf->Ln();
    $pdf->SetFont("Times", '', 7);
    $pdf->SetWidths(array(32, 53, 85, 26));
    $pdf->SetAligns(array('C', 'L', 'L', 'R'));

    if (!empty($tmp)) {

      foreach ($tmp as $key => $value) {

        $pdf->RowLegalP(array(

          $value['Collection']['code'],

          strtoupper($value['Collection']['name'],),

          'BUILDING PERMIT',

          $value['CollectionSub']['total']

        ));
      }

      $pdf->SetFont("Times", 'B', 7);
      $pdf->Cell(170, 5, 'Total', 1, 0, 'R');
      $pdf->Cell(26, 5, fnumber($total, 2), 1, 0, 'R');
      $pdf->Rect(10, $pdf->GetY() + 5, 85, 33);
      $pdf->Rect(95, $pdf->GetY() + 5, 111, 33);
      $pdf->Ln();
      $pdf->Cell(85, 5, 'PREPARED BY', 0, 0, 'L');
      $pdf->Cell(175, 5, 'CERTIFICATION', 0, 0, 'L');
      $pdf->Ln();
      $pdf->Cell(85, 5, '', 0, 0, 'L');
      $pdf->Cell(175, 5, 'I hereby certify that the foregoing report if collections and deposits', 0, 0, 'L');
      $pdf->Ln(3);
      $pdf->Cell(85, 5, '', 0, 0, 'L');
      $pdf->Cell(175, 5, 'and accountability for accountable form is true and correct.', 0, 0, 'L');
      $pdf->Ln();
      $pdf->Cell(101, 5, '', 0, 0, 'L');
      $pdf->Cell(50, 5, 'P                    ' . fnumber($total, 2), 0, 0, 'R');
      $pdf->Line(140, $pdf->GetY() + 5, 160, $pdf->GetY() + 5);
      $pdf->Ln();
      $pdf->Cell(115, 5, '', 0, 0, 'L');
      $pdf->Cell(50, 5, 'Amount', 0, 0, 'C');
      $pdf->Ln(8);
      $pdf->Cell(40, 5, strtoupper($full_name), 0, 0, 'L');
      $pdf->SetFont("Times", 'BU', 7);
      $pdf->Cell(35, 5, @$month, 0, 0, 'C');
      $pdf->SetFont("Times", 'B', 7);
      $pdf->Cell(10, 5, '', 0, 0, 'L');
      $pdf->Cell(35, 5, 'LRCO I', 0, 0, 'L');
      $pdf->SetFont("Times", 'BU', 7);
      $pdf->Cell(35, 5, @$month, 0, 0, 'C');
      $pdf->Ln(3);
      $pdf->SetFont("Times", 'B', 7);
      $pdf->Cell(40, 5, 'Name and Signature', 0, 0, 'L');
      $pdf->Cell(35, 5, 'Date', 0, 0, 'C');
      $pdf->Cell(45, 5, '', 0, 0, 'L');
      $pdf->Cell(35, 5, 'Date', 0, 0, 'C');
    } else {

      $pdf->Cell(196, 5, 'No data available.', 1, 1, 'C');
    }

    $pdf->output();
    exit();
  }

  public function logs()
  {
    $conditions = array();
    $conditions['UserLog.visible'] = true;
    $conditions['User.visible']    = true;
    // $conditions['User.branchId']   = branchId();

    // $conditions['User.id !=']      = 1; // superadmin

    if (isset($this->request->query['userId'])) {
      $conditions['User.id']       = $this->request->query['userId'];
      $filter_by = 'user';
    }

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];

      $conditions['OR'] = array(

        'User.last_name LIKE' => "%$search%",

        'User.first_name LIKE' => "%$search%",

        'UserLog.action LIKE' => "%$search%",

        'UserLog.code LIKE' => "%$search%",

      );
    }

    $currentYear = date('Y');

    // $conditions['OR'] = array('UserLog.created LIKE' => "$currentYear%"); 

    $conditions['UserLog.created LIKE'] = "$currentYear%";

    if (isset($this->request->query['year'])) {

      $year = $this->request->query['year'];

      $conditions['OR'] = array('UserLog.created LIKE' => "$year%");
    }

    if (isset($this->request->query['date'])) {
      $search_date = $this->request->query['date'];
      $conditions['DATE(UserLog.created)'] = $search_date;
      $filter_by = 'date';
    }

    // advance search
    if (isset($this->request->query['startDate'])) {
      $conditions['DATE(UserLog.created) >='] = date('Y-m-d', strtotime($this->request->query['startDate']));
      $conditions['DATE(UserLog.created) <='] = date('Y-m-d', strtotime($this->request->query['endDate']));
      $filter_by = 'custom-date';
    }

    // paginate data
    $tmpData = $this->UserLog->find('all', array(
      'contain' => array(
        'User' => array('Role' => array('code'))
      ),
      'conditions' => $conditions,
      'order'      => array(
        'UserLog.created' => 'DESC'
      )
    ));

    // $filters = '';
    // if (isset($filter_by)) {
    //     if ($filter_by == 'user') {
    //         $filters = $this->User->get($this->request->query['userId'],'username');
    //     } else if($filter_by == 'date') {
    //         $filters = fdate($this->request->query['date'],'F d, Y');
    //     } else if($filter_by == 'custom-date') {
    //         $filters = fdate($this->request->query['startDate'],'F d, Y') .' - '. fdate($this->request->query['endDate'],'F d, Y');
    //     }
    // }

    // $this->set(compact('logs','filters'));

    $full_name = $this->Session->read('Auth.User.first_name') . ' ' . $this->Session->read('Auth.User.last_name');

    require("wordwrap.php");
    $pdf = new ConductPDF();
    $pdf->SetMargins(10, 10, 10);
    $pdf->AliasNbPages();
    $pdf->AddPage("P", "legal", 0);
    $pdf->footerBool = true;
    $pdf->footerSystem = true;
    $pdf->Image($this->serverUrl() . '/assets/img/porac.png', 52, 7, 21, 20);
    $pdf->SetFont("Times", '', 11);
    $pdf->Cell(0, 5, 'Republic of the Philippines', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Province of Pampanga', 0, 0, 'C');
    $pdf->Ln();
    $pdf->Cell(0, 5, 'Municipality of Porac', 0, 0, 'C');
    $pdf->Ln(15);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Electronic Treasury System', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date('F d, Y'), 0, 0, 'R');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(165, 5, 'Porac, Pampanga', 0, 0, 'L');
    $pdf->SetFont("Times", '', 10);
    $pdf->Cell(30, 5, date("h:i:s A"), 0, 0, 'R');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(0, 5, "LOGS REPORT", 0, 0, 'C');
    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 8);
    $pdf->SetFillColor(217, 237, 247);
    $pdf->Cell(10, 5, '#', 1, 0, 'C', 1);
    $pdf->Cell(35, 5, 'DATE | TIME', 1, 0, 'C', 1);
    $pdf->Cell(35, 5, 'USER', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'ACTION', 1, 0, 'C', 1);
    $pdf->Cell(30, 5, 'CODE', 1, 0, 'C', 1);
    $pdf->Cell(55, 5, 'DESCRIPTION', 1, 0, 'C', 1);
    $pdf->Ln();
    $pdf->SetFont("Times", '', 8);
    $pdf->SetWidths(array(10, 35, 35, 30, 30, 55));
    $pdf->SetAligns(array('C', 'C', 'C', 'C', 'C', 'R'));

    if (!empty($tmpData)) {

      foreach ($tmpData as $key => $data) {

        $log    = $data['UserLog'];

        $user    = $data['User'];

        $pdf->RowLegalP(array(

          $key + 1,

          date('M d, Y h:i A', strtotime($log['created'])),

          strtoupper($user['username']),

          trim($log['action']),

          $log['code'],

          strtoupper($log['description']),

        ));
      }
    } else {

      $pdf->Cell(195, 5, 'No data available.', 1, 1, 'C');
    }

    $pdf->Ln(10);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(23, 5, 'Prepared By:', 0, 0, 'L');
    $pdf->Cell(165, 5, $full_name, 0, 0, 'L');

    $pdf->output();
    exit();
  }

  public function loan_account_ledger($id)
  {
    $loan = $this->Loan->find('first', array(
      'contain' => array(
        'LoanType',
        'LoanSub',
        'Member'
      ),
      'conditions' => array(
        'Loan.id' => $id
      )
    ));
    $this->set(compact('loan'));
  }

  public function voucher($id = null)
  {
    $entry = $this->Collection->find('first', array(
      'contain' => array(
        'CollectionSub' => array(
          'Account' => array('name', 'code'),
          'conditions' => array(
            'CollectionSub.visible' => true
          )
        ),
      ),
      'conditions' => array(
        'Collection.visible' => true,
        'Collection.id' => $id
      )
    ));

    $this->set(compact('entry'));

    $user = $this->User->findById($this->Session->read('Auth.User.id'));
    $userName = $user['User']['first_name'] . ' ' . $user['User']['last_name'];

    require("wordwrap.php");

    $pdf = new ConductPDF();
    $pdf->AddPage("P", array(110, 210), 0);

    $pdf->SetAutoPageBreak(false);

    // receipt image............................................................................................................ 
    // $pdf->Image($this->serverUrl() .'/assets/img/Reciept.jpg',0,0,110,210);

    $pdf->Ln(13);
    $pdf->SetFont("Times", 'B', 12);
    // $pdf->Cell(5,5,'',0,0,'C');
    $pdf->Cell(0, 10, "PORAC, PAMPANGA", 0, 0, 'C');
    // $pdf->Cell(25,5,'',0,0,'L');
    $pdf->Ln(18);
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(45, 5, "", 0, 0, 'R');
    $pdf->Cell(50, 5, @$entry['Collection']['code'], 0, 0, 'C');
    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 14);
    // $pdf->Cell(0,0,'',0,1,'C');
    $pdf->Cell(0, 14, fdate(@$entry['Collection']['date'], 'm-d-Y'), 0, 1, 'L');
    $pdf->Cell(0, 0, '', 0, 1, 'C');

    $pdf->Ln(4);
    $pdf->SetFont("Times", 'B', 15);
    $line = 0;
    $cellWidth = 70;
    $cellHeight = 5;
    $text = strtoupper($entry['Collection']['name']);
    if ($pdf->GetStringWidth($text) < $cellWidth) {
    } else {
      $textLength = strlen($text);
      $errMargin = 10;
      $startChar = 0;
      $maxChar = 0;
      $textArray = array();
      $tmpString = "";
      while ($startChar < $textLength) {
        while ($pdf->GetStringWidth($tmpString) < ($cellWidth - $errMargin) && ($startChar + $maxChar) < $textLength) {
          $maxChar++;
          $tmpString = substr($text, $startChar, $maxChar);
        }
        $startChar = $startChar + $maxChar;
        array_push($textArray, $tmpString);
        $maxChar = 0;
        $tmpString = '';
      }
      $line = count($textArray);
    }
    $xpos = $pdf->GetX();
    $ypos = $pdf->GetY();
    if (@$line == 6) {
      $pdf->SetFont("Times", 'B', 4);
    } elseif (@$line == 5) {
      $pdf->SetFont("Times", 'B', 6);
    } elseif (@$line == 4) {
      $pdf->SetFont("Times", 'B', 8);
    } elseif (@$line == 3) {
      $pdf->SetFont("Times", 'B', 10);
    } elseif (@$line == 2) {
      $pdf->SetFont("Times", 'B', 12);
    }
    $xpos = $pdf->GetX();
    $ypos = $pdf->GetY();
    $pdf->MultiCell($cellWidth, $cellHeight, $text, 0, 'L');

    $pdf->SetXY($xpos + $cellWidth, $ypos);

    $pdf->Cell(0, 8, '', 0, 1, 'R');
    $count = 55;
    foreach ($entry['CollectionSub'] as $sub) {
      $pdf->Ln();
      $pdf->SetFont("Times", 'I', 12);
      $line = 0;
      $cellWidth = 40;
      $cellHeight = 6;
      $text = strtoupper($sub['Account']['name'] . '' . ($sub['quantity'] == null ? '(1)' : '(' . $sub['quantity'] . ')'));
      if ($pdf->GetStringWidth($text) < $cellWidth) {
      } else {
        $textLength = strlen($text);
        $errMargin = 10;
        $startChar = 0;
        $maxChar = 0;
        $textArray = array();
        $tmpString = "";
        while ($startChar < $textLength) {
          while ($pdf->GetStringWidth($tmpString) < ($cellWidth - $errMargin) && ($startChar + $maxChar) < $textLength) {
            $maxChar++;
            $tmpString = substr($text, $startChar, $maxChar);
          }
          $startChar = $startChar + $maxChar;
          array_push($textArray, $tmpString);
          $maxChar = 0;
          $tmpString = '';
        }
        $line = count($textArray);
      }
      $xpos = $pdf->GetX();
      $ypos = $pdf->GetY();
      if (@$line == 6) {
        $pdf->SetFont("Times", 'I', 6);
      } elseif (@$line == 5) {
        $pdf->SetFont("Times", 'I', 6);
      } elseif (@$line == 4) {
        $pdf->SetFont("Times", 'I', 7);
      } elseif (@$line == 3) {
        $pdf->SetFont("Times", 'I', 8);
      }

      $pdf->Cell(45, 6, strtoupper($sub['Account']['name'] . '' . ($sub['quantity'] == null ? '(1)' : '(' . $sub['quantity'] . ')')), 0, 0, 'L');

      $pdf->SetFont("Times", 'I', 12);
      $pdf->Cell(45, 6, fnumber($sub['amount'], 2), 0, 0, 'R');
      $count = $count - 6;
    }

    $totalAmount = $this->Global->TotalArr($entry['CollectionSub'], 'amount');

    $pdf->Ln();
    $pdf->SetFont("Times", 'B', 15);
    $pdf->Cell(0, $count, '', 0, 1, 'R');
    $pdf->Cell(0, 8, fnumber($totalAmount), 0, 1, 'R');
    $pdf->SetFont("Times", 'I', 10);


    $cellWidth = 95;
    $cellHeight = 5;
    $text = $totalAmount > 0 ? strtoupper(numberTowords($totalAmount) . " ONLY") : 'ZERO PESOS ONLY';
    if ($pdf->GetStringWidth($text) < $cellWidth) {
    } else {
      $textLength = strlen($text);
      $errMargin = 10;
      $startChar = 0;
      $maxChar = 0;
      $textArray = array();
      $tmpString = "";
      while ($startChar < $textLength) {
        while ($pdf->GetStringWidth($tmpString) < ($cellWidth - $errMargin) && ($startChar + $maxChar) < $textLength) {
          $maxChar++;
          $tmpString = substr($text, $startChar, $maxChar);
        }
        $startChar = $startChar + $maxChar;
        array_push($textArray, $tmpString);
        $maxChar = 0;
        $tmpString = '';
      }
      $line = count($textArray);
    }
    $xpos = $pdf->GetX();
    $ypos = $pdf->GetY();

    $text = $totalAmount > 0 ? strtoupper(numberTowords($totalAmount) . " ONLY") : 'ZERO PESOS ONLY';
    // $nb=$pdf->WordWrap($text,100);
    // var_dump($line);
    if (@$line == 2) {
      $pdf->SetFont("Times", 'I', 8);
    } else if (@$line == 3) {
      $pdf->SetFont("Times", 'I', 6);
    }
    $pdf->Cell(35, 5, '', 0, 0, 'L');
    $pdf->Cell(95, 5, $pdf->Write(5, $text), 0, 0, 'L');

    $pdf->Ln(7);


    $cash = '';
    $check = '';
    $order = '';

    if ($entry['Collection']['payment_type'] == 'Check') {
      $check = 4;
    } else if ($entry['Collection']['payment_type'] == 'Money Order') {
      $order = 4;
    } else {
      $cash = 4;
    }

    $pdf->SetFont('ZapfDingbats', '', 'Arial');
    $pdf->Cell(0, 3, '', 0, 1, 'R');
    $pdf->Cell(2, 0, '', 0, 0, 'R');
    $pdf->Cell(5, 5, $cash, 0, 1);

    $pdf->SetFont('ZapfDingbats', '', 'Arial');
    $pdf->Cell(2, 0, '', 0, 0, 'R');
    $pdf->Cell(5, 5, $check, 0, 0);
    $pdf->Cell(27, 5, '', 0, 0, 'R');
    $pdf->SetFont("Times", 'I', 10);
    $pdf->Cell(18, 5, $entry['Collection']['drawee_bank'], 0, 0, 'C');
    $pdf->Cell(22, 5, $entry['Collection']['check_number'], 0, 0, 'C');
    $pdf->Cell(20, 5, $entry['Collection']['check_date'], 0, 1, 'C');


    $pdf->SetFont('ZapfDingbats', '', 'Arial');
    $pdf->Cell(2, 0, '', 0, 0, 'R');
    $pdf->Cell(5, 5, $order, 0, 0);
    $pdf->Cell(27, 5, '', 0, 0, 'R');
    +$pdf->SetFont("Times", 'I', 10);
    $pdf->Cell(18, 5, '', 0, 0, 'R');
    $pdf->Cell(22, 5, $entry['Collection']['order_number'], 0, 0, 'R');
    $pdf->Cell(20, 5, $entry['Collection']['order_date'], 0, 1, 'R');



    // $pdf->Ln();
    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(0, 12, '', 0, 1, 'R');
    $cellWidth = 55;
    $cellHeight = 5;
    $text = strtoupper(@$userName);
    if ($pdf->GetStringWidth($text) < $cellWidth) {
    } else {
      $textLength = strlen($text);
      $errMargin = 10;
      $startChar = 0;
      $maxChar = 0;
      $textArray = array();
      $tmpString = "";
      while ($startChar < $textLength) {
        while ($pdf->GetStringWidth($tmpString) < ($cellWidth - $errMargin) && ($startChar + $maxChar) < $textLength) {
          $maxChar++;
          $tmpString = substr($text, $startChar, $maxChar);
        }
        $startChar = $startChar + $maxChar;
        array_push($textArray, $tmpString);
        $maxChar = 0;
        $tmpString = '';
      }
      $line = count($textArray);
    }
    $xpos = $pdf->GetX();
    $ypos = $pdf->GetY();
    $pdf->MultiCell($cellWidth, $cellHeight, $text, 0, 'L');

    $pdf->SetXY($xpos + $cellWidth, $ypos);

    $pdf->SetFont("Times", 'B', 10);
    $pdf->Cell(30, 6, "BERNADETTE C. DUYA", 0, 0, 'C');


    $pdf->Ln();
    $pdf->SetFont("Times", 'I', 11);
    $pdf->Cell(0, 0, 'Municipal Treasurer', 0, 1, 'R');

    $pdf->Ln(6);
    $pdf->Cell(0, 5, fdate($entry['Collection']['created'], 'h:i A'), 0, 0, 'L');



    $pdf->output();
  }

  public function revolving_cash_voucher($id = null)
  {
    $entry = $this->AccountingEntry->find('first', array(
      'contain' => array(
        'AccountingEntrySub' => array(
          'Account' => array(
            'name'
          ),
          'conditions' => array(
            'AccountingEntrySub.visible' => true
          )
        )
      ),
      'conditions' => array(
        'AccountingEntry.id' => $id
      )
    ));
    $this->set(compact('entry'));
  }

  public function cash_disbursement_voucher($id = null)
  {
    $entry = $this->AccountingEntry->find('first', array(
      'contain' => array(
        'AccountingEntrySub' => array(
          'Account' => array(
            'name'
          ),
          'conditions' => array(
            'AccountingEntrySub.visible' => true
          )
        )
      ),
      'conditions' => array(
        'AccountingEntry.id' => $id
      )
    ));
    $this->set(compact('entry'));
  }

  public function shares()
  {
    // default page 1
    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    // default conditions
    $conditions = array();
    $conditions['ShareCapital.visible'] = true;
    $conditions['Member.visible'] = true;
    $conditions['ShareCapital.amount >'] = 0;

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'Member.code LIKE'       => "%$search%",
        'Member.lastName LIKE'  => "%$search%",
        'Member.firstName LIKE'  => "%$search%",
      );
    }

    if (isset($this->request->query['member_id'])) {
      $member_id = $this->request->query['member_id'];
      $conditions = array_merge($conditions, array(
        'ShareCapital.member_id' => $member_id
      ));
    }

    $tmpData = $this->ShareCapital->find('all', array(
      'contain' => array(
        'Member' => array(
          'fields' => array('code', 'CONCAT(Member.lastName," ",Member.firstName) as proper_name')
        )
      ),
      'conditions' => $conditions,
      'group' => array(
        'ShareCapital.member_id'
      ),
      'fields' => array(
        'SUM(ShareCapital.amount) as shares'
      ),
    ));

    $totalShares = $this->ShareCapital->total();

    //transform data
    $shareCapitals = array();
    foreach ($tmpData as $data) {
      $member = $data['Member'];
      $shareCapitals[] = array(
        'id'      => $member['id'],
        'code'    => $this->Member->getMaxCode($member['code']),
        'name'    => $data[0]['proper_name'],
        'shares'  => $data[0]['shares'],
        'percent' => number_format(($data[0]['shares'] / $totalShares) * 100, 2) . '%',
      );
    }

    $this->set(compact('shareCapitals', 'totalShares'));
  }

  public function per_share_capital($id = null)
  {
    // default page 1

    $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

    $conditions = array();
    $conditions['ShareCapital.member_id'] = $id;
    $conditions['ShareCapital.visible'] = true;
    $conditions['Member.visible'] = true;

    $total = $this->ShareCapital->find('all', array('fields' => array('COUNT(id) as total_count'), 'conditions' => array('visible' => true, 'member_id' => $id)));
    $myLimit = $total[0][0]['total_count'] * 2;

    // paginate data
    $paginatorSettings = array(
      'contain' => array('Member'),
      'conditions' => $conditions,
      'limit' => $myLimit,
      'order' => array('date'  => 'DESC'),
      'page'  => $page
    );

    $modelName = 'ShareCapital';
    $this->Paginator->settings = $paginatorSettings;
    $tmpData     = $this->Paginator->paginate($modelName);
    $paginator = $this->request->params['paging'][$modelName];

    // get member name
    $member = $this->Member->find('first', array('conditions' => array('id' => $id, 'visible' => true)));
    $member = $member['Member']['proper_name'];
    $totalSharesCapitals = 0;

    $datas = array();
    // // share capital total
    if (!empty($tmpData)) {
      foreach ($tmpData as $i => $share) {
        $totalSharesCapitals += floatval($share['ShareCapital']['amount']);
        $datas[] = $share['ShareCapital'];
      }
    }

    $member = $this->Member->findById($id);

    $this->set(compact('datas', 'totalSharesCapitals', 'member'));
  }

  public function cbi($id = null)
  {
    $data = $this->ConfidentialBackgroundInvestigation->find('first', array(
      'contain' => array(
        'ConfidentialBackgroundInvestigationSub' => array('Member')
      ),
      'conditions' => array(
        'ConfidentialBackgroundInvestigation.visible' => true,
        'ConfidentialBackgroundInvestigation.id' => $id
      ),
    ));

    // transform data
    $cbi  = $data['ConfidentialBackgroundInvestigation'];
    $subs = array();
    foreach ($data['ConfidentialBackgroundInvestigationSub'] as $sub) {

      $subs[] = array(
        'id'      => $sub['id'],
        'member'  => $sub['Member']['firstName'] . ' ' . $sub['Member']['lastName'],
        'spouse'  => $sub['Member']['spouseName'],
        'loan'    => "",
        'remarks' => $sub['remarks'],
      );
    }

    $datas = array(
      'id'     => $cbi['id'],
      'brgy'   => $cbi['brgy'],
      'createdBy'   => $cbi['createdBy'],
      'date_create' => date('M d, Y h:i A', strtotime($cbi['created'])),
      'subs'   => $subs
    );

    $this->set(compact('datas'));
  }

  public function member_registration($id = null)
  {
    $members = $this->Member->find('first', array(
      'contain' => array(
        'MemberChildren'
      ),
      'conditions' => array(
        'Member.id' => $id
      )
    ));

    $members['Member']['date'] = date('F d, Y', strtotime($members['Member']['created']));

    $this->set(compact('members'));
  }

  public function member_savings($id = null)
  {
    // get savings data
    $saving = $this->Saving->find('first', array(
      'contain' => array(
        'SavingType',
        'Member' => array(
          'conditions' => array(
            'Member.visible' => true
          )
        ),
        'Category'
      ),
      'conditions' => array(
        'Saving.id'      => $id,
        'Saving.visible' => true,
        'Saving.branchId' => branchId()
      )
    ));

    // getsubs
    // get last transaction per month : w/o pagination version
    $SavingSubs = $this->Saving->SavingSub->find('all', array(
      'fields' => array(
        'id',
        'code',
        'date',
        'type',
        'amount'
      ),
      'conditions' => array(
        'saving_id' => $id,
        'visible'   => true
      ),
      'order' => array('date' => 'ASC', 'id' => 'ASC'),
    ));

    $savingTypeId = $saving['Saving']['saving_type_id'];

    $monthlyInterest = $this->Saving->getSavingsTotals($id, $savingTypeId, $saving);

    if ($savingTypeId == 1) {
      $interest = 0;
      foreach ($monthlyInterest as $key => $value) {
        $interest += $value['interest'];
      }
    } elseif ($savingTypeId == 3 && !$saving['Saving']['ytm_type']) {
      $interest = floatval($saving['Saving']['interest']);
    } else {
      $interest = floatval($saving['Saving']['interest']);
    }

    $total_deposits = 0;
    $total_withdrawals = 0;
    $total_amount = 0;
    foreach ($SavingSubs as $key => $value) {
      $sub = $value['SavingSub'];
      if ($sub['type']) {
        $total_deposits += floatval($sub['amount']);  // get total deposits
        $total_amount   += floatval($sub['amount']);
      } else {
        $total_withdrawals += floatval($sub['amount']);  // get total withdrawals
        if ($savingTypeId == 3 && !$saving['Saving']['ytm_type']) {
          if ($saving['Saving']['closed']) {
            $total_amount   -= (floatval($sub['amount']) + $interest);
          }
        } else {
          $total_amount -= (floatval($sub['amount']));
        }
      }

      $sub['interest']  = 0;
      if (strrpos($sub['code'], '#')) {
        $sub['temp_code'] = substr_replace($sub['code'], "", 0, strrpos($sub['code'], '#') + 1);
      }
      // $sub['temp_code'] = ltrim($sub['temp_code'],"0");
      // $sub['temp_code'] = ltrim($sub['temp_code']," ");
      // $sub['temp_code2'] = $sub['temp_code'];
      $SavingSubs[$key] = $sub;
    }

    $date2 = time();
    $date1 = strtotime($saving['Saving']['date']);
    $months = 0;
    while (strtotime('+1 MONTH', $date1) < $date2) {
      $months++;
      $date1 = strtotime('+1 MONTH', $date1);
    }

    // $current_interest = end($SavingSubs);
    $current_interest = $interest;
    $balance = end($SavingSubs);

    if ($saving['Saving']['saving_type_id'] == 1) {
      $type = 'Regular';
      $balance = $total_amount + $interest;
    }
    if ($saving['Saving']['saving_type_id'] == 2) {
      $type = 'Time Deposit';
      $balance = @$balance['balance'];
    }
    if ($saving['Saving']['saving_type_id'] == 3 && $saving['Saving']['ytm_type']) {
      $type = 'YTM Regular';
      $balance = $total_amount + $interest;
    }
    if ($saving['Saving']['saving_type_id'] == 3 && !$saving['Saving']['ytm_type']) {
      $type = 'YTM Double Your Money';
      if (date('Y-m-d') >= $saving['Saving']['maturity_date']) {
        $balance = @$balance['balance'];
      } else {
        $balance = @$balance['balance'];
      }
    }

    $SavingSubsInterest = array();
    foreach ($monthlyInterest as $key => $interest) {
      $SavingSubsInterest[] = array(
        'date'                => $interest['date'],
        'averagedeposits'     => $interest['averagedeposits'],
        'averagewithdrawals'  => $interest['averagewithdrawals'],
        'depositbalance'      => $interest['depositbalance'],
        'interest'            => $interest['interest'],
        'balance'             => $interest['balance'],
        'interest_type'       => true
      );
    }

    $SavingSubs = array_merge($SavingSubs, $SavingSubsInterest);
    $sort = array();
    foreach ($SavingSubs as $key => $part) {
      $sort[$key] = strtotime($part['date']);
    }
    array_multisort($sort, SORT_ASC, $SavingSubs);

    $balance = 0;
    foreach ($SavingSubs as $key => $bal) {
      if (isset($bal['id'])) {
        if ($bal['type']) {
          $balance += $bal['amount'];
        } else {
          $balance -= $bal['amount'];
        }
      } else {
        $balance = $bal['balance'];
      }
      $SavingSubs[$key]['balance'] = $balance;
    }

    $savings = array(
      'Savings' => array(
        'id'              =>  $saving['Saving']['id'],
        'code'            =>  $saving['Saving']['code'],
        'address'         =>  @$saving['Member']['address'],
        'name'            =>  $saving['Member']['full_name'],
        'saving_type_id'  =>  $saving['Saving']['saving_type_id'],
        'saving_type'     =>  $type,
        'ytm_type'        =>  $saving['Saving']['ytm_type'],
        'date'            =>  $saving['Saving']['date'],
        'maturity_date'   =>  $saving['Saving']['maturity_date'],
        'terms'           =>  @$saving['Saving']['terms'],
        'total_months'    =>  $months,
        'interest'        =>  !$saving['Saving']['closed'] ? $saving['Saving']['interest'] : 0,
        'closed'          =>  $saving['Saving']['closed'],
        'member_id'          =>  $saving['Saving']['member_id'],
        'member'          =>  array(
          'id' => $saving['Member']['id'],
          'code' => $saving['Member']['code'],
          'active' => $saving['Member']['active'],
          'proper_name' => $saving['Member']['proper_name']
        ),
        'members'         =>  @$members,
        'balance'         =>  $balance,
        'current_interest' =>  $current_interest['interest'],
        'category'        =>  @$saving['Category']['name'],
      ),
      'SavingSubs'      =>  @$SavingSubs,
    );

    // time-deposit  
    if ($savingTypeId == 2 || !$saving['Saving']['ytm_type']) {
      $savings['current_date'] = date('Y-m-d');
      $savings['due']  = date('Y-m-d') >= $saving['Saving']['maturity_date'] ? true : false;
    }
    return $savings;
    $this->set(compact('savings'));
  }

  public function amortizations()
  {
    // $memberId=null,$amount=0,$months=0,$paymentType=1,$interest=0,$amortization_date=null,$advanceInterest=null
    $query = $this->request->query;
    $interest = @$query['interest'];
    $paymentType = $query['paymentType'];
    $amount = $query['amount'];
    $amortization_date = $query['date'];
    $months = $query['months'];
    $interestType = $query['interestType'];


    // get member
    $member = $this->Member->findById($query['member']);

    $query['interestType'] = isset($query['interestType']) ? $query['interestType'] : 'monthly';
    $years = isset($years) ? $years : 0;

    $totalMonths = intval($months) + intval($years * 12);
    $interestRate = @$interestType == 'annual' ? $interest : $interest * 12;

    if ($paymentType == 1) {
      $paymentCount = $totalMonths * 4;
      $interestRate = ($interestRate / 12) / 4;
      $paymentMode  = 'WEEKLY';
    } else if ($paymentType == 2) {
      $paymentCount = $totalMonths * 2;
      $interestRate = ($interestRate / 12) / 2;
      $paymentMode  = 'SEMI-MONTHLY';
    } else if ($paymentType == 3) {
      $paymentCount = $totalMonths * 1;
      $interestRate = ($interestRate / 12);
      $paymentMode  = 'MONTHLY';
    } else if ($paymentType == 7) {
      $paymentCount = $totalMonths * 30;
      $interestRate = ($interestRate / 12) / 30;
      $paymentMode  = 'DAILY';
    }

    $totalInterest = $months * (($totalMonths * $interest) / 100);
    $_interest = 0;
    $principal = $amount / $paymentCount;
    $installment = $principal + $_interest;
    $startDate = $amortization_date;
    $datares = array();
    $totalprincipal = 0;
    $totalinterest = 0;
    $totalinstallment = 0;
    for ($i = 1; $i <= $paymentCount; $i++) {
      $balance = $amount - ($principal * $i);
      $addupInterest = $principal * (($totalMonths * $interest) / 100);

      if ($paymentType == 7) {
        $startDate = date('M d, Y', strtotime('+' . ($i - 1) . ' day', strtotime($amortization_date)));
      }
      if ($paymentType == 1) {
        $startDate = date('M d, Y', strtotime('+' . ($i - 1) . ' week', strtotime($amortization_date)));
      }
      if ($paymentType == 2) {
        $startDate = date('M d, Y', strtotime('+' . (($i - 1) * 2) . ' weeks', strtotime($amortization_date)));
      }
      if ($paymentType == 3) {
        $startDate = date('M d, Y', strtotime('+' . ($i - 1) . ' month', strtotime($amortization_date)));
      }

      $datares[] = array(
        'date'        => $startDate,
        'balance'     => $balance,
        'principal'   => $principal,
        'interest'    => $interestType == 'true' ? $_interest : $addupInterest,
        'penalty'     => 0,
        'installment' => $installment
      );

      $totalprincipal   += $principal;
      $totalinterest    += $interestType == 'true' ? $_interest : $addupInterest;
      $totalinstallment += $installment;
    }
    $sum = array(
      'principal'   => $totalprincipal,
      'interest'    => $totalinterest,
      'installment' => $totalinstallment
    );

    $this->set(compact('datares', 'member', 'paymentMode', 'query', 'totalInterest', 'sum'));
  }

  public function balance_sheet()
  {
    $balance = new BalanceSheetsController;
    $balance->constructClasses();

    $bal = $balance->index($this->request->query);

    $this->set(compact('bal'));
  }

  public function accounting_entry($id = null)
  {
    $entry = new AccountingEntriesController;
    $entry->constructClasses();

    $data = $entry->view($id);

    $this->set(compact('data'));
  }

  public function trial_balance()
  {
    $trial_balance = new TrialBalancesController;
    $trial_balance->constructClasses();

    $trial = $trial_balance->index($this->request->query);

    $this->set(compact('trial'));
  }

  public function dividends()
  {
    $dividends = new DividendsController;
    $dividends->constructClasses();

    $code = $this->request->query['code'];

    if ($code == 'monthly') {
      $datas = $dividends->api_monthly($this->request->query);
    } else if ($code == 'quarterly') {
      $datas = $dividends->api_quarterly($this->request->query);
    } else if ($code == 'yearly') {
      $datas = $dividends->api_yearly($this->request->query);
    }

    $code = properCase($this->request->query['code']);

    // echo var_dump($datas);

    $this->set(compact('datas', 'code'));
  }

  public function members($id = null)
  {
    $member = $this->Member->getMember($id);

    if (!empty($member)) {

      if ($member['Member']['image'] == null) {
        if (file_exists("uploads/members/" . $member['Member']['id'] . "/" . $member['Member']['image'])) {
          $member['Member']['image'] = $this->serverUrl() . $this->Thumbnail->render("/uploads/members/" . $member['Member']['id'] . "/" . $member['Member']['image'], array('path' => '', 'width' => 250, 'height' => 250, 'resize' => 'crop', 'quality' => '100'), array());
        } else {
          $member['Member']['image'] = $this->serverUrl() . $this->Thumbnail->render("/assets/img/default-.jpg", array('path' => '', 'width' => 250, 'height' => 250, 'resize' => 'crop', 'quality' => '100'), array());
        }
      } else {
        $member['Member']['image'] = $this->serverUrl() . $this->Thumbnail->render("/uploads/members/" . $member['Member']['id'] . "/" . $member['Member']['image'], array('path' => '', 'width' => 250, 'height' => 250, 'resize' => 'crop', 'quality' => '100'), array());
      }
    }
    $this->set(compact('member'));
  }

  public function interest_incomes()
  {
    $conditions = array();
    $conditions['Loan.visible']  = true;
    $conditions['Loan.branchId'] = branchId();
    $conditions['Loan.interest'] = 0;
    $conditions['Loan.closed']   = false;

    $tmpData = $this->Loan->find('all', array(
      'contain' => array(
        'AccountingEntry' => array(
          'AccountingEntrySub'  => array(
            'conditions' => array('AccountingEntrySub.account_id' => array(177, 338))
          ),
          'conditions' => array('AccountingEntry.accounting_book_id' => array(3, 4))
        ),
        'Member' => array('full_name')
      ),
      'conditions' => $conditions
    ));


    foreach ($tmpData as $key => $value) {
      // $tmpData[$key] = 
      $payments = 0;
      foreach ($value['AccountingEntry'] as $entry) {

        if ($entry['code'] == $value['Loan']['code']) {
          $tmpData[$key]['Loan']['interest_amount'] = floatval($entry['amount']);
        }

        if ($entry['accounting_book_id'] == 3) {
          if (!empty($entry['AccountingEntrySub'])) {
            $payments += $entry['amount'];
          }
        }
      }

      $tmpData[$key]['Loan']['interest_paid'] = $payments;
      $tmpData[$key]['Loan']['interest_balance'] = floatval($tmpData[$key]['Loan']['interest_amount']) - $payments;
    }


    $this->set(compact('tmpData'));
  }

  public function daily_payments()
  {
    $new = new DailyPaymentsController;
    $new->constructClasses();
    $date = $this->request->query['search'];

    $datas = $new->index($this->request->query);
    $this->set(compact('datas', 'date'));
  }

  public function payment_notifications()
  {

    if (isset($this->request->query['date'])) {
      $date = date('Y-m-d', strtotime($this->request->query['date']));
      $date_search = "Loan.due_date < '$date'";
    } else {
      $date = date('Y-m-d');
      $date_search = "Loan.due_date < '$date'";
    }

    $this->loadModel('PaymentNotification');
    $data = $this->PaymentNotification->getDatas($date, $date_search);

    $this->set(compact('data', 'date'));
  }

  public function collection()
  {
    $new = new CollectionReportsController;
    $new->constructClasses();
    $date = $this->request->query['date'];

    $datas = $new->index($this->request->query);

    $this->set(compact('datas', 'date'));
  }

  public function ledgers()
  {
    $id = $this->request->query['id'];

    // default conditions
    $conditions = array();
    $conditions['AccountingEntry.visible'] = true;
    $conditions['AccountingEntry.accounting_book_id'] = $id;
    $conditions['AccountingEntry.branchId'] = branchId();

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'AccountingEntry.date LIKE'         => "%" . fdate($search, 'Y-m-d') . "%",
        'AccountingEntry.code LIKE'         => "%$search%",
        'AccountingEntry.amount LIKE'       => "%$search%",
        'AccountingEntry.explanation LIKE'  => "%$search%",
        'Member.code LIKE'                  => "%$search%",
        'Member.firstName LIKE'             => "%$search%",
        'Member.lastName LIKE'              => "%$search%",
        'Member.middleName LIKE'            => "%$search%"
      );
    }

    if (isset($this->request->query['date'])) {
      $search_date = $this->request->query['date'];
      $conditions['AccountingEntry.date'] = $search_date;
    }

    // advance search
    if (isset($this->request->query['startDate'])) {
      $conditions['AccountingEntry.date >='] = $this->request->query['startDate'];
      $conditions['AccountingEntry.date <='] = $this->request->query['endDate'];
    }

    // paginate data
    $tmpData = $this->AccountingEntry->find('all', array(
      'contain' => array(
        'Member'
      ),
      'conditions' => $conditions,
      'order'      => array(
        'AccountingEntry.date'  =>  'DESC',
        'Member.full_name'      =>  'ASC'
      )
    ));

    foreach ($tmpData as $key => $data) {
      $tmpData[$key] = array(
        'date'        =>  $data['AccountingEntry']['date'],
        'code'        =>  $data['AccountingEntry']['code'],
        'passbook'        =>  $data['Member']['code'],
        'name'        =>  $data['Member']['full_name'],
        'explanation'        =>  $data['AccountingEntry']['explanation'],
        'amount'        =>  $data['AccountingEntry']['amount'],
      );
    }
    $book = $this->AccountingBook->findById($id);
    $book = $book['AccountingBook']['name'];

    if (isset($this->request->query['date'])) {
      $date = fdate($search_date, 'M d, Y');
      if ($search_date != '')
        $this->set(compact('tmpData', 'book', 'date'));
      else
        $this->set(compact('tmpData', 'book'));
    } elseif (isset($this->request->query['startDate'])) {
      $date = fdate($this->request->query['startDate'], 'F d, Y') . ' - ' . fdate($this->request->query['endDate'], 'F d, Y');
      $this->set(compact('tmpData', 'book', 'date'));
    } else {
      $this->set(compact('tmpData', 'book'));
    }
  }

  public function mas_savings()
  {
    // $year = !empty($this->Global->BranchSettings('active_year'))? $this->Global->BranchSettings('active_year'): ;
    $year = date('Y');
    for ($i = 1; $i <= 12; $i++) {
      $day = str_pad($i, 2, "0", STR_PAD_LEFT);
      $months[$day] = (int)date('t', strtotime($day . '/01/' . date('Y')));
    }

    $branchId = branchId();
    $conditions = array();
    $conditions['SaranaySaving.visible'] = true;
    $conditions['SaranaySaving.branchId'] = $branchId;

    if (isset($this->request->query['code'])) {
      $code = $this->request->query['code'];
      if ($code == 'ytm')
        $conditions['SaranaySaving.saranay_type'] = 'ytm';
    } else {
      $conditions['SaranaySaving.saranay_type'] = 'regular';
    }

    $tmpData = $this->SaranaySaving->find('all', array(
      'contain' => array(
        'Member' => array(
          'fields' => array('Member.code', 'CONCAT(IFNULL(Member.firstName,"")," ",IFNULL(Member.lastName,"")) as name'),
          'MemberMembership'
        )
      ),
      'conditions' => $conditions,
      'group' => array(
        'SaranaySaving.member_id'
      ),
      'fields' => array(
        'SUM(SaranaySaving.amount) as shares'
      ),
    ));
    $addmasSavingsAll = 0;
    $masSavings = array();
    foreach ($tmpData as $data) {
      $member = $data['Member'];
      $addmasSavingsAll = $addmasSavingsAll + $data[0]['shares'];
      $masSavings[] = array(
        'id'      => $member['id'],
        'code'    => $this->Member->getMaxCode($member['code']),
        'name'    => $data[0]['name'],
        'shares'  => $data[0]['shares'],
        // 'percent' => number_format(($data[0]['shares']/$totalShares) * 100,2) . '%',
      );
    }
    // foreach($members as $i => $member) {
    //   if (empty($member['Member']['MemberMembership']))
    //     unset($members[$i]);
    // }

    // // max min date
    // $minDate = $this->SaranaySaving->query("SELECT MIN(SaranaySaving.date) as minDate FROM saranay_savings as SaranaySaving WHERE SaranaySaving.branchId = '$branchId'");
    // $minDate = $minDate[0][0]['minDate'];
    // $maxDate = $this->SaranaySaving->query("SELECT MAX(SaranaySaving.date) as maxDate FROM saranay_savings as SaranaySaving WHERE SaranaySaving.branchId = '$branchId'");
    // $maxDate = $maxDate[0][0]['maxDate'];
    // $minYear = date('Y', strtotime($minDate));
    // // end max min date

    // // member shares
    // $memberShares = $this->SaranaySaving->query("
    //   SELECT 
    //     SaranaySaving.member_id, 
    //       DATE_FORMAT(SaranaySaving.date, '%Y-%m') as `date`, 
    //       SUM(SaranaySaving.amount) as `share`
    //   FROM 
    //     share_capitals as SaranaySaving 
    //   WHERE 
    //     SaranaySaving.visible = true AND
    //     SaranaySaving.branchId = '$branchId'
    //   GROUP BY 
    //     SaranaySaving.member_id, 
    //     YEAR(SaranaySaving.date),
    //     MONTH(SaranaySaving.date)
    // ");
    // $shares = array();
    // foreach($memberShares as $share){
    //   $shares[$share['SaranaySaving']['member_id'] . '-' . $share[0]['date']] = array(
    //     'date' =>$share[0]['date'],
    //     'amount'=>$share[0]['share']
    //   );
    // } 
    // // end member shares

    // foreach($members as $key=>$member) {
    //   $mShares = array();
    //   $memberId = $member['Member']['id'];

    //   for($i=$minYear; $i<=$year; $i++) {
    //     $balance = 0;
    //     foreach($months as $month=>$maxDay){

    //       if(array_key_exists("$memberId-$i-$month", $shares)){
    //         $amount = $shares["$memberId-$i-$month"]['amount'];
    //         $mShares["$i-$month"] = array(
    //           'amount'=>$amount,
    //           'balance'=> $balance += $amount
    //         );
    //       } else {
    //         $mShares["$i-$month"] = array(
    //           'amount'=>0,
    //           'balance'=>0
    //         );
    //       }
    //     }
    //   }

    //   $members[$key] = array(
    //     'code'=>$member['Member']['code'],
    //     'name'=>ucwords(strtolower($member['Member']['full_name'])),
    //     'shares'=>$mShares
    //   );
    // }

    $this->set(compact('masSavings', 'addmasSavingsAll'));
  }

  public function income_statements()
  {
    $data = new IncomeStatementsController;
    $data->constructClasses();

    $response = $data->index($this->request->query);

    $this->set(compact('response'));
  }

  public function loan()
  {
    $id = $this->request->query['id'];
    $data = new LoansController;
    $data->constructClasses();

    $response = $data->view($id);
    $this->set(compact('response'));
  }

  public function loans()
  {
    // default conditions
    $conditions = array();
    $conditions['Loan.visible'] = true;
    $conditions['Loan.branchId'] = branchId();

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      if ($search !== '') {
        $conditions['OR'] = array(
          'Loan.code LIKE'          => "%$search%",
          'Member.code LIKE'        => "%$search%",
          'Member.firstName LIKE'   => "%$search%",
          'Member.lastName LIKE'    => "%$search%",
          'Member.middleName LIKE'  => "%$search%"
        );
      }
    }

    if (isset($this->request->query['member_id'])) {
      $member_id = $this->request->query['member_id'];
      $conditions['Loan.loaners_id'] = $member_id;
    }

    $loanTypetotal = 0;
    if (isset($this->request->query['filter'])) {
      $filter = $this->request->query['filter'];
      if ($filter !== '') {
        $conditions['Loan.loan_type_id'] = $filter;
        $loanTypetotal = $this->Loan->loanTypeTotal($filter);
      }
    }
    // paginate data
    $tmpData = $this->Loan->find('all', array(
      'contain' => array(
        'Member' => array('full_name'),
        'LoanType' => array('name'),
      ),
      'conditions' => $conditions,
      'order' => array('Member.full_name' => 'ASC')
    ));

    foreach ($tmpData as $key => $value) {
      $tmpData[$key] = array(
        'id' => $value['Loan']['id'],
        'code' => $value['Loan']['code'],
        'due_date' => $value['Loan']['due_date'],
        'amount' => $value['Loan']['amount'],
        'full_name' => $value['Member']['full_name'],
        'type' => $value['LoanType']['name'],
      );
    }

    $loans = $tmpData;
    $total = $this->Loan->total();
    $this->set(compact('loans', 'total', 'loanTypetotal'));
  }

  public function cash_book()
  {
    $date      = isset($this->request->query['date']) ? date('Y-m-d', strtotime($this->request->query['date'])) : date('Y-m-d');
    // $year      = $this->Global->BranchSettings('active_year');
    $year      = date('Y');
    $today     = date('Y-m-d', (strtotime($this->request->query['date'])));
    $yesterday = date('Y-m-d', (strtotime($this->request->query['date']) - 86400));


    $branchId = branchId();
    $firstDay = $this->AccountingEntrySub->query("
      SELECT
        SUM(AccountingEntrySub.debit) - SUM(AccountingEntrySub.credit) as balance
      FROM

        (accounting_entry_subs AS AccountingEntrySub LEFT JOIN
        accounting_entries AS AccountingEntry ON  AccountingEntrySub.accounting_entry_id = AccountingEntry.id)

      WHERE

        AccountingEntrySub.account_id = 2 AND
        AccountingEntrySub.visible = true AND
        YEAR(AccountingEntry.date) = $year AND
        AccountingEntry.beginning_balance = true AND
        AccountingEntry.branchId = '$branchId'

      GROUP BY

        AccountingEntrySub.account_id

    ");



    $balanceYesterday = $this->AccountingEntrySub->query("

      SELECT
        SUM(AccountingEntrySub.debit) - SUM(AccountingEntrySub.credit) as balance
      FROM
      
        (accounting_entry_subs AS AccountingEntrySub LEFT JOIN
        accounting_entries AS AccountingEntry ON  AccountingEntrySub.accounting_entry_id = AccountingEntry.id)

      WHERE

        AccountingEntrySub.account_id = 2 AND
        AccountingEntrySub.visible = true AND
        YEAR(AccountingEntry.date) = $year AND
        AccountingEntry.date <= '$yesterday'

      GROUP BY

        AccountingEntrySub.account_id
    ");



    $datas = $this->AccountingEntrySub->query("

      SELECT

        AccountingEntry.code,
        AccountingEntry.explanation,
        AccountingEntrySub.debit,
        AccountingEntrySub.credit,
        AccountingEntry.date

      FROM

        (accounting_entry_subs AS AccountingEntrySub LEFT JOIN
        accounting_entries AS AccountingEntry ON  AccountingEntrySub.accounting_entry_id = AccountingEntry.id)
        

      WHERE 

        AccountingEntrySub.account_id = 2 AND
        AccountingEntrySub.visible = true AND
        AccountingEntry.beginning_balance = false AND
        YEAR(AccountingEntry.date) = $year AND
        AccountingEntry.date = '$today' AND 
        AccountingEntry.visible = true

      ORDER BY

        AccountingEntry.date ASC

    ");



    $balance = count($balanceYesterday) > 0 ? $balanceYesterday[0][0]['balance'] : $firstDay[0][0]['balance'];
    foreach ($datas as $key => $data) {
      $orNumber = $data['AccountingEntrySub']['debit'] > 0 ? $data['AccountingEntry']['code'] : '';
      $orAmount = $data['AccountingEntrySub']['debit'] > 0 ? $data['AccountingEntrySub']['debit'] : '0';
      $cdvNumber = $data['AccountingEntrySub']['credit'] > 0 ? $data['AccountingEntry']['code'] : '';
      $cdvAmount = $data['AccountingEntrySub']['credit'] > 0 ? $data['AccountingEntrySub']['credit'] : '0';
      $balance += ($orAmount - $cdvAmount);
      $datas[$key] = array(

        'date' => $data['AccountingEntry']['date'],
        'particulars' => $data['AccountingEntry']['explanation'],
        'or_number' => $orNumber,
        'or_amount' => $orAmount,
        'cdv_number' => $cdvNumber,
        'cdv_amount' => $cdvAmount,
        'balance' => $balance
      );
    }

    $response = array(
      'response'  => true,
      'message'   => 'Getting data successful.',
      'result'    => $datas,
      'yesterday' => count($balanceYesterday) > 0 ? $balanceYesterday[0][0]['balance'] : $balance,
      'date'      => $date,
      'year'      => $year

    );

    $this->set(compact('response'));
  }

  public function savings()
  {
    // default conditions
    $conditions = array();
    $conditions['Saving.visible'] = true;
    $conditions['Saving.renew'] = false;
    $conditions['Saving.branchId'] = branchId();

    // search conditions
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'Saving.code LIKE'        => "%$search%",
      );
    }

    $code = '';
    if (isset($this->request->query['type'])) {
      $code = $this->request->query['type'];
      $con  = array();
      if ($code == 'regular') {
        $conditions['Saving.saving_type_id'] = 1;
      } else if ($code == 'timedeposit') {
        $conditions['Saving.ytm'] = false;
        $conditions['Saving.saving_type_id'] = 2;
      } else if ($code == 'ytm-regular') {
        $conditions['Saving.ytm'] = true;
        $conditions['Saving.ytm_type'] = true;
        $conditions['Saving.saving_type_id'] = 3;
      } else if ($code == 'ytm-double-your-money') {
        $conditions['Saving.ytm'] = true;
        $conditions['Saving.ytm_type'] = false;
        $conditions['Saving.saving_type_id'] = 3;
      }
    }

    // paginate data 
    $tmpData = $this->Saving->find('all', array(
      'contain' => array(
        'SavingSub' => array(
          'conditions' => array(
            'SavingSub.visible' => true
          )
        ),
        'Member' => array(
          'code',
          'full_name',
          'visible',
          'active',
          'conditions' => array(
            'Member.visible' => true,
          ),
          'MemberMembership'
        )
      ),
      'conditions' => $conditions,
      'order' => array()
    ));

    // transform data
    $savings = array();
    foreach ($tmpData as  $data) {
      $amount = 0;
      foreach ($data['SavingSub'] as $sub) {
        if ($sub['type']) {
          $amount += $sub['amount'];
        } else {
          $amount -= $sub['amount'];
        }
      }
      $saving = $data['Saving'];
      $member = $data['Member'];
      if ($code == "ytm") {
        $savings[] = array(
          'id'     => $saving['id'],
          'code'   => $saving['code'],
          'name'   => $member['full_name'],
          'member_code' => $member['code'],
          'status' => $saving['closed'],
          'active' => $member['active'],
          'saving_type_id' => $saving['saving_type_id'],
          'ytm_type' => $saving['ytm_type'],
          'amount' => @$amount
        );
      } else {
        $savings[] = array(
          'id'     => $saving['id'],
          'code'   => $saving['code'],
          'name'   => $code == 'ytm' ? @$data['YtmSaving'][0]['Category']['code_name'] : $member['full_name'],
          'member_code' => $member['code'],
          'status' => $saving['closed'],
          'saving_type_id' => $saving['saving_type_id'],
          'ytm_type' => $saving['ytm_type'],
          'active' => $member['active'],
          'amount' => @$amount
        );
      }
    }

    $code = properCase($code);
    $this->set(compact('savings', 'code'));
  }

  public function members_all()
  {
    // default page 1

    // default conditions
    $conditions = array();
    $code_or = array();
    $conditions['Member.visible'] = true;
    $conditions['Member.branchId'] = branchId();

    // // other conditions
    if (isset($this->request->query['search']) || isset($this->request->query['code'])) {
      $search = @$this->request->query['search'];
      $code   = @$this->request->query['code'];

      if (!is_null($search)) {
        $conditions['OR'] = array(
          'Member.code LIKE'        => '%' . $search . '%',
          'Member.full_name LIKE'   => '%' . $search . '%',
          'Member.mother LIKE'        => '%' . $search . '%',
          'Member.father LIKE'        => '%' . $search . '%'
        );

        if ($search == 'active') {
          $conditions['OR'] = array_merge($conditions['OR'], array('Member.active' => true));
        } elseif ($search == 'inactive') {
          $conditions['OR'] = array_merge($conditions['OR'], array('Member.active' => false));
        }
      }

      if (!is_null($code)) {
        if ($code == 'ytm') {
          $code_or = array('MemberMembership.membership_type_id' => 3);
        } elseif ($code == '!ytm') {
          $code_or = array('MemberMembership.membership_type_id != ' => array(3, 4));
        }
        $conditions = array_merge($conditions, $code_or);
      }
    }

    // paginate data
    $tmpData = $this->Member->find('all', array(
      'contain' => array(
        'MemberMembership' => array('MembershipType' => array('name')),
        // 'Category' => array('code_name','name')  
      ),
      'conditions' => $conditions,
      'order'      => $code == '!ytm' ? array(
        // 'Category.name' => 'ASC',
        'Member.full_name' => 'ASC'
      ) : array(
        // 'Category.name' => 'ASC',
        'Member.full_name' => 'ASC'
      )
    ));

    $members = array();
    foreach ($tmpData as $data) {
      $mem = $data['Member'];
      $member = array(
        'id'        =>  $mem['id'],
        'full_name' =>  $mem['full_name'],
        'code'      =>  substr($mem['code'], -5),
        'active'    =>  $mem['active'],
        'school'    =>  @$data['Category']['code_name']
      );
      // $member['code'] = $this->Member->getMaxCode((int)$member['code']);
      $member_ship = $data['MemberMembership'];
      unset($member_ship['id']);
      unset($member_ship['code']);
      $members[] = array_merge($member, $member_ship);
    }
    // echo json_encode($members);

    $coop = $this->Global->Settings('cooperative_name');
    $address = $this->Global->Settings('address');
    $this->set(compact('members', 'coop', 'address'));
  }

  public function members_ytm($id = null)
  {
    $member = new MembersController;
    $member->constructClasses();

    $mem = $member->view($id, $this->request->query['print']);

    // echo var_dump($mem);
    $this->set(compact('mem'));
  }

  public function statement_of_operations()
  {
    $operation = new StatementOfOperationsController;
    $operation->constructClasses();
    $ope = $operation->index($this->request->query);

    $this->set(compact('ope'));
  }

  public function balance_sheet_report()
  {
    $balance = new ReportsController;
    $balance->constructClasses();

    $bal = $balance->index($this->request->query);

    $this->set(compact('bal'));
  }

  public function cash_receipt_journal()
  {

    function unique_multidim_array($array, $key)
    {
      $temp_array = array();
      $i = 0;
      $key_array = array();
      $x = 0;
      foreach ($array as $val) {
        if (!in_array($val[$key], $key_array)) {
          $key_array[$i] = $val[$key];
          $temp_array[$x] = $val;
          $x++;
        }
        $i++;
      }
      return $temp_array;
    }
    $time = date('Y');
    $conditions = array();
    $conditions['AccountingEntry.visible'] = true;
    $conditions['AccountingEntry.accounting_book_id'] = 3;
    // search conditions

    $company = $this->Global->Settings('cooperative_name');
    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'AccountingEntry.date LIKE'         => "%" . fdate($search, 'Y-m-d') . "%",
        'AccountingEntry.code LIKE'         => "%$search%",
        'AccountingEntry.amount LIKE'       => "%$search%",
        'AccountingEntry.explanation LIKE'  => "%$search%",
        'Member.code LIKE'                  => "%$search%",
        'Member.firstName LIKE'             => "%$search%",
        'Member.lastName LIKE'              => "%$search%",
        'Member.middleName LIKE'            => "%$search%"
      );
    }

    if (isset($this->request->query['date'])) {
      $search_date = $this->request->query['date'];
      $conditions['AccountingEntry.date'] = $search_date;
    }

    // advance search
    if (isset($this->request->query['startDate'])) {
      $conditions['AccountingEntry.date >='] = $this->request->query['startDate'];
      $conditions['AccountingEntry.date <='] = $this->request->query['endDate'];
    }

    $yes = $this->AccountingEntry->find('first', array(
      'contain' => array(
        'Member'
      ),
      'fields' => array(
        'SUM(AccountingEntry.amount) as ctotal'
      ),
      'conditions' => $conditions,
      'conditions[' or ']' => array(
        'AccountingEntry.date LIKE' => "%" . $time . "%"
      )
    ));


    $tmpData     = $this->AccountingEntry->find(
      'all',
      array(
        'contain' => array(
          'Member',
        ),
        'conditions' => $conditions,
        'order'      => array(
          'AccountingEntry.code' => 'ASC',
        )
      )
    );
    $account_codes = array();
    $total = 0;
    $bank_debit_pura = array();
    $bank_debit_land = array();
    $x = 0;
    $deposit_debit_pura = 0;
    $deposit_debit_land = 0;
    $deposit_credit = 0;
    $collection_debit_total = 0;

    foreach ($tmpData as $key => $data) {
      $accountsubs = $this->AccountingEntrySub->find('all', array(
        'conditions' => array(
          'visible' => true,
          'accounting_entry_id' => $data['AccountingEntry']['id'],
        ),
        'fields' => array(
          'AccountingEntrySub.accounting_entry_id',
          'AccountingEntrySub.credit',
          'AccountingEntrySub.debit',
          'AccountingEntrySub.account_id',
        )
      ));
      $single_credit_code = array();
      $credit = array();
      $debit = 0;
      $debit_code = '';
      $credit_code = '';
      $bank_credit_pura = 0;
      $bank_credit_land = 0;
      $bank_debit_pura = 0;
      $bank_debit_land = 0;

      foreach ($accountsubs as $subs) {
        $subs = $subs['AccountingEntrySub'];
        if ($subs['credit'] > 0 && $subs['account_id'] != 350 && $subs['account_id'] != 349) {
          $single_credit_code[] = array(
            'code' => $subs['account_id'],
            'credit' => $subs['credit'],
          );
          $credit[] = array(
            'credit' => $subs['credit']
          );
          $credit_code = $subs['account_id'];
          $account_codes[] = array(
            'codes' => $credit_code,
            'credits' => $subs['credit'],
          );
        }

        if ($subs['account_id'] == '349' && $subs['debit']) {
          $bank_debit_pura = $subs['debit'];
          $bank = $this->AccountingEntrySub->find('all', array(
            'conditions' => array(
              'accounting_entry_id' => $subs['accounting_entry_id'],
              'account_id !=' => $subs['account_id']
            )
          ));
          foreach ($bank as $credits) {
            $credits = $credits['AccountingEntrySub'];
            $bank_credit_pura = $credits['credit'];
          }
        }

        if ($subs['account_id'] == '350' && $subs['debit']) {
          $bank_debit_land = $subs['debit'];
          $bank = $this->AccountingEntrySub->find('all', array(
            'conditions' => array(
              'accounting_entry_id' => $subs['accounting_entry_id'],
              'account_id !=' => $subs['account_id']
            )
          ));
          foreach ($bank as $credits) {
            $credits = $credits['AccountingEntrySub'];
            $bank_credit_land = $credits['credit'];
          }
        }
      }

      $total_bank_credit = $bank_credit_land + $bank_credit_pura;
      $deposit_debit_pura += $bank_debit_pura;
      $deposit_debit_land += $bank_debit_land;
      $collection_debit_total += $data['AccountingEntry']['amount'];
      $deposit_credit = $deposit_credit + $bank_credit_land + $bank_credit_pura;

      $tmpData[$key] = array(
        'counter'     => $x,
        'entry_id'    => $data['AccountingEntry']['id'],
        'date'        =>  $data['AccountingEntry']['date'],
        'code'        =>  $data['AccountingEntry']['code'],
        'passbook'        =>  $data['Member']['code'],
        'name'        =>  $data['Member']['full_name'],
        'explanation'        =>  $data['AccountingEntry']['explanation'],
        'amount'        =>  $data['AccountingEntry']['amount'],
        'credit' => $credit,
        'credit_code' => $credit_code,
        'bank_credit' => $total_bank_credit,
        'bank_debit_pura' => $bank_debit_pura,
        'bank_debit_land' => $bank_debit_land,
        'single_credit_code' => $single_credit_code,
      );
      $total +=  $data['AccountingEntry']['amount'];
      $x = $x + 1;
    }

    $account_codes = unique_multidim_array($account_codes, 'codes');

    $account_counter = count($account_codes);

    $acc_code = array();
    foreach ($account_codes as $codes) {
      $account_code = $this->Account->find('all', array(
        'conditions' => array(
          'visible' => true,
          'id' => $codes['codes'],
        )
      ));

      foreach ($account_code as $code) {
        $real_code = $code['Account']['name'];
      }
      $acc_codes[] = array(
        'codes' => $real_code,
      );
    }

    $book = $this->AccountingBook->findById(3);

    if (isset($search_date)) {
      $date = fdate($search_date, 'M d, Y');
    } elseif (isset($this->request->query['startDate'])) {
      $date = fdate($this->request->query['startDate'], 'F d, Y') . ' - ' . fdate($this->request->query['endDate'], 'F d, Y');
    }

    $amounts = array();
    foreach ($tmpData as $data) {

      foreach ($account_codes as $codes) {
        $amount = 0;
        $result = $this->AccountingEntrySub->find('first', array(
          'conditions' => array(
            'visible' => true,
            'account_id' => $codes['codes'],
            'accounting_entry_id' => $data['entry_id']
          )
        ));
        if ($result) $amount = $result['AccountingEntrySub']['credit'];

        $amounts[] = array(
          'credit' => $amount
        );
      }
    }
    if ($amounts != null) {
      $amounts = array_chunk($amounts, $account_counter);
    }
    $tmp_counter = count($tmpData);
    $counter = 0;

    $indicator = 0;
    while ($indicator < $account_counter) {
      $total_amounts[$indicator] = 0;
      $indicator = $indicator + 1;
    }

    while ($counter < $tmp_counter) {
      $y = 0;
      while ($y < $account_counter) {
        $total_amounts[$y] = (int)$total_amounts[$y] + (int)$amounts[$counter][$y]['credit'];
        $y = $y + 1;
      }
      $counter = $counter + 1;
    }
    $response = array(

      'response' => true,
      'total' => $total,
      'date'  => @$date,
      'yes'   => $yes[0]['ctotal'],
      'result' => $tmpData,
      'year'  => $time,
      'accounting_book' => $book['AccountingBook']['name'],
      'account_codes' => $account_codes,
      'real_codes' => @$acc_codes,
      'account_counter' => $account_counter,
      'amounts' => @$amounts,
      'company' => $company,
      'collection_debit_total' => $collection_debit_total,
      'deposit_debit_pura' => $deposit_debit_pura,
      'deposit_debit_land' => $deposit_debit_land,
      'deposit_credit' => $deposit_credit,
      'collection_credit' => @$total_amounts,
    );
    $this->set(compact('response'));
  }

  public function patronage()
  {
    $this->PatronageRefund->recursive = 0;

    $income = new IncomeStatementsController;
    $income->constructClasses();
    $net_incomes = $income->index(array('date' => date('Y-m-d')));
    $net_incomes = $net_incomes['total']['netIncome'];
    $patronage_percent = floatval(Set::extract('0.income_factors.percentage', $this->PatronageRefund->query("SELECT percentage FROM income_factors where id = 1")));
    $patronage_fund = $net_incomes * ($patronage_percent / 100);
    $total = array_sum(Set::extract('{n}.Member.total_paid', $this->PatronageRefund->query($this->PatronageRefund->totalAll())));
    $per_unit = $patronage_fund / $total;

    $loan_types = Set::extract('{n}.loan_types', $this->PatronageRefund->query("SELECT id,name FROM loan_types where visible = true"));
    $members = Set::extract('{n}.Member', $this->PatronageRefund->query($this->PatronageRefund->getAll(array('per_unit' => $per_unit))));

    $datas = array(
      'year'       => date('Y'),
      'netincome'  => @$net_incomes,
      'patro_rate' => $patronage_percent,
      'patro_fund' => $patronage_fund,
      'total_paid' => $total,
      'per_unit'   => $per_unit,
      'types'      => $loan_types,
      'members'    => $members
    );

    $this->set(compact('datas'));
  }

  public function cash_disbursements_journal()
  {

    function unique_multidim_array($array, $key)
    {
      $temp_array = array();
      $i = 0;
      $key_array = array();
      $x = 0;
      foreach ($array as $val) {
        if (!in_array($val[$key], $key_array)) {
          $key_array[$i] = $val[$key];
          $temp_array[$x] = $val;
          $x++;
        }
        $i++;
      }
      return $temp_array;
    }

    // default page 1
    $time = date('Y');
    $conditions = array();
    $conditions['AccountingEntry.visible'] = true;
    $conditions['AccountingEntry.accounting_book_id'] = 2;
    // search conditions

    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'AccountingEntry.date LIKE'         => "%" . fdate($search, 'Y-m-d') . "%",
        'AccountingEntry.code LIKE'         => "%$search%",
        'AccountingEntry.amount LIKE'       => "%$search%",
        'AccountingEntry.explanation LIKE'  => "%$search%",
        'Member.code LIKE'                  => "%$search%",
        'Member.firstName LIKE'             => "%$search%",
        'Member.lastName LIKE'              => "%$search%",
        'Member.middleName LIKE'            => "%$search%"
      );
    }

    if (isset($this->request->query['date'])) {
      $search_date = $this->request->query['date'];
      $conditions['AccountingEntry.date'] = $search_date;
    }

    // advance search
    if (isset($this->request->query['startDate'])) {
      $conditions['AccountingEntry.date >='] = $this->request->query['startDate'];
      $conditions['AccountingEntry.date <='] = $this->request->query['endDate'];
    }

    $yes = $this->AccountingEntry->find('first', array(
      'contain' => array(
        'Member'
      ),
      'fields' => array(
        'SUM(AccountingEntry.amount) as ctotal'
      ),
      'conditions' => $conditions,
      'conditions[' or ']' => array(
        'AccountingEntry.date LIKE' => "%" . $time . "%"
      )
    ));
    // paginate data
    $tmpData = $this->AccountingEntry->find(
      'all',
      array(
        'contain' => array(
          'Member',
        ),
        'conditions' => $conditions,
        'order'      => array(
          'AccountingEntry.code' => 'ASC',
        )
      )
    );
    $account_codes = array();
    $account_codes_debit = array();
    $total = 0;
    $x = 0;
    foreach ($tmpData as $key => $data) {
      $accountsubs = $this->AccountingEntrySub->find('all', array(
        'conditions' => array(
          'visible' => true,
          'accounting_entry_id' => $data['AccountingEntry']['id'],
          'account_id !=' => 0,
        ),
        'fields' => array(
          'AccountingEntrySub.accounting_entry_id',
          'AccountingEntrySub.credit',
          'AccountingEntrySub.debit',
          'AccountingEntrySub.account_id',
        )
      ));
      $credit = array();
      $debit = 0;
      $debit_code = '';
      $credit_code = '';

      foreach ($accountsubs as $subs) {
        $subs = $subs['AccountingEntrySub'];
        if ($subs['credit'] > 0) {
          $credit_code = $subs['account_id'];
          $account_codes[] = array(
            'codes' => $credit_code,
            'credits' => $subs['credit'],
          );
        }

        if ($subs['debit'] > 0) {
          $debit_code = $subs['account_id'];
          $account_codes_debit[] = array(
            'codes' => $debit_code,
            'debits' => $subs['debit'],
          );
        }
      }

      $tmpData[$key] = array(
        'counter'     => $x,
        'entry_id'    => $data['AccountingEntry']['id'],
        'date'        =>  $data['AccountingEntry']['date'],
        'code'        =>  $data['AccountingEntry']['code'],
        'passbook'        =>  $data['Member']['code'],
        'name'        =>  $data['Member']['full_name'],
        'explanation'        =>  $data['AccountingEntry']['explanation'],
        'amount'        =>  $data['AccountingEntry']['amount'],
        'credit' => $credit,
        'credit_code' => $credit_code,
      );
      $total +=  $data['AccountingEntry']['amount'];
      $x = $x + 1;
    }

    $account_codes = unique_multidim_array($account_codes, 'codes');
    $account_codes_debit = unique_multidim_array($account_codes_debit, 'codes');

    $account_counter = count($account_codes);
    $account_counter_debit = count($account_codes_debit);
    $acc_code = array();
    $acc_code_debit = array();
    foreach ($account_codes as $codes) {
      $account_code = $this->Account->find('all', array(
        'conditions' => array(
          'visible' => true,
          'id' => $codes['codes'],
        )
      ));

      foreach ($account_code as $code) {
        $real_code = $code['Account']['name'];
      }
      $acc_codes[] = array(
        'codes' => $real_code,
      );
    }

    foreach ($account_codes_debit as $codes) {
      $account_code = $this->Account->find('all', array(
        'conditions' => array(
          'visible' => true,
          'id' => $codes['codes'],
        )
      ));

      foreach ($account_code as $code) {
        $real_code = $code['Account']['name'];
      }
      $acc_codes_debit[] = array(
        'codes' => $real_code,
      );
    }


    $book = $this->AccountingBook->findById(3);

    if (isset($search_date)) {
      $date = fdate($search_date, 'M d, Y');
    } elseif (isset($this->request->query['startDate'])) {
      $date = fdate($this->request->query['startDate'], 'F d, Y') . ' - ' . fdate($this->request->query['endDate'], 'F d, Y');
    }

    $amounts = array();
    foreach ($tmpData as $data) {

      foreach ($account_codes as $codes) {
        $amount = 0;
        $result = $this->AccountingEntrySub->find('first', array(
          'conditions' => array(
            'visible' => true,
            'account_id' => $codes['codes'],
            'accounting_entry_id' => $data['entry_id']
          )
        ));
        if ($result) $amount = $result['AccountingEntrySub']['credit'];

        $amounts[] = array(
          'credit' => $amount
        );
      }
    }
    if ($amounts != null) {
      $amounts = array_chunk($amounts, $account_counter);
    }
    $tmp_counter = count($tmpData);
    $counter = 0;
    $indicator = 0;
    while ($indicator < $account_counter) {
      $total_amounts[$indicator] = 0;
      $indicator = $indicator + 1;
    }

    while ($counter < $tmp_counter) {
      $y = 0;
      while ($y < $account_counter) {
        $total_amounts[$y] = (int)$total_amounts[$y] + (int)$amounts[$counter][$y]['credit'];
        $y = $y + 1;
      }
      $counter = $counter + 1;
    }

    $amounts_debit = array();
    foreach ($tmpData as $data) {

      foreach ($account_codes_debit as $codes) {
        $amount = 0;
        $result = $this->AccountingEntrySub->find('first', array(
          'conditions' => array(
            'visible' => true,
            'account_id' => $codes['codes'],
            'accounting_entry_id' => $data['entry_id']
          )
        ));
        if ($result) $amount = $result['AccountingEntrySub']['debit'];

        $amounts_debit[] = array(
          'debit' => $amount
        );
      }
    }
    if ($amounts_debit != null) {
      $amounts_debit = array_chunk($amounts_debit, $account_counter_debit);
    }

    $tmp_counter = count($tmpData);
    $counter = 0;
    $indicator = 0;
    while ($indicator < $account_counter_debit) {
      $total_amounts_debit[$indicator] = 0;
      $indicator = $indicator + 1;
    }
    while ($counter < $tmp_counter) {
      $y = 0;
      while ($y < $account_counter_debit) {
        $total_amounts_debit[$y] = (int)$total_amounts_debit[$y] + (int)$amounts_debit[$counter][$y]['debit'];
        $y = $y + 1;
      }
      $counter = $counter + 1;
    }

    $company = $this->Global->Settings('cooperative_name');
    $response = array(
      'response' => true,
      'total' => $total,
      'date'  => @$date,
      'yes'   => $yes[0]['ctotal'],
      'result' => $tmpData,
      'year'  => $time,
      'accounting_book' => $book['AccountingBook']['name'],
      'account_codes' => $account_codes,
      'real_codes' => @$acc_codes,
      'account_counter' => $account_counter,
      'amounts' => $amounts,
      'account_codes_debit' => $account_codes_debit,
      'account_counter_debit' => $account_counter_debit,
      'real_codes_debit' => @$acc_codes_debit,
      'amount_debit' => $amounts_debit,
      'company' => $company,
      'total_credit' => @$total_amounts,
      'total_debit' => @$total_amounts_debit,
    );
    $this->set(compact('response'));
  }

  public function check_disbursements_journal()
  {

    function unique_multidim_array($array, $key)
    {
      $temp_array = array();
      $i = 0;
      $key_array = array();
      $x = 0;
      foreach ($array as $val) {
        if (!in_array($val[$key], $key_array)) {
          $key_array[$i] = $val[$key];
          $temp_array[$x] = $val;
          $x++;
        }
        $i++;
      }
      return $temp_array;
    }

    // default page 1
    $time = date('Y');
    $conditions = array();
    $conditions['AccountingEntry.visible'] = true;
    $conditions['AccountingEntry.accounting_book_id'] = 6;
    // search conditions

    if (isset($this->request->query['search'])) {
      $search = $this->request->query['search'];
      $conditions['OR'] = array(
        'AccountingEntry.date LIKE'         => "%" . fdate($search, 'Y-m-d') . "%",
        'AccountingEntry.code LIKE'         => "%$search%",
        'AccountingEntry.amount LIKE'       => "%$search%",
        'AccountingEntry.explanation LIKE'  => "%$search%",
        'Member.code LIKE'                  => "%$search%",
        'Member.firstName LIKE'             => "%$search%",
        'Member.lastName LIKE'              => "%$search%",
        'Member.middleName LIKE'            => "%$search%"
      );
    }

    if (isset($this->request->query['date'])) {
      $search_date = $this->request->query['date'];
      $conditions['AccountingEntry.date'] = $search_date;
    }

    // advance search
    if (isset($this->request->query['startDate'])) {
      $conditions['AccountingEntry.date >='] = $this->request->query['startDate'];
      $conditions['AccountingEntry.date <='] = $this->request->query['endDate'];
    }

    $yes = $this->AccountingEntry->find('first', array(
      'contain' => array(
        'Member'
      ),
      'fields' => array(
        'SUM(AccountingEntry.amount) as ctotal'
      ),
      'conditions' => $conditions,
      'conditions[' or ']' => array(
        'AccountingEntry.date LIKE' => "%" . $time . "%"
      )
    ));
    // paginate data
    $tmpData = $this->AccountingEntry->find(
      'all',
      array(
        'contain' => array(
          'Member',
        ),
        'conditions' => $conditions,
        'order'      => array(
          'AccountingEntry.code' => 'ASC',
        )
      )
    );
    $account_codes = array();
    $account_codes_debit = array();
    $total = 0;
    $x = 0;
    foreach ($tmpData as $key => $data) {
      $accountsubs = $this->AccountingEntrySub->find('all', array(
        'conditions' => array(
          'visible' => true,
          'accounting_entry_id' => $data['AccountingEntry']['id'],
          'account_id !=' => 0,
        ),
        'fields' => array(
          'AccountingEntrySub.accounting_entry_id',
          'AccountingEntrySub.credit',
          'AccountingEntrySub.debit',
          'AccountingEntrySub.account_id',
        )
      ));
      $credit = array();
      $debit = 0;
      $debit_code = '';
      $credit_code = '';

      foreach ($accountsubs as $subs) {
        $subs = $subs['AccountingEntrySub'];
        if ($subs['credit'] > 0) {
          $credit_code = $subs['account_id'];
          $account_codes[] = array(
            'codes' => $credit_code,
            'credits' => $subs['credit'],
          );
        }

        if ($subs['debit'] > 0) {
          $debit_code = $subs['account_id'];
          $account_codes_debit[] = array(
            'codes' => $debit_code,
            'debits' => $subs['debit'],
          );
        }
      }

      $tmpData[$key] = array(
        'counter'     => $x,
        'entry_id'    => $data['AccountingEntry']['id'],
        'date'        =>  $data['AccountingEntry']['date'],
        'code'        =>  $data['AccountingEntry']['code'],
        'passbook'        =>  $data['Member']['code'],
        'name'        =>  $data['Member']['full_name'],
        'explanation'        =>  $data['AccountingEntry']['explanation'],
        'amount'        =>  $data['AccountingEntry']['amount'],
        'credit' => $credit,
        'credit_code' => $credit_code,
      );
      $total +=  $data['AccountingEntry']['amount'];
      $x = $x + 1;
    }

    $account_codes = unique_multidim_array($account_codes, 'codes');
    $account_codes_debit = unique_multidim_array($account_codes_debit, 'codes');

    $account_counter = count($account_codes);
    $account_counter_debit = count($account_codes_debit);
    $acc_code = array();
    $acc_code_debit = array();
    foreach ($account_codes as $codes) {
      $account_code = $this->Account->find('all', array(
        'conditions' => array(
          'visible' => true,
          'id' => $codes['codes'],
        )
      ));

      foreach ($account_code as $code) {
        $real_code = $code['Account']['name'];
      }
      $acc_codes[] = array(
        'codes' => $real_code,
      );
    }

    foreach ($account_codes_debit as $codes) {
      $account_code = $this->Account->find('all', array(
        'conditions' => array(
          'visible' => true,
          'id' => $codes['codes'],
        )
      ));

      foreach ($account_code as $code) {
        $real_code = $code['Account']['name'];
      }
      $acc_codes_debit[] = array(
        'codes' => $real_code,
      );
    }


    $book = $this->AccountingBook->findById(3);

    if (isset($search_date)) {
      $date = fdate($search_date, 'M d, Y');
    } elseif (isset($this->request->query['startDate'])) {
      $date = fdate($this->request->query['startDate'], 'F d, Y') . ' - ' . fdate($this->request->query['endDate'], 'F d, Y');
    }

    $amounts = array();
    foreach ($tmpData as $data) {

      foreach ($account_codes as $codes) {
        $amount = 0;
        $result = $this->AccountingEntrySub->find('first', array(
          'conditions' => array(
            'visible' => true,
            'account_id' => $codes['codes'],
            'accounting_entry_id' => $data['entry_id']
          )
        ));
        if ($result) $amount = $result['AccountingEntrySub']['credit'];

        $amounts[] = array(
          'credit' => $amount
        );
      }
    }

    if ($amounts != null) {
      $amounts = array_chunk($amounts, $account_counter);
    }
    $tmp_counter = count($tmpData);
    $counter = 0;
    $indicator = 0;
    while ($indicator < $account_counter) {
      $total_amounts[$indicator] = 0;
      $indicator = $indicator + 1;
    }

    while ($counter < $tmp_counter) {
      $y = 0;
      while ($y < $account_counter) {
        $total_amounts[$y] = (int)$total_amounts[$y] + (int)$amounts[$counter][$y]['credit'];
        $y = $y + 1;
      }
      $counter = $counter + 1;
    }

    $amounts_debit = array();
    foreach ($tmpData as $data) {

      foreach ($account_codes_debit as $codes) {
        $amount = 0;
        $result = $this->AccountingEntrySub->find('first', array(
          'conditions' => array(
            'visible' => true,
            'account_id' => $codes['codes'],
            'accounting_entry_id' => $data['entry_id']
          )
        ));
        if ($result) $amount = $result['AccountingEntrySub']['debit'];

        $amounts_debit[] = array(
          'debit' => $amount
        );
      }
    }
    if ($amounts_debit != null) {
      $amounts_debit = array_chunk($amounts_debit, $account_counter_debit);
    }
    $tmp_counter = count($tmpData);
    $counter = 0;
    $indicator = 0;
    while ($indicator < $account_counter_debit) {
      $total_amounts_debit[$indicator] = 0;
      $indicator = $indicator + 1;
    }

    while ($counter < $tmp_counter) {
      $y = 0;
      while ($y < $account_counter_debit) {
        $total_amounts_debit[$y] = (int)$total_amounts_debit[$y] + (int)$amounts_debit[$counter][$y]['debit'];
        $y = $y + 1;
      }
      $counter = $counter + 1;
    }

    $company = $this->Global->Settings('cooperative_name');
    $response = array(
      'response' => true,
      'total' => $total,
      'date'  => @$date,
      'yes'   => $yes[0]['ctotal'],
      'result' => $tmpData,
      'year'  => $time,
      'accounting_book' => $book['AccountingBook']['name'],
      'account_codes' => $account_codes,
      'real_codes' => @$acc_codes,
      'account_counter' => $account_counter,
      'amounts' => $amounts,
      'account_codes_debit' => $account_codes_debit,
      'account_counter_debit' => $account_counter_debit,
      'real_codes_debit' => @$acc_codes_debit,
      'amount_debit' => $amounts_debit,
      'company' => $company,
      'total_debit' => @$total_amounts,
      'total_credit' => @$total_amounts_debit,
    );
    $this->set(compact('response'));
  }
}
