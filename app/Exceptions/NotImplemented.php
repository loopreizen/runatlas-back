<?php

namespace App\Exceptions;

use Exception;

class NotImplemented extends Exception
{
    public function __construct()
    {
        parent::__construct();
    }

    public function __toString()
    {
        parent::__toString("This function will be implemented later!");
    }
}
