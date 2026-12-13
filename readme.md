# Dashifen/Exception

An extension of \Exception that I use in other projects.

## Installation

`composer require dashifen/exception`

## Usage

On its own, the `Dashifen\Exception` object isn't that interesting.  It's primary purpose is to define the `setCode` method which makes sure that the `$code` used within matches a constant defined by the object.  It also defines an UNKNOWN_ERROR constant giving it a value of zero.  Extensions should, therefore, begin their constants at one.

```php
namespace Elevator;

use Dashifen\Exception;

class ElevatorException extends Exception
{
  public const int DIRECTION_UNAVAILABLE = 1;
  public const int FLOOR_UNAVAILABLE     = 2;
} 
```

Then, when you throw an exception...

```php
if ($direction !== 'up' && $direction !== 'down') {
  throw new ElevatorException(
    "Direction impossible:  $direction",
    ElevatorException::DIRECTION_UNAVAILABLE
  );
}

if ($floor < 0 || $floor === 13 || $floor > 30) {
  throw new ElevatorException(
    "Floor doesn't exist:  $floor",
    ElevatorException::FLOOR_UNAVAILABLE
  );
}
```

The purpose of all this is to allow the code of these exceptions to have a known, human-readable (and rememberable) name while the messages might be variable.  This facilitates catching and processing exceptions with a particular code rather than relying on message matches.

```php
try {
  $elevator->go('up');
  $elevator->goTo(13);
} catch (ElevatorException $e) {
  if ($e->code === ElevatorException::FLOOR_UNAVAILABLE) {
    $floor = match ($elevator->direction) {
      'up'   => 14,
      'down' => 12,
    };
    
    $elevator->goTo($floor); 
  }
}
```
This is, if nothing else, a bit more readable than `$e->code === 2` and we don't have to remember which code corresponds to FLOOR_UNAVAILABLE.  

## Abstract Exceptions

I have sometimes made abstract extensions of this object.  In that case, I like using negative numbers in the abstract class so that concrete extensions of it (i.e. grandchildren of this object) can begin their constants at 1.  This helps avoid re-using an error code integer when adding new codes to the abstract class.  For example:

```php
abstract class AbstractDoorException
{
  public const int DOOR_LOCKED = -1;
}

class KeylessDoorException 
{
  public const int FORGET_CODE = 1;
}

class KeyedDoorException 
{
  public const int LOST_KEY = 1;
}
```
