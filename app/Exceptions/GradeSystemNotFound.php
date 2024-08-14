<?php

namespace App\Exceptions;

use Exception;

class GradeSystemNotFound extends Exception
{
    // Optionally, you can add custom properties or methods here
    public function __construct($message = "Grade system not found", $code = 0, Exception $previous = null) {
        parent::__construct($message, $code, $previous);
    }

    public function __toString() {
        return __CLASS__ . ": [{$this->code}]: {$this->message}\n";
    }

}