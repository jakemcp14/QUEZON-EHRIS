<?php
App::uses('AppController', 'Controller');

class UploadsController extends AppController
{
    public $uses = array();

    public function beforeFilter()
    {
        parent::beforeFilter();
        $this->Auth->allow(array('index', 'file'));
    }

    public function index()
    {
        throw new NotFoundException('File not found.');
    }

    public function file()
    {
        $pathSegments = func_get_args();

        if (empty($pathSegments)) {
            throw new NotFoundException('File not found.');
        }

        $sanitizedPath = array();
        foreach ($pathSegments as $segment) {
            $segment = urldecode($segment);
            $sanitizedPath[] = str_replace(array('..', '/', '\\'), '', $segment);
        }

        $filePath = WWW_ROOT . 'uploads' . DS . implode(DS, $sanitizedPath);

        if (!file_exists($filePath) || is_dir($filePath)) {
            throw new NotFoundException('File not found.');
        }

        $this->response->file($filePath, array('download' => false, 'name' => basename($filePath)));
        return $this->response;
    }
}
