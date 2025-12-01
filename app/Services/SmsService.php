<?php

namespace App\Services;

use HTTP_Request2;

class SmsService
{
    protected $apiUrl;
    protected $apiKey;
    protected $sender;

    public function __construct()
    {
        $this->apiUrl = 'https://k2jxk8.api.infobip.com/sms/2/text/advanced';
        $this->apiKey = 'ca197ea3b8bc89ec50df36ed992627ef-b1677961-1be1-44fc-867b-9d1101e9b45e';
        $this->sender = 'BRPBATTP';
    }

    public function getSender()
    {
        return $this->sender;
    }

    public function sendSms(array $messages)
    {
        $request = new HTTP_Request2();
        $request->setUrl($this->apiUrl);
        $request->setMethod(HTTP_Request2::METHOD_POST);
        $request->setConfig(array(
            'follow_redirects' => TRUE
        ));
        $request->setHeader(array(
            'Authorization' => 'App ' . $this->apiKey,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ));

        $requestBody = json_encode([
            'messages' => $messages
        ]);

        $request->setBody($requestBody);

        try {
            $response = $request->send();
            if ($response->getStatus() == 200) {
                return $response->getBody();
            } else {
                return 'Unexpected HTTP status: ' . $response->getStatus() . ' ' . $response->getReasonPhrase();
            }
        } catch (HTTP_Request2_Exception $e) {
            return 'Error: ' . $e->getMessage();
        }
    }
}
