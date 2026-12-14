<?php
class OpcrIpcrImageController extends AppController
{

    public $uses = array('OpcrIpcrRequest', 'OpcrIpcrImage');

    public function beforeFilter()
    {

        parent::beforeFilter();

        $this->RequestHandler->ext = 'json';
    }

    public function api_index()
    {

        if (isset($_SERVER["CONTENT_TYPE"]) and strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)

            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));

        $this->request->data = json_decode($_POST['data'], true);

        $ha = json_decode($_POST['data'], true);

        $id = @$this->request->data[0]['opcr_ipcr_request_id'];


     
        if (!empty($_FILES)) {

            foreach ($_FILES as $image) {

                for($ctr = 0; $ctr < count($image['name']); $ctr++){

                    $path = "uploads/ipcr_opcr_files/$id";

                    if(!file_exists('uploads')) mkdir('ipcr_opcr_files');

                    if(!file_exists('uploads/ipcr_opcr_files')) mkdir('uploads/ipcr_opcr_files');

                    if(!file_exists($path)) mkdir($path);

                    move_uploaded_file($image['tmp_name'][$ctr], $path . '/' . $image['name'][$ctr]);

                }
               




                // Loop through each file
                // for ($ctr = 0; $ctr < count($image['name']); $ctr++) {
                //     // Define the upload path with the ID (e.g., files/3/)
                //     $path = "uploads/ipcr_opcr_files/$id";

                //     // Create directories if they do not exist
                //     if (!file_exists('uploads')) {
                //         mkdir('uploads', 0777, true);
                //     }

                //     if (!file_exists('uploads/ipcr_opcr_files')) {
                //         mkdir('uploads/ipcr_opcr_files', 0777, true);
                //     }

                //     if (!file_exists($path)) {
                //         mkdir($path, 0777, true);
                //     }

                //     // Define the file name and path
                //     $fileName = $image['name'][$ctr];
                //     $filePath = $path . '/' . $fileName;

                //     // Check if the file already exists, and if so, generate a new filename with a number suffix
                //     $i = 1; // Counter to append to filename
                //     while (file_exists($filePath)) {
                //         $fileNameWithoutExt = pathinfo($fileName, PATHINFO_FILENAME);
                //         $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
                //         $newFileName = $fileNameWithoutExt . $i . '.' . $fileExt;
                //         $filePath = $path . '/' . $newFileName;
                //         $i++;
                //     }

                //     // Try moving the uploaded file
                //     if (move_uploaded_file($image['tmp_name'][$ctr], $filePath)) {
                //         echo "File uploaded successfully: " . $filePath . "<br>";
                //     } else {
                //         echo "Error uploading file: " . $fileName . "<br>";
                //     }
                // }
            }
        }

        if (!empty($this->request->data)) {

            foreach ($this->request->data as $key => $value) {

                $this->request->data[$key]['images'] = $value['images'];
            }
        }

        if ($this->OpcrIpcrImage->saveMany($this->request->data)) {

            $response = array(

                'ok'  => true,

                'msg' => 'File(s) succesfully saved.',

                'data' => $this->request->data,

            );
        } else {

            $response = array(

                'ok'  => false,

                'msg' => 'File(s) cannot be save this time.'

            );
        }

        $this->set(array(

            'response'   => $response,

            '_serialize' => 'response'

        ));
    }
}
