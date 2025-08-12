<?php

namespace App\Exceptions;

use Exception;

class PaymentGatewayException extends Exception
{
    public $title = '';
    public $description = '';
    public $statusCode = 402;

    public function __construct($title='', $description='', $statusCode = 402)
    {
        parent::__construct($description);
        $this->title = $title ?? '';
        $this->description = $description ?? '';
        $this->statusCode = $statusCode ?? 402;
    }
}
