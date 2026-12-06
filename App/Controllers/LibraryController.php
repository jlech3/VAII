<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Choreography;

class LibraryController extends BaseController
{
    /**
     * Knižnica je iba pre prihlásených (schválených) členov.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    /**
     * Zobrazí knižnicu. Filtrovanie a triedenie kariet rieši public/js/library.js.
     *
     * @param Request $request Aktuálna HTTP požiadavka.
     * @return Response Stránka s kartami choreografií.
     */
    public function index(Request $request): Response
    {
        // najnovšie (s najvyšším id) sú prvé
        $choreographies = Choreography::getAll(orderBy: 'id DESC');

        // každý autor iba raz, zoradení podľa abecedy – pre výber vo filtri
        $authors = array_unique(array_map(fn($c) => $c->getAuthor(), $choreographies));
        sort($authors);

        return $this->html(compact('choreographies', 'authors'));
    }
}