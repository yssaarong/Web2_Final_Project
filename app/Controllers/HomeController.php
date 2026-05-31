<?php

namespace App\Controllers;

use Core\Http\Request;
use Core\Http\Response;
use Core\View\Engine;

class HomeController
{
    public function __construct(private Engine $view) {}

    public function index(Request $request, Response $response): string
    {
        return $this->view->render('home');
    }
}
