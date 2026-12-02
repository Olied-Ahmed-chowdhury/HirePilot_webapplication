<?php
/**
 * HirePilot AI — Public & Editorial Pages Controller
 * Author: Olied Ahmed Chowdhury (ID: 242-134-017, Batch: 7th)
 */

declare(strict_types=1);

namespace HirePilot\Controllers;

use HirePilot\Core\Auth;

class PageController
{
    // ── GET /about ────────────────────────────────────────────────────────────
    public function about(array $params = []): void
    {
        $isAuthenticated = Auth::check();
        $pageTitle = 'About & Author';
        $navbarTitle = 'About & Author';

        ob_start();
        require VIEWS_PATH . '/pages/about.php';
        $content = ob_get_clean();

        if ($isAuthenticated) {
            require VIEWS_PATH . '/layouts/app.php';
        } else {
            require VIEWS_PATH . '/layouts/public.php';
        }
    }
}
