<?php

namespace Dashifen\Exception;

use Throwable;
use ReflectionClass;

class Exception extends \Exception
{
  public const int UNKNOWN_ERROR = 0;
  
  /**
   * This constructor ensures that the $code parameter is this object's
   * UNKNOWN_ERROR or one of its extension's other constants.
   *
   * @param string     $message
   * @param int        $code
   * @param ?Throwable $previous
   */
  final public function __construct(string $message = "", int $code = 0, ?Throwable $previous = null)
  {
    parent::__construct($message, $this->setCode($code), $previous);
  }
  
  /**
   * Either returns $code unchanged, or sets it to $default if it is not
   * found within this object's (or one of its children's) constants.
   *
   * @param int $code
   * @param int $default
   *
   * @return int
   */
  protected function setCode(int $code, int $default = self::UNKNOWN_ERROR): int
  {
    // if $code is not found within the constants of this class, then we
    // return the default.  otherwise, because we found it, we return $code.
    // extensions can overwrite this method to use an alternate default.
    
    return !in_array($code, new ReflectionClass($this)->getConstants(), true)
      ? $default
      : $code;
  }
}
