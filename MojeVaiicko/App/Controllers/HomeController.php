<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Úvodná stránka – presmeruje na zoznam receptov.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * URL: / alebo ?c=home → obrazovka Recepty
     */
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('recipe.index'));
    }
}
