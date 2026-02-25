<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tests\TestCase as TestsTestCase;

class Product extends TestCase
{
    /**
     * A basic test example.
     */
    protected $ProductController;
    protected $product;
    public function setup():void{
        Parent::setUp();
        $this->product=$this->app->make('App\Controllers\ProductController');
    }
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }
}
