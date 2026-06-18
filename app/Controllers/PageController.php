<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class PageController extends Controller
{
    public function about(): void
    {
        $this->view('pages/about');
    }

    public function contact(): void
    {
        $this->view('pages/contact');
    }
}
