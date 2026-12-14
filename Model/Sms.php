<?php

class Base {

  protected $params = [];

  /*
  * meant for setter and getter
  *
  * @return       object      this
  */

  public function __call($name, $value) {

    // check if setter

    if(strpos($name, 'set') === 0 && preg_match('/[A-Z]/', $name[3])) {
        
      // process variable name and value

      return $this->setVariable($name, $value[0]);

    }

    
    if(strpos($name, 'get') === 0 && preg_match('/[A-Z]/', $name[3])) {
        
      return $this->getVariable($name);

    }

    throw new \Exception('Cannot call method '.$name);

  }
    
  /*
  * variable setter
  *
  * @param    string  name    variable name
  * @param    string  value   variable value
  * @return   object  this
  */

  protected function setVariable($name, $value) {

    // remove set on variable name

    $name = preg_replace('/^set/', '', $name);

    // prepare variable name

    $name = $this->toVarName($name);

    // store value

    $this->params[$name] = $value;

    // return this

    return $this;

  }

  /*
  * variable getter
  *
  * @param    string  name
  * @return   string  value
  */

  protected function getVariable($name) {

    // remove get on variable name

    $name = preg_replace('/^get/', '', $name);

    // prepare variable name

    $name = $this->toVarName($name);

    // check if variable is set

    if(!isset($this->params[$name])) {

      // throw exception

      throw new \Exception('Undefined variable ' . $name);

    }
  
    // return variable value

    return $this->params[$name];

  }
    
  /*
  * convert string to variable name
  *
  * @param    string  name    string to convert to variable name
  * @return   string  name    variable name
  */

  protected function toVarName($name) {

    // add `_` to before every capilalize character

    $name = preg_replace('/[A-Z]/', '_\0', $name);

    // lower all characters

    $name = strtolower($name);

    // remove the first `_`

    $name = preg_replace('/^\_/', '', $name);

    
    // return constructed variable name

    return $name;

  }

}



class Curl extends Base {

  protected $ins;
  
  /*
  * Construct
  */

  public function __construct() {

    // initialize curl

    $this->ins = curl_init();

  }
  
  /*
  * get request
  *
  * @param    string  url     request url
  * @param    string  payload request payload
  * @return   object  this
  */

  public function get($url, $payload = NULL) {

    // check if payload is set

    if($payload) {

      // append payload to the url

      $url .= '?' . $payload;

    }
    
    // set request url

    curl_setopt($this->ins, CURLOPT_URL, $url);

    // return this

    return $this;

  }
  
  /*
  * post request
  *
  * @param    string  url     request url
  * @param    string  payload request payload
  * @return   object  this
  */

  public function post($url, $payload = NULL) {

    // set request url

    curl_setopt($this->ins, CURLOPT_URL, $url);

    // set request as post

    curl_setopt($this->ins, CURLOPT_POST, true);

    // check if payload is set

    if($payload) {

      // set payload to curl

      curl_setopt($this->ins, CURLOPT_POSTFIELDS, $payload);

    }
    
    // return this

    return $this;

  }
    
  /*
  * execute curl
  *
  * @return       string(json)    response
  */

  public function exec() {

    // set curl return transfer

    curl_setopt($this->ins, CURLOPT_RETURNTRANSFER, true);
    
    // check if header is set

    if(isset($this->params['header']) && is_array($this->params['header'])) {

        // set header to curl

        curl_setopt($this->ins, CURLOPT_HTTPHEADER, $this->params['header']);

    }
    
    // dont verify ssl

    curl_setopt($this->ins, CURLOPT_SSL_VERIFYPEER, false);

    // execute curl request

    $res = curl_exec($this->ins);
    
    // return response

    return $res;

  }


}

class Sms extends Base {

  const SEND_URL = 'https://devapi.globelabs.com.ph/smsmessaging/v1/outbound/%s/requests?access_token=%s';

  const BINARY_URL = 'https://devapi.globelabs.com.ph/binarymessaging/v1/outbound/%s/requests?access_token=%s';
  
  protected $smsRequired = array('message', 'receiver_address');

  protected $binaryRequired = array('user_data_header', 'data_encoding_scheme', 'receiver_address', 'message');
  
  /*
  * capture shortcode and token when class is instanciated
  *
  * @param    string  sender  shortcode
  * @param    string  token   access token
  */

  public function __construct($sender, $token) {

    $this->params['sender'] = $sender;

    $this->params['token'] = $token;

  }
    
  /*
  * send sms
  *
  * @return   string(json)    response    curl response
  */

  public function sendMessage() {

    // prepare request url

    $url = sprintf(self::SEND_URL, $this->params['sender'], $this->params['token']);
        
    // loop sms required fields

    foreach($this->smsRequired as $v) {

      // check if required fields are set

      if(!isset($this->params[$v])) {

        // throw new exception if a required field is not set

        throw new \Exception('`'. $v .'` is required.');

      }

    }
        
    // prepare request payload

    $payload = array('outboundSMSMessageRequest' => array(

      'senderAddress' => 'tel:' . '21587233',

      'outboundSMSTextMessage'    => array(

      'message' => $this->params['message']),

      'address' => 'tel:' . $this->params['receiver_address']

    ));
    
    // if client correlator is set

    if(isset($this->params['client_correlator'])) {

      // include client correlator to payload

      $payload['outboundSMSMessageRequest']['clientCorrelator'] = $this->params['client_correlator'];

    }
    
    // payload must be json

    $payload = json_encode($payload);
    
    // intialize custom curl

    $curl = new Curl();

    // set request header as json

    $curl->setHeader(array('Content-type: application/json'));

    // prepare post request

    $curl->post($url, $payload);

    // return curl response

    return $curl->exec();

  }

  /*
  * send binary message
  *
  * @return   string(json)    response    curl response
  */

  public function sendBinaryMessage() {

    // prepare request url

    $url = sprintf(self::BINARY_URL, $this->params['sender'], $this->params['token']);
    
    // loop binary required

    foreach($this->binaryRequired as $v) {

      // check if required fields are set

      if(!isset($this->params[$v])) {

        // throw exception if a required field is not set

        throw new \Exception('`'. $v .'` is required.');

      }

    }
      
    // prepare request payload

    $payload = array('outboundBinaryMessageRequest' => array(

      'userDataHeader'        => $this->params['user_data_header'],

      'dataEncodingScheme'    => $this->params['data_encoding_scheme'],

      'address'               => $this->params['receiver_address'],

      'outboundBinaryMessage' => array(

      'message'   => $this->params['message']),

      'senderAddress'         => $this->params['sender'],

      'access_token'          => $this->params['token']

    ));
      
    // payload must be json

    $payload = json_encode($payload);
    
    // initialize custom curl

    $curl = new Curl();

    // set request header as json

    $curl->setHeader(array('Content-type: application/json'));

    // prepare post request

    $curl->post($url, $payload);

    // return curl response

    return $curl->exec();

  }
  
}
