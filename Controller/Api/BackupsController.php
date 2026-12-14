<?php
// libi controller
App::uses('AppController', 'Controller');

ob_start();

class BackupsController extends AppController {

  public $components = array('Paginator', 'RequestHandler');

  public $uses = array('Backup','BackupFile', 'BackupFileSub', 'UserLog');

  public function beforeFilter() {

    parent::beforeFilter();

    $this->RequestHandler->ext = 'json';

  }


  public function index() {

    // default page 1

    $page = isset($this->request->query['page'])? $this->request->query['page'] : 1;

    $this->BackupFile->recursive = 0;

    $trigerred = 0;

    $search = " ";

    if (isset($this->request->query['date'])) {

      $date = $this->request->query['date'];

      $search = " WHERE DATE(Backup.created) = '$date' ";

      $trigerred = 1;

    }  
      
    // Setting up paging parameters

    $this->paginate = array(

      'BackupFile'=>array('limit' => 25,

      'page'=>$page,

      'conditions'=> array('date'=>$search)));
     
    $response = array(

      'ok'         => true,

      'datas'       => Set::extract('{n}.Backup',$this->paginate('BackupFile')),

      'paginator'  => $this->request->params['paging']['BackupFile']

    );

    $this->set(array(

      'response'   => @$response,

      '_serialize' => 'response'

    ));

    $this->loadModel('UserLog');

    if($trigerred == 0){

      $this->UserLog->addLogs('Back-up Manager', 'Index', ' ');

    }else{

      $this->UserLog->addLogs('Back-up Manager', 'Search', ' ');

    }
    
  }
  public function view($id = null){
    
    $data = $this->BackupFile->find('first',array(

        'contain' => array(

          'BackupFileSub' => array(

            'conditions' => array(

              'BackupFileSub.visible' => true

            ),

          ),

        ),

      'conditions' => array(

        'BackupFile.id' => $id,

      )

    ));

    $data['BackupFile']['created'] = !is_null($data['BackupFile']['created'])? date('m/d/Y', strtotime($data['BackupFile']['created'])):null;
    // 

    if(!empty($data['BackupFileSub'])){

      foreach($data['BackupFileSub'] as $key => $sub){

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . @$sub['filename'];

        $data['BackupFileSub'][$key]['src'] = $filePath;

      }

    }


    $response = array(

      'ok'    =>true,

      'msg'   =>'View!.',

      'data'  =>$data,

    );

    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));
  }


  public function export($id = null) {

    $sub = $this->BackupFileSub->find('first', array(

      'conditions' => array(

        'BackupFileSub.visible' => true,

        'BackupFileSub.backup_file_id' => $id

      ),

      'order' => array(

        'BackupFileSub.batch' => 'DESC'

      )

    ));

    if(!empty($sub)){

      if($sub['BackupFileSub']['batch'] == 1){

        $db = ConnectionManager::getDataSource('default');

        $dbName = $db->config['database'];

        $allTables = $db->listSources();

        // Filter the tables to be exported by excluding the specified tables
        // $tablesToExport = array('accepteance_and_inspection_reports', 'acceptance_and_inspection_report_subs', 'accomplishment_reports', 'accomplishment_report_images', 'accomplishment_report_subs', 'accounting_entries', 'accounting_entry_subs', 'accounts', 'activities', 'agency_level_awards', 'agency_level_award_beneficiaries', 'agency_level_award_beneficiary_subs', 'agency_level_award_nominations', 'agency_level_award_nomination_requirements');
        $tablesToExport = array(
          'activities',
          'agency_level_award_beneficiaries',
          'agency_level_award_beneficiary_subs',
          'agency_level_award_nomination_requirements',
          'acceptance_and_inspection_report_subs',
          'acceptance_and_inspection_reports',
          'accomplishment_report_images',
          'accomplishment_report_subs',
          'accomplishment_reports',
         );

        // Generate a temporary SQL dump file
        $exportFileName = $dbName.'_2_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 2,

          'filename'  => $exportFileName,

        ));

        // Generate SQL dump statements for the selected tables

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          $sqlDump .= "-- Structure de la table `$table`\n";

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if ($value === '') {

                $values[] = 'NULL';

              } else {

                $values[] = "'" . addslashes($value) . "'";

              }

            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Rest of your code for sending the exported file as a download

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 2){

        $db = ConnectionManager::getDataSource('default');

        $dbName = $db->config['database'];

        $allTables = $db->listSources();

        // Filter the tables to be exported by excluding the specified tables
        // $tablesToExport = array('agency_level_award_nomination_rewards', 'agency_level_award_nomination_subs', 'agency_level_award_nomination_sub_images', 'agency_level_award_requirements', 'agency_level_award_rewards', 'allowances', 'allowance_subs', 'application_leaves','attendances','authority_to_render_overtimes', 'backup_files','backup_file_subs');
        $tablesToExport = array(
          'agency_level_award_nomination_rewards',
          'agency_level_award_nomination_sub_images',
          'agency_level_award_nomination_subs',
          'agency_level_award_nominations',
          'agency_level_award_requirements',
          'agency_level_award_rewards',
          'agency_level_awards',
          'application_leaves',
          'approval_applicants',
          'attendances',
          'agency_level_award_nomination_requirements'

          );
        // Generate a temporary SQL dump file
        $exportFileName = $dbName.'_3_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 3,

          'filename'  => $exportFileName,

        ));

        // Generate SQL dump statements for the selected tables

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          $sqlDump .= "-- Structure de la table `$table`\n";

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if ($value === '') {

                $values[] = 'NULL';

              } else {

                $values[] = "'" . addslashes($value) . "'";

              }

            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Rest of your code for sending the exported file as a download

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 3){

        $db = ConnectionManager::getDataSource('default');
      
        $filterConditions = "WHERE visible = true"; 
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'authority_to_render_overtimes',
          'bank_account_images',
          'bank_accounts',
          'beginning_balance_subs',
          'bonus_subs',
          'bonuses',
          'branches',
          'build_opcr_records',
          'build_opcr_strategies',
          'build_opcr_supports'
       );
        // $tablesToExport = array('daily_time_record_employees');

        $exportFileName = $dbName.'_4_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 4,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");
          
          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table $filterConditions");
          
          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";
              
              if ($value != "") {

                $values[] = "'" . addslashes($value) . "'";

              } else {

                $values[] = "NULL";

              }

            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 4){
        
        $db = ConnectionManager::getDataSource('default');

        $filterConditions = "WHERE visible = true"; 
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'build_opcrs',
          'calendar_activities',
          'calendar_activity_subs',
          'canvass_subs',
          'canvasses',
          'casual_images',
          'categories',
          'category_descriptions',
          'category_types',
          'civil_statuses'
        );
        // $tablesToExport = array('daily_time_record_subs', 'daily_time_record_imports', 'daily_time_record_real_times');

        $exportFileName = $dbName.'_5_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 5,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");
          
          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table $filterConditions");
          
          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";
              
              if ($value != "") {

                $values[] = "'" . addslashes($value) . "'";

              } else {

                $values[] = "NULL";

              }

            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 5){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        // $tablesToExport = array('bank_accounts', 'bank_account_images','beginning_balance_subs','bonuses','bonus_subs','branches','build_opcrs','build_opcr_records','build_opcr_strategies','build_opcr_supports','calendar_activities','calendar_activity_subs', 'canvasses', 'casual_images','categories', 'category_descriptions','category_types');
              $tablesToExport = array(
          'compensatory_time_off_ars',
          'compensatory_time_off_images',
          'compensatory_time_off_subs',
          'competencies_maintenance_behaviours',
          'competencies_maintenances',
          'contract_service_images',
          'contract_services',
          'contractual_images',
          'coterminous_images',
          'cses'
        );

        $exportFileName = $dbName.'_6_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 6,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");
          
          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");
          
          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";
              
              if ($value != "") {

                $values[] = "'" . addslashes($value) . "'";

              } else {

                $values[] = "NULL";

              }

            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));


        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 6){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        // $tablesToExport = array('civil_statuses', 'compensatory_time_offs', 'compensatory_ime_off_ars', 'compensatory_time_off_images', 'compensatory_time_off_subs');
        $tablesToExport = array(
          'daily_time_record_imports',
          'daily_time_record_real_times',
          'daily_time_records',
          'deductions',
          'edit_access_periods',
          'emails',
          'employee_assignments',
          'employee_bonuses',
          'employee_childrens',
          'employee_file_adjustments'
        );

        $exportFileName = $dbName.'_7_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 7,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");
          
          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");
          
          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";
              
              if ($value != "") {

                $values[] = "'" . addslashes($value) . "'";

              } else {

                $values[] = "NULL";

              }

            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 7){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];

        // $tablesToExport = array('compentencies_maintenances', 'competencies_maintenance_behaviours', 'contractual_images','contract_services', 'contract_service_images', 'coterminuos_images', 'countries', 'cses', 'deductions', 'dtr_manual_entry_requests', 'edit_access_periods', 'emails', 'employees', 'employee_assignments', 'employee_bonuses', 'employee_childrens', 'employee_file_adjustments', 'employee_file_appointments', );
        $tablesToExport = array(
          'employee_file_appointments',
          'employee_file_assumptions',
          'employee_file_descriptions',
          'employee_file_designations',
          'employee_file_diplomas',
          'employee_file_disciplinaries',
          'employee_file_eligibilities',
          'employee_file_images',
          'employee_file_increments',
          'employee_file_marriages'
       );
        $exportFileName = $dbName.'_8_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 8,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");
          
          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";
              
              if ($value != "") {

                $values[] = "'" . addslashes($value) . "'";

              } else {

                $values[] = "NULL";

              }

            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 8){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];

        // $tablesToExport = array('payroll_record_subs');
        $tablesToExport = array(
          'employee_file_medicals',
          'employee_file_nbis',
          'employee_file_oaths',
          'employee_file_others',
          'employee_learnings',
          'employee_others',
          'employee_performances',
          'employee_positions',
          'employee_previous_employers',
          'employee_references'
        );      

        $exportFileName = $dbName.'_9_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 9,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");
          
          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");
          
          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";
              
              if ($value != "") {

                $values[] = "'" . addslashes($value) . "'";

              } else {

                $values[] = "NULL";

              }

            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 9){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        // $tablesToExport = array('real_times');
        $tablesToExport = array(
          'employee_salaries',
          'employee_seminars',
          'employee_services',
          'employee_trainings',
          'employee_voluntaries',
          'employment_certificates',
          'evaluation_sub_behaviours',
          'evaluation_subs',
          'evaluations'
        );
      

        $exportFileName = $dbName.'_10_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 10,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
              
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);

        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 10){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'factors',
          'functional_charts',
          'fund_clusters',
          'generation_salary_adjustments',
          'government_services',
          'holiday_managements',
          'incentive_beneficiaries',
          'incentive_beneficiary_subs',
          'incentive_images',
          'incentive_nomination_requirements'
        );

        $exportFileName = $dbName.'_11_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 11,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

      }elseif($sub['BackupFileSub']['batch'] == 11){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'incentive_nomination_rewards',
          'incentive_nomination_sub_images',
          'incentive_nomination_subs',
          'incentive_nominations',
          'incentive_requirements',
          'incentive_rewards',
          'incentives',
          'individual_plan_goals',
          'individual_plan_objectives',
          'individual_plans'
        );

        $exportFileName = $dbName.'_12_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 12,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 12){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'inventory_custodian_slip_subs',
          'inventory_custodian_slips',
          'investment_program_subs',
          'investment_programs',
          'ipcr_goals',
          'ipcr_objective_subs',
          'ipcr_objectives',
          'ipcr_support_functions',
          'ipcrs',
          'item_categories'
        );

        $exportFileName = $dbName.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 13,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 13){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'job_description_subs',
          'job_descriptions',
          'job_order_images',
          'learning_developments',
          'learning_seminars',
          'leave_cancellation_requests',
          'leave_credit_types',
          'leave_permit_applications',
          'leave_stations',
          'leave_without_pays'

        );

        $exportFileName = $dbName.'_14_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 14,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 14){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'leaves',
        'loan_types',
        'locator_slips',
        'national_award_beneficiaries',
        'national_award_beneficiary_subs',
        'national_award_images',
        'national_award_nomination_requirements',
        'national_award_nomination_rewards',
        'national_award_nomination_sub_images',
        'national_award_nomination_subs'

        );

        $exportFileName = $dbName.'_15_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 15,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 15){ 

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'national_award_nominations',
          'national_award_requirements',
          'national_award_rewards',
          'national_awards',
          'official_travel_requests',
          'online_job_applicant_employers',
          'online_job_applicant_images',
          'online_job_applicant_pds',
          'online_job_applicants',
          'opcr_developments'

        );

        $exportFileName = $dbName.'_16_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 16,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 16){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'opcr_record_subs',
          'opcr_records',
          'opcr_strategies',
          'opcr_support_subs',
          'opcr_supports',
          'opcrs',
          'organization_plan_developments',
          'organization_plan_strategies',
          'organization_plans',
          'organizational_charts'

       );

        $exportFileName = $dbName.'_17_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 17,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 17){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'outsource_images',
          'pag_ibigs',
          'pass_slips',
          'pay_types',
          'payroll_record_allowances',
          'payroll_records',
          'payroll_requests',
          'pcc_subs',
          'pccs',
          'pds_requests'

            );

              $exportFileName = $dbName.'_18_'.date('m_d_Y').'.sql';

              $this->BackupFileSub->create();

              $this->BackupFileSub->save(array(

                'backup_file_id' => $id,

                'batch' => 11,

                'filename'  => $exportFileName,

              ));

              $sqlDump = '';

              foreach ($tablesToExport as $table) {

                $sqlDump .= "-- Structure de la table `$table`\n";

                $tableInfo = $db->query("SHOW CREATE TABLE $table");

                if (isset($tableInfo[0][0]['Create'])) {

                  $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

                }

                $sqlDump .= "-- entrees dans la table `$table`\n";

                $data = $db->query("SELECT * FROM $table");

                foreach ($data as $row) {

                  $columns = array();

                  $values = array();

                  foreach ($row[$table] as $column => $value) {

                    $columns[] = "`$column`";

                    if($value != ""){

                      $values[] = "'" . addslashes($value) . "'";

                    }else{

                      $values[] = "NULL";

                    }
                      
                  }

                  $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

                }

                $sqlDump .= "\n";

              }

              if (!file_exists('uploads')) {

                mkdir('uploads');

              }

              if (!file_exists('uploads/sql_dump')) {

                mkdir('uploads/sql_dump');

              }

              // Directory where you want to save the file
              $baseDirectory = 'uploads/sql_dump';

              $batchDirectory = "$baseDirectory/$id";

              if (!file_exists($batchDirectory)) {

                mkdir($batchDirectory);

              }

              $destination = "$batchDirectory/$exportFileName";

              // Save the SQL dump to the file
              file_put_contents($destination, $sqlDump);

              // Set headers to send the exported file as a download
              header('Content-Type: application/download');

              header('Content-Disposition: attachment; filename=' . $exportFileName);

              header("Content-Length: " . filesize($destination));

              // Open the file, send it to the user, and close the file
              $fp = fopen($destination, "r");

              fpassthru($fp);
              
              fclose($fp);

              ob_end_flush();

            }
      elseif($sub['BackupFileSub']['batch'] == 18){

              $db = ConnectionManager::getDataSource('default');
              $dbName = $db->config['database'];
              $tablesToExport = array(
              'performance_managements',
              'philhealths',
              'plantilla_divisions',
              'plantilla_personel_subs',
              'plantilla_personels',
              'plantilla_personnel_images',
              'plantilla_salary_schedules',
              'plantilla_sections',
              'plantilla_services'

          );

            $exportFileName = $dbName.'_19_'.date('m_d_Y').'.sql';

            $this->BackupFileSub->create();

            $this->BackupFileSub->save(array(

              'backup_file_id' => $id,

              'batch' => 18,

              'filename'  => $exportFileName,

            ));

            $sqlDump = '';

            foreach ($tablesToExport as $table) {

              $sqlDump .= "-- Structure de la table `$table`\n";

              $tableInfo = $db->query("SHOW CREATE TABLE $table");

              if (isset($tableInfo[0][0]['Create'])) {

                $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

              }

              $sqlDump .= "-- entrees dans la table `$table`\n";

              $data = $db->query("SELECT * FROM $table");

              foreach ($data as $row) {

                $columns = array();

                $values = array();

                foreach ($row[$table] as $column => $value) {

                  $columns[] = "`$column`";

                  if($value != ""){

                    $values[] = "'" . addslashes($value) . "'";

                  }else{

                    $values[] = "NULL";

                  }
                    
                }

                $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

              }

              $sqlDump .= "\n";

            }

            if (!file_exists('uploads')) {

              mkdir('uploads');

            }

            if (!file_exists('uploads/sql_dump')) {

              mkdir('uploads/sql_dump');

            }

            // Directory where you want to save the file
            $baseDirectory = 'uploads/sql_dump';

            $batchDirectory = "$baseDirectory/$id";

            if (!file_exists($batchDirectory)) {

              mkdir($batchDirectory);

            }

            $destination = "$batchDirectory/$exportFileName";

            // Save the SQL dump to the file
            file_put_contents($destination, $sqlDump);

            // Set headers to send the exported file as a download
            header('Content-Type: application/download');

            header('Content-Disposition: attachment; filename=' . $exportFileName);

            header("Content-Length: " . filesize($destination));

            // Open the file, send it to the user, and close the file
            $fp = fopen($destination, "r");

            fpassthru($fp);
            
            fclose($fp);

            ob_end_flush();

          }
      elseif($sub['BackupFileSub']['batch'] == 19){

            $db = ConnectionManager::getDataSource('default');
            $dbName = $db->config['database'];
            $tablesToExport = array(
              'plantilla_units',
              'plantillas',
              'position_charts',
              'position_profilings',
              'positions',
              'profile_employers',
              'profile_images',
              'profile_learnings',
              'profile_pds',
              'profile_services'

          );

            $exportFileName = $dbName.'_20_'.date('m_d_Y').'.sql';

            $this->BackupFileSub->create();

            $this->BackupFileSub->save(array(

              'backup_file_id' => $id,

              'batch' => 20,

              'filename'  => $exportFileName,

            ));

            $sqlDump = '';

            foreach ($tablesToExport as $table) {

              $sqlDump .= "-- Structure de la table `$table`\n";

              $tableInfo = $db->query("SHOW CREATE TABLE $table");

              if (isset($tableInfo[0][0]['Create'])) {

                $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

              }

              $sqlDump .= "-- entrees dans la table `$table`\n";

              $data = $db->query("SELECT * FROM $table");

              foreach ($data as $row) {

                $columns = array();

                $values = array();

                foreach ($row[$table] as $column => $value) {

                  $columns[] = "`$column`";

                  if($value != ""){

                    $values[] = "'" . addslashes($value) . "'";

                  }else{

                    $values[] = "NULL";

                  }
                    
                }

                $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

              }

              $sqlDump .= "\n";

            }

            if (!file_exists('uploads')) {

              mkdir('uploads');

            }

            if (!file_exists('uploads/sql_dump')) {

              mkdir('uploads/sql_dump');

            }

            // Directory where you want to save the file
            $baseDirectory = 'uploads/sql_dump';

            $batchDirectory = "$baseDirectory/$id";

            if (!file_exists($batchDirectory)) {

              mkdir($batchDirectory);

            }

            $destination = "$batchDirectory/$exportFileName";

            // Save the SQL dump to the file
            file_put_contents($destination, $sqlDump);

            // Set headers to send the exported file as a download
            header('Content-Type: application/download');

            header('Content-Disposition: attachment; filename=' . $exportFileName);

            header("Content-Length: " . filesize($destination));

            // Open the file, send it to the user, and close the file
            $fp = fopen($destination, "r");

            fpassthru($fp);
            
            fclose($fp);

            ob_end_flush();

          }
      elseif($sub['BackupFileSub']['batch'] == 20){

            $db = ConnectionManager::getDataSource('default');
            $dbName = $db->config['database'];
            $tablesToExport = array(
            'promotions',
            'property_acknowledgement_receipt_subs',
            'property_acknowledgement_receipts',
            'ptwar_job_performances',
            'ptwar_kras_kpi_records',
            'ptwar_kras_kpis',
            'ptwar_performance_evaluation_jobs',
            'ptwar_performance_evaluation_records',
            'ptwar_performance_evaluations',
            'ptwar_rating_scales'

        );

        $exportFileName = $dbName.'_21_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 21,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

       }
      elseif($sub['BackupFileSub']['batch'] == 21){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'publication_vacant_position_images',
          'publication_vacant_positions',
          'purchase_order_subs',
          'purchase_orders',
          'purchase_request_subs',
          'purchase_requests',
          'purchases',
          'rater_build_ups',
          'remittance_repayments',
          'requisition_and_issuance_slip_subs'

        );

        $exportFileName = $dbName.'_22_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 22,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 22){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'requisition_and_issuance_slips',
          'resources',
          'retros',
          'rewards',
          'roles',
          'salaries',
          'salary_subs',
          'salary_tax_subs',
          'saln_childrens',
          'saln_entities'

        );

        $exportFileName = $dbName.'_23_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 23,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 23){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'saln_liabilities',
          'saln_personals',
          'saln_reals',
          'saln_relatives',
          'salns',
          'selection_processes',
          'seminars',
          'settings',
          'shortlisted_applicants',
          'signatories'

         );

        $exportFileName = $dbName.'_24_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 24,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 24){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'social_security_payments',
          'social_security_systems',
          'special_payroll_generations',
          'stock_subs',
          'stocks',
          'supplier_images',
          'suppliers',
          'tax_subs',
          'taxes',
          'tblcategories'

          );

        $exportFileName = $dbName.'_25_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 25,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      elseif($sub['BackupFileSub']['batch'] == 25){

        $db = ConnectionManager::getDataSource('default');
        $dbName = $db->config['database'];
        $tablesToExport = array(
          'tblcomments',
          'tblposts',
          'tblsubcategories',
          'tmp_employee_bonuses',
          'tmp_employee_childrens',
          'tmp_employee_learnings',
          'tmp_employee_others',
          'tmp_employee_pds',
          'tmp_employee_previous_employers',
          'tmp_employee_references'

         );

        $exportFileName = $dbName.'_26_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 26,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);

        ob_end_flush();

        }
      else {

        $db = ConnectionManager::getDataSource('default');

        $dbName = $db->config['database'];

        $tablesToExport = array(
          'users',
          'acceptance_and_inspection_report_subs',
          'acceptance_and_inspection_reports',
          'accomplishment_report_images',
          'accomplishment_report_subs',
          'accomplishment_reports',
          'accounts',
          'employment_statuses',
          'plantilla_offices',
          'plantilla_positions',
          'daily_time_record_employees',
          'daily_time_record_subs',
          'leave_credit_computations',
          'loans',
          'user_logs',
          'user_permissions',
          'employees'


        );

        $exportFileName = $dbName.'_1_'.date('m_d_Y').'.sql';

        $this->BackupFileSub->create();

        $this->BackupFileSub->save(array(

          'backup_file_id' => $id,

          'batch' => 1,

          'filename'  => $exportFileName,

        ));

        $sqlDump = '';

        foreach ($tablesToExport as $table) {

          $sqlDump .= "-- Structure de la table `$table`\n";

          $tableInfo = $db->query("SHOW CREATE TABLE $table");

          if (isset($tableInfo[0][0]['Create'])) {

            $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

          }

          $sqlDump .= "-- entrees dans la table `$table`\n";

          $data = $db->query("SELECT * FROM $table");

          foreach ($data as $row) {

            $columns = array();

            $values = array();

            foreach ($row[$table] as $column => $value) {

              $columns[] = "`$column`";

              if($value != ""){

                $values[] = "'" . addslashes($value) . "'";

              }else{

                $values[] = "NULL";

              }
                
            }

            $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

          }

          $sqlDump .= "\n";

        }

        if (!file_exists('uploads')) {

          mkdir('uploads');

        }

        if (!file_exists('uploads/sql_dump')) {

          mkdir('uploads/sql_dump');

        }

        // Directory where you want to save the file
        $baseDirectory = 'uploads/sql_dump';

        $batchDirectory = "$baseDirectory/$id";

        if (!file_exists($batchDirectory)) {

          mkdir($batchDirectory);

        }

        $destination = "$batchDirectory/$exportFileName";

        // Save the SQL dump to the file
        file_put_contents($destination, $sqlDump);

        // Set headers to send the exported file as a download
        header('Content-Type: application/download');

        header('Content-Disposition: attachment; filename=' . $exportFileName);

        header("Content-Length: " . filesize($destination));

        // Open the file, send it to the user, and close the file
        $fp = fopen($destination, "r");

        fpassthru($fp);
        
        fclose($fp);    

        ob_end_flush();

      }
      

    }
    else{
     
      // $tablesToExclude = array('daily_time_record_employees', 'daily_time_record_subs', 'leave_credit_computations', 'loans', 'loan_payments', 'payroll_record_deductions', 'payroll_record_subs', 'permissions', 'personal_deduction_subs', 'real_times', 'user_logs', 'user_permissions', 'backup_files', 'backup_file_subs', 'entries', 'tmp', 'tmp_entries', 'countries', 'employee_passwords', 'position_profiling_subs', 'leave_applications', 'employees', 'dtr_manual_entry_requests', 'allowance_subs', 'compensatory_time_offs', 'travel_order_applications', 'plantilla_positions', 'plantilla_personnels', 'personal_deductions', 'employee_pds', 'allowances', 'users', 'plantilla_items', 'leave_credits', 'accounting_entry_subs', 'accounting_entries', 'role_permissions');
    
      $db = ConnectionManager::getDataSource('default');
      $dbName = $db->config['database'];
      $tablesToExport = array(
        'accounts',
        'users',
        'employment_statuses',
        'plantilla_offices',
        'plantilla_positions',
        'daily_time_record_employees',
        'daily_time_record_subs',
        'leave_credit_computations',
        'loans',
        'user_logs',
        'user_permissions',
        'employees',
        'permissions',
        'backup_files',
        'backup_file_subs'
         );

      $exportFileName = $dbName.'_1_'.date('m_d_Y').'.sql';

      $this->BackupFileSub->create();

      $this->BackupFileSub->save(array(

        'backup_file_id' => $id,

        'batch' => 1,

        'filename'  => $exportFileName,

      ));

      $sqlDump = '';

      foreach ($tablesToExport as $table) {

        $sqlDump .= "-- Structure de la table `$table`\n";

        $tableInfo = $db->query("SHOW CREATE TABLE $table");

        if (isset($tableInfo[0][0]['Create'])) {

          $sqlDump .= $tableInfo[0][0]['Create'] . ";\n\n";

        }

        $sqlDump .= "-- entrees dans la table `$table`\n";

        $data = $db->query("SELECT * FROM $table");

        foreach ($data as $row) {

          $columns = array();

          $values = array();

          foreach ($row[$table] as $column => $value) {

            $columns[] = "`$column`";

            if($value != ""){

              $values[] = "'" . addslashes($value) . "'";

            }else{

              $values[] = "NULL";

            }
              
          }

          $sqlDump .= "INSERT INTO $table (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";

        }

        $sqlDump .= "\n";

      }

      if (!file_exists('uploads')) {

        mkdir('uploads');

      }

      if (!file_exists('uploads/sql_dump')) {

        mkdir('uploads/sql_dump');

      }

      // Directory where you want to save the file
      $baseDirectory = 'uploads/sql_dump';

      $batchDirectory = "$baseDirectory/$id";

      if (!file_exists($batchDirectory)) {

        mkdir($batchDirectory);

      }

      $destination = "$batchDirectory/$exportFileName";

      // Save the SQL dump to the file
      file_put_contents($destination, $sqlDump);

      // Set headers to send the exported file as a download
      header('Content-Type: application/download');

      header('Content-Disposition: attachment; filename=' . $exportFileName);

      header("Content-Length: " . filesize($destination));

      // Open the file, send it to the user, and close the file
      $fp = fopen($destination, "r");

      fpassthru($fp);
      
      fclose($fp);

      ob_end_flush();

    }

  }

  public function delete($id = null) {

    $data = $this->BackupFile->findById($id);

    if ($this->BackupFile->delete($id)) {

      unlink('uploads/sql_dump/'.$data['BackupFile']['filename']);

      $this->UserLog->addLogs('Back-up Manager', 'Delete');

      $response = array(

        'ok'   => true,

        'msg'  => 'Backup has been deleted'

      );

    } else {

      $response = array(

        'ok'  => false,

        'msg' => 'Backup cannot be deleted this time.'

      );

    }

    $this->set(array(

      'response'   => $response,

      '_serialize' => 'response',

    ));

  }
  public function download($id = null, $file = null){
    
    $this->autoRender = false; // Disable view rendering
    
    // Get the file path

    $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id .DS .$file;

    // Check if the file exists

    if (file_exists($filePath)) {

        $response = new CakeResponse();

        $response->file($filePath, [

            'download' => true,

            'name' => $file

        ]);

        
        return $response;

    } else {

        $this->Session->setFlash('File not found.');
        
    }

  }
  public function api_new($id = null){

    $this->BackupFile->create();

    $this->BackupFile->save(array(

      'date'  => date('Y-m-d'),

      'user_id' => session('id')

    ));

    

    $id = $this->BackupFile->getLastInsertId();

    $this->loadModel('UserLog');

    $this->UserLog->addLogs('Backup', 'Add');

    $response = array(

      'ok'   => true,

      'msg'  => 'New backup date has been created.',

      'data' => $id,

    );


    $this->set(array(

      'response'=>$response, 

      '_serialize'=>'response'

    ));

  }
  public function api_restore($id = null){

    $batch = $this->request->query['batch'];

    $db = ConnectionManager::getDataSource('default');

    $dbUsername = $db->config['login'];

    $dbPassword = $db->config['password'];

    $dbName = $db->config['database'];

    $sub = $this->BackupFileSub->find('first', array(

      'conditions' => array(

        'BackupFileSub.visible' => 1,

        'BackupFileSub.backup_file_id' => $id,

        'BackupFileSub.batch' => $batch

      )

    ));

    if($batch == 1){
      
      $tablesToExclude = array(
        'accounts',
        'users',
        'employment_statuses',
        'plantilla_offices',
        'plantilla_positions',
        'daily_time_record_employees',
        'daily_time_record_subs',
        'leave_credit_computations',
        'loans',
        'user_logs',
        'user_permissions',
        'employees',
        'permissions',
        'backup_files',
      );

      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();
     
  
      // $tablesToExclude = array(
      // 'activities',
      // 'agency_level_award_beneficiaries',
      // 'agency_level_award_beneficiary_subs',
      // 'agency_level_award_nomination_requirements'
    
      //   );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }

    }elseif($batch == 2){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
          'activities',
          'agency_level_award_beneficiaries',
          'agency_level_award_beneficiary_subs',
          'agency_level_award_nomination_requirements',
          'acceptance_and_inspection_report_subs',
          'acceptance_and_inspection_reports',
          'accomplishment_report_images',
          'accomplishment_report_subs',
          'accomplishment_reports'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
   
    }elseif($batch == 3){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
          'agency_level_award_nomination_rewards',
          'agency_level_award_nomination_sub_images',
          'agency_level_award_nomination_subs',
          'agency_level_award_nominations',
          'agency_level_award_requirements',
          'agency_level_award_rewards',
          'agency_level_awards',
          'application_leaves',
          'approval_applicants',
          'attendances',
          'agency_level_award_nomination_requirements'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 4){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
          'authority_to_render_overtimes',
          'bank_account_images',
          'bank_accounts',
          'beginning_balance_subs',
          'bonus_subs',
          'bonuses',
          'branches',
          'build_opcr_records',
          'build_opcr_strategies',
          'build_opcr_supports'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 5){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'build_opcrs',
        'calendar_activities',
        'calendar_activity_subs',
        'canvass_subs',
        'canvasses',
        'casual_images',
        'categories',
        'category_descriptions',
        'category_types',
        'civil_statuses'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 6){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
       'compensatory_time_off_ars',
          'compensatory_time_off_images',
          'compensatory_time_off_subs',
          'competencies_maintenance_behaviours',
          'competencies_maintenances',
          'contract_service_images',
          'contract_services',
          'contractual_images',
          'coterminous_images',
          'cses'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 7){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'daily_time_record_imports',
          'daily_time_record_real_times',
          'daily_time_records',
          'deductions',
          'edit_access_periods',
          'emails',
          'employee_assignments',
          'employee_bonuses',
          'employee_childrens',
          'employee_file_adjustments'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 8){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'employee_file_appointments',
        'employee_file_assumptions',
        'employee_file_descriptions',
        'employee_file_designations',
        'employee_file_diplomas',
        'employee_file_disciplinaries',
        'employee_file_eligibilities',
        'employee_file_images',
        'employee_file_increments',
        'employee_file_marriages'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 9){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'employee_file_medicals',
        'employee_file_nbis',
        'employee_file_oaths',
        'employee_file_others',
        'employee_learnings',
        'employee_others',
        'employee_performances',
        'employee_positions',
        'employee_previous_employers',
        'employee_references'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 10){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'employee_salaries',
        'employee_seminars',
        'employee_services',
        'employee_trainings',
        'employee_voluntaries',
        'employment_certificates',
        'employment_statuses',
        'evaluation_sub_behaviours',
        'evaluation_subs',
        'evaluations'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 11){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'factors',
          'functional_charts',
          'fund_clusters',
          'generation_salary_adjustments',
          'government_services',
          'holiday_managements',
          'incentive_beneficiaries',
          'incentive_beneficiary_subs',
          'incentive_images',
          'incentive_nomination_requirements'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 12){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'incentive_nomination_rewards',
          'incentive_nomination_sub_images',
          'incentive_nomination_subs',
          'incentive_nominations',
          'incentive_requirements',
          'incentive_rewards',
          'incentives',
          'individual_plan_goals',
          'individual_plan_objectives',
          'individual_plans'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 13){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'inventory_custodian_slip_subs',
          'inventory_custodian_slips',
          'investment_program_subs',
          'investment_programs',
          'ipcr_goals',
          'ipcr_objective_subs',
          'ipcr_objectives',
          'ipcr_support_functions',
          'ipcrs',
          'item_categories'
     );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 14){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
          'job_description_subs',
          'job_descriptions',
          'job_order_images',
          'learning_developments',
          'learning_seminars',
          'leave_cancellation_requests',
          'leave_credit_types',
          'leave_permit_applications',
          'leave_stations',
          'leave_without_pays'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 15){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'leaves',
        'loan_types',
        'locator_slips',
        'national_award_beneficiaries',
        'national_award_beneficiary_subs',
        'national_award_images',
        'national_award_nomination_requirements',
        'national_award_nomination_rewards',
        'national_award_nomination_sub_images',
        'national_award_nomination_subs'
     );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 16){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
          'national_award_nominations',
          'national_award_requirements',
          'national_award_rewards',
          'national_awards',
          'official_travel_requests',
          'online_job_applicant_employers',
          'online_job_applicant_images',
          'online_job_applicant_pds',
          'online_job_applicants',
          'opcr_developments'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 17){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'opcr_record_subs',
        'opcr_records',
        'opcr_strategies',
        'opcr_support_subs',
        'opcr_supports',
        'opcrs',
        'organization_plan_developments',
        'organization_plan_strategies',
        'organization_plans',
        'organizational_charts'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 18){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'outsource_images',
          'pag_ibigs',
          'pass_slips',
          'pay_types',
          'payroll_record_allowances',
          'payroll_records',
          'payroll_requests',
          'pcc_subs',
          'pccs',
          'pds_requests'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 19){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'performance_managements',
          'philhealths',
          'plantilla_divisions',
          'plantilla_offices',
          'plantilla_personel_subs',
          'plantilla_personels',
          'plantilla_personnel_images',
          'plantilla_salary_schedules',
          'plantilla_sections',
        'plantilla_services'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 20){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'plantilla_units',
        'plantillas',
        'position_charts',
        'position_profilings',
        'positions',
        'profile_employers',
        'profile_images',
        'profile_learnings',
        'profile_pds',
        'profile_services'
     );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 21){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'promotions',
        'property_acknowledgement_receipt_subs',
        'property_acknowledgement_receipts',
        'ptwar_job_performances',
        'ptwar_kras_kpi_records',
        'ptwar_kras_kpis',
        'ptwar_performance_evaluation_jobs',
        'ptwar_performance_evaluation_records',
        'ptwar_performance_evaluations',
        'ptwar_rating_scales'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 22){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'publication_vacant_position_images',
        'publication_vacant_positions',
        'purchase_order_subs',
        'purchase_orders',
        'purchase_request_subs',
        'purchase_requests',
        'purchases',
        'rater_build_ups',
        'remittance_repayments',
        'requisition_and_issuance_slip_subs'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 23){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'requisition_and_issuance_slips',
        'resources',
        'retros',
        'rewards',
        'roles',
        'salaries',
        'salary_subs',
        'salary_tax_subs',
        'saln_childrens',
        'saln_entities'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 24){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'saln_liabilities',
          'saln_personals',
          'saln_reals',
          'saln_relatives',
          'salns',
          'selection_processes',
          'seminars',
          'settings',
          'shortlisted_applicants',
          'signatories'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 25){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
          'social_security_payments',
          'social_security_systems',
          'special_payroll_generations',
          'stock_subs',
          'stocks',
          'supplier_images',
          'suppliers',
          'tax_subs',
          'taxes',
          'tblcategories'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 26){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
          'tblcomments',
          'tblposts',
          'tblsubcategories',
          'tmp_employee_bonuses',
          'tmp_employee_childrens',
          'tmp_employee_learnings',
          'tmp_employee_others',
          'tmp_employee_pds',
          'tmp_employee_previous_employers',
          'tmp_employee_references'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
    }elseif($batch == 27){
      $db = ConnectionManager::getDataSource('default');

      $dbName = $db->config['database'];

      $allTables = $db->listSources();

      $tablesToExclude = array(
        'tmp_employee_salaries',
          'tmp_employee_services',
          'tmp_employee_voluntaries',
          'tmp_employees',
          'training_activities',
          'training_activity'
      );

      // Filter the tables to be exported by excluding the specified tables
      $tablesToExport = array_diff($allTables, $tablesToExclude);

      foreach ($tablesToExport as $table) {

        $sql = "TRUNCATE TABLE ".$table;

        $db->query($sql);

        $file = $sub['BackupFileSub']['filename'];

        // $filePath = WWW_ROOT . "uploads\sql_dump" . DIRECTORY_SEPARATOR . $id . DIRECTORY_SEPARATOR . $file;

        $filePath = WWW_ROOT . 'uploads' . DS . 'sql_dump' . DS . $id . DS . $file;

        $sqlDump = file_get_contents($filePath);

        // Split the SQL dump into individual queries
        $queries = explode(";\n", $sqlDump);

        // Connect to the database
        $pdo = new PDO("mysql:host=localhost;dbname=$dbName", $dbUsername, $dbPassword);

        // Disable autocommit to improve insert performance
        $pdo->setAttribute(PDO::ATTR_AUTOCOMMIT, 0);

        $pdo->beginTransaction();

        foreach ($queries as $query) {

          // Execute each query
          $pdo->exec($query);

        }

        // Commit the transaction
        $pdo->commit();

        // Close the database connection
        $pdo = null;

      }
   
    }
   

    $response = array(

      'ok'=>true,

      'data'=>@$batch,

    );

    $this->set(array(

      'response'=>$response,

      '_serialize'=>'response'

    ));

  }
  public function exportOld() {

    // $this->autoLayout = false;

    $d = $this->Backup->exportDatabase();

    if($d['database']) {

      // echo "SUCCESS";

      // save to database

      $save = $this->BackupFile->save(array(

        'filename' => $d['fname'],

        'user_id'  => session('id')

      ));

      header('Content-Type: application/download');

      header('Content-Disposition: attachment; filename='.$d['fname']);

      header("Content-Length: " . filesize($d['file']));

      $fp = fopen($d['file'], "r");

      fpassthru($fp);

      fclose($fp);

      ob_end_flush();

      $this->UserLog->addLogs('Backup', 'Download - '.$d['fname']);

    }

  }

  
}