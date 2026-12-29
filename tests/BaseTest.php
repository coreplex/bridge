<?php

namespace Coreplex\Bridge\Tests;

use Coreplex\Bridge\Javascript;
use PHPUnit\Framework\TestCase;

abstract class BaseTest extends TestCase
{
    public function javascript()
    {
        return new Javascript;
    }
}
