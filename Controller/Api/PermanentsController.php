<?php

class PermanentsController extends AppController
{

    public function beforeFilter()
    {

        parent::beforeFilter();

        $this->RequestHandler->ext = 'json';
    }

    public $uses = array(

        'CoterminousImage',

        'PlantillaPersonnel',

        'UserLog'

    );

    public function index()
    {

        $page = isset($this->request->query['page']) ? $this->request->query['page'] : 1;

        $conditions = array();

        $conditionPrint = '';

        $conditions['search'] = '';

        if (isset($this->request->query['search'])) {

            $search = $this->request->query['search'];

            $search = strtolower($search);

            $conditions['search'] = $search;

            $conditionPrint .= '&search=' . $search;
        }

        $conditions['date'] = '';

        if (isset($this->request->query['date'])) {

            $date = date('Y-m-d', strtotime($this->request->query['date']));

            $conditions['date'] = "AND PlantillaPersonnel.date_appointment = '$date'";

            $conditionPrint .= '&date=' . $date;
        }

        if (isset($this->request->query['startDate'])) {

            $start = date('Y-m-d', strtotime($this->request->query['startDate']));

            $end = date('Y-m-d', strtotime($this->request->query['endDate']));

            $conditions['date'] = "AND PlantillaPersonnel.date_appointment >= '$start' AND PlantillaPersonnel.date_appointment <= '$end'";

            $conditionPrint .= '&startDate=' . $start . '&endDate=' . $end;
        }

        $conditions['position_id'] = '';

        if (isset($this->request->query['position_id'])) {

            $position_id = $this->request->query['position_id'];

            $conditions['position_id'] = "AND Employee.PlantillaPositionId = $position_id";

            $conditionPrint .= '&position_id=' . $position_id;
        }

        $conditions['office_id'] = '';

        if (isset($this->request->query['office_id'])) {

            $office_id = $this->request->query['office_id'];

            $conditions['office_id'] = "AND Employee.officeId = $office_id";

            $conditionPrint .= '&office_id=' . $office_id;
        }

        $conditions['appointment_status'] = '';

        if (isset($this->request->query['appointment_status'])) {

            $appointment_status = $this->request->query['appointment_status'];

            $conditions['appointment_status'] = "AND PlantillaPersonnel.appointment_status = '$appointment_status'";

            $conditionPrint .= '&appointment_status=' . $appointment_status;
        }

        $this->paginate = array('PlantillaPersonnel' => array(

            'limit'   => 25,

            'page'    => $page,

            'extra'   => array('conditions' => $conditions),

        ));

        $tmpData = $this->paginate('PlantillaPersonnel');

        //transform data

        $datas = array();

        if (!empty($tmpData)) {

            foreach ($tmpData as $data) {

                $datas[] = array(

                    'id'                    => $data['PlantillaPersonnel']['id'],

                    'ref_no'                => $data['PlantillaPersonnel']['ref_no'],

                    'item_number'           => $data['PlantillaPersonnel']['item_number'],

                    'employee_name'         => $data['PlantillaPersonnel']['employee_name'],

                    'position_salaryGrade'  => @$data['PlantillaPosition']['name'] . ' - ' . $data['PlantillaPersonnel']['salary_grade'],

                    'office_name'           => $data['PlantillaPersonnel']['office_name'],

                    'authorized'            => $data['PlantillaPersonnel']['authorized'],

                    'actual'                => $data['PlantillaPersonnel']['actual'],

                    'type'                  => $data['PlantillaPersonnel']['type'],

                    'code'                  => $data['PlantillaPersonnel']['code'],

                    'step'                  => $data['PlantillaPersonnel']['step'],

                    'level'                 => $data['PlantillaPersonnel']['level'],

                    'attribution'           => $data['PlantillaPersonnel']['attribution'],

                    'gender'                => $data['Employee']['gender'],

                    'tin'                   => $data['EmployeePds']['tin'],

                    'status'                => $data['Employee']['status'],

                    'eligibility'           => $data['PlantillaPersonnel']['eligibility'],

                    'date_appointment'      => fdate($data['PlantillaPersonnel']['date_appointment'], 'm/d/Y'),

                    'date_promotion'        => fdate($data['PlantillaPersonnel']['date_promotion'], 'm/d/Y'),

                    'birth_date'            => fdate($data['Employee']['date_of_birth'], 'm/d/Y'),

                );
            }
        }

        $response = array(

            'ok' => true,

            'msg' => 'index',

            'data' => @$datas,

            'conditionPrint' => @$conditionPrint,

            'paginator' => $this->request->params['paging']['PlantillaPersonnel']

        );

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function add()
    {

        if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

        $this->request->data = json_decode($_POST['data'], true);

        if (isset($this->request->data['Permanent'])) {
            $main = $this->request->data['Permanent'];
            $imageKey = 'PermanentImage';
        } elseif (isset($this->request->data['Coterminous'])) {
            $main = $this->request->data['Coterminous'];
            $imageKey = 'CoterminousImage';
        } else {
            $response = array(
                'ok' => false,
                'msg' => 'Permanent personnel data is missing.',
                'data' => $this->request->data,
            );

            $this->set(array(
                'response' => $response,
                '_serialize' => 'response'
            ));
            return;
        }

        $main['date_appointment'] = isset($main['date_appointment']) ? date('Y/m/d', strtotime($main['date_appointment'])) : null;

        $main['date_promotion'] = isset($main['date_promotion']) ? date('Y/m/d', strtotime($main['date_promotion'])) : null;

        $main['appointment_status'] = 'PERMANENT';

        if ($this->PlantillaPersonnel->save($main)) {

            $id = $this->PlantillaPersonnel->getLastInsertId();

            if (count($_FILES) > 0) {

                foreach ($_FILES as $image) {

                    for ($ctr = 0; $ctr < count($image['name']); $ctr++) {

                        $path = "uploads/coterminous/$id";

                        if (!file_exists('uploads')) mkdir('uploads');

                        if (!file_exists('uploads/coterminous')) mkdir('uploads/coterminous');

                        if (!file_exists($path)) mkdir($path);

                        move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

                        $names[$ctr] = $image['name'][$ctr];
                    }
                }

                $newPRImage = @$_FILES['attachment']['name'];

                $datasImages = array();

                if (!empty($newPRImage)) {

                    if (isset($this->request->data[$imageKey])) {

                        foreach ($this->request->data[$imageKey][count($this->request->data[$imageKey]) - 1]['images'] as $key => $valueImages) {

                            $valueImages['images'] = $names[$key];

                            $valueImages['plantilla_personnel_id'] = $id;

                            $datasImages[] = $valueImages;
                        }

                        $this->CoterminousImage->saveMany(@$datasImages);
                    }
                }
            }

            $response = array(

                'ok'  => true,

                'msg' => 'Data has been successfully saved.',

                'data' => $this->request->data,

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs(
                'Plantilla Personnel',
                'Add',
                isset($main['employee_name']) ? $main['employee_name'] : ''
            );
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'Data cannot be save this time.',

                'data' => $this->request->data,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function view($id = null)
    {

        $data = $this->PlantillaPersonnel->find('first', array(

            'contain' => array(

                'CoterminousImage' => array(

                    'conditions' => array(

                        'CoterminousImage.visible' => true

                    ),

                ),

            ),

            'conditions' => array(

                'PlantillaPersonnel.id'    => $id,

                'PlantillaPersonnel.visible' => true,

            )

        ));

        $data['PlantillaPersonnel']['date_appointment'] = !is_null($data['PlantillaPersonnel']['date_appointment']) ? date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_appointment'])) : 'N/A';

        $data['PlantillaPersonnel']['date_promotion'] = !is_null($data['PlantillaPersonnel']['date_promotion']) ? date('m/d/Y', strtotime($data['PlantillaPersonnel']['date_promotion'])) : 'N/A';

        $coterminousImage = array();

        if (!empty($data['CoterminousImage'])) {

            foreach ($data['CoterminousImage'] as $key => $image) {

                if (!is_null($image['images'])) {

                    $coterminousImage[] = array(

                        'imageSrc' => $this->base . '/uploads/coterminous/' . $id . '/' . @$image['images'],

                        'name' => @$image['images'],

                        'id' => @$image['id'],

                    );
                }
            }
        }

        $response = array(

            'ok'    => true,

            'msg'   => 'View!.',

            'data'  => $data,

            'coterminousImage' => $coterminousImage

        );



        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function edit($id = null)
    {

        if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

        $this->request->data = json_decode($_POST['data'], true);

        $main = $this->request->data['Coterminous'];

        $main['date_appointment'] = isset($main['date_appointment']) ? date('Y/m/d', strtotime($main['date_appointment'])) : null;

        $main['date_promotion'] = isset($main['date_promotion']) ? date('Y/m/d', strtotime($main['date_promotion'])) : null;

        $main['appointment_status'] = 'COTERMINOUS';

        if ($this->PlantillaPersonnel->save($main)) {

            $response = array(

                'ok'  => true,

                'msg' => 'Data has been successfully updated.',

                'data' => $this->request->data,

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Plantilla Personnel', 'Edit', $main['ref_no']);
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'Data cannot be updated this time.',

                'data' => $this->request->data,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }



    public function delete($id = null)
    {

        $main = $this->PlantillaPersonnel->findById($id);

        if ($this->PlantillaPersonnel->hide($id)) {

            $response = array(

                'ok'  => true,

                'msg' => 'Data has been successfully deleted.',

                'data' => $id,

            );

            $this->loadModel('UserLog');

            $this->UserLog->addLogs('Plantilla Personnel', 'Delete', $main['PlantillaPersonnel']['ref_no']);
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'Data cannot be deleted this time.',

                'data' => $id,

            );
        }

        $this->set(array(

            'response' => $response,

            '_serialize' => 'response'

        ));
    }

    public function api_deleteImage($id = null)
    {

        $data = $this->CoterminousImage->findById($id);

        if ($this->CoterminousImage->hide($id)) {

            $path = "uploads/coterminous/" . @$data['CoterminousImage']['plantilla_personnel_id'];

            $orgfile = $path . '/' . @$data['CoterminousImage']['images'];

            if (file_exists($orgfile)) {

                unlink(@$orgfile);
            }

            $response = array(

                'ok'   => true,

                'data' => $id,

                'msg' => 'File has been deleted.'

            );
        } else {

            $response = array(

                'ok'   => false,

                'data' => $id,

            );
        }

        $this->set(array(

            'response'   => $response,

            '_serialize' => 'response'

        ));
    }
}
