# php-calculator

A genuine PHP calculator library for arithmetic, percentage, and safe expression evaluation.

Author: Oliver Grant

## Installation

Require the package with Composer:

```
composer require davidwilliamhenry/php-calculator
```

## Usage

```php
<?php

require 'vendor/autoload.php';

use DavidWilliamHenry\PhpCalculator\Calculator;

$calculator = new Calculator();

echo $calculator->add(2, 3);            // 5
echo $calculator->multiply(4, 5);       // 20
echo $calculator->divide(10, 2);        // 5
echo $calculator->percentageOf(15, 200); // 30
echo $calculator->evaluate('(2 + 3) * 4'); // 20
```

## Features

- Addition, subtraction, multiplication, and division
- Powers and square roots
- Percentage calculations
- Safe evaluation of simple expressions with parentheses
- Clear exceptions for division by zero and invalid expressions

## License

MIT
