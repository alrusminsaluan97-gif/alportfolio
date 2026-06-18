<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Project;

final class HomeController extends Controller
{
    public function index(): void
    {
        $projects = (new Project())->all();
        $this->view('home/index', ['projects' => array_slice($projects, 0, 3)]);
    }
}
