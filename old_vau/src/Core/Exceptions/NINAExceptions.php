<?php
namespace NINACORE\Core\Exceptions;
use NINACORE\Core\Routing\NINARouter;
class NINAExceptions extends  \Exception
{
    private $response;
    public function __construct($message = "", $code = 0, Throwable $previous = null, $response = null)
    {
        $this->response = $response;
        parent::__construct($message, $code, $previous);
    }
    public function redirectTo500Page()
    {
        NINARouter::response()->httpCode(500);
    }
}