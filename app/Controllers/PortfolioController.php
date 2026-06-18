<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Project;

final class PortfolioController extends Controller
{
    public function index(): void
    {
        $this->view('portfolio/index', [
            'projects' => (new Project())->all(),
        ]);
    }
}
