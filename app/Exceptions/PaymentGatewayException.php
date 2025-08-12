<?php

namespace App\Exceptions;

use Exception;

class PaymentGatewayException extends Exception
{
    /**
     * The error title.
     *
     * @var string
     */
    public string $title;

    /**
     * The error description.
     *
     * @var string
     */
    public string $description;

    /**
     * The HTTP status code.
     *
     * @var int
     */
    public int $statusCode;

    /**
     * Create a new PaymentGatewayException instance.
     *
     * @param int $statusCode
     * @param string $title
     * @param string $description
     */
    public function __construct(int $statusCode = 402, string $title = '', string $description = '')
    {
        parent::__construct($description);

        $this->statusCode = $statusCode;
        $this->title = $title;
        $this->description = $description;
    }
}
