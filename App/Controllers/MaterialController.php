<?php

namespace App\Controllers;

use App\Models\Material;
use App\Models\Choreography;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Správa materiálov k choreografiám – zoznam, pridanie, úprava a zmazanie (CRUD).
 */
class MaterialController extends BaseController
{
    /**
     * Materiály spravuje vedúci zložky alebo hlavný vedúci.
     */
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn() && $this->user->hasRole('admin', 'leader');
    }

    /**
     * Zobrazí materiály jednej choreografie.
     *
     * Id choreografie príde v adrese, napr. ?c=material&choreography_id=1.
     *
     * @param Request $request Požiadavka s id choreografie.
     * @return Response Stránka so zoznamom materiálov alebo presmerovanie na choreografie.
     */
    public function index(Request $request): Response
    {
        $choreography = Choreography::getOne((int)$request->value('choreography_id'));

        // bez platnej choreografie nemá zoznam zmysel
        if ($choreography === null) {
            return $this->redirect($this->url('choreography.index'));
        }

        $materials = $choreography->getMaterials();

        return $this->html(compact('choreography', 'materials'));
    }

    /**
     * Zobrazí formulár na pridanie materiálu.
     *
     * Choreografia z adresy je vo formulári predvolená, dá sa však zmeniť.
     *
     * @param Request $request Požiadavka s id choreografie.
     * @return Response Stránka s formulárom.
     */
    public function create(Request $request): Response
    {
        $choreographyId = (int)$request->value('choreography_id');
        $choreographies = Choreography::getAll();

        return $this->html(compact('choreographyId', 'choreographies'));
    }

    /**
     * Uloží nový materiál a vráti sa na materiály jeho choreografie.
     *
     * @param Request $request Požiadavka s údajmi z formulára.
     * @return Response Presmerovanie na zoznam materiálov.
     */
    public function store(Request $request): Response
    {
        $material = new Material();
        $material->setChoreographyId((int)$request->value('choreography_id'));
        $material->setTitle($request->value('title'));
        $material->setSection($request->value('section'));
        $material->setType($request->value('type'));
        $material->setDescription($request->value('description'));

        $material->save();

        return $this->redirect($this->url('material.index', ['choreography_id' => $material->getChoreographyId()]));
    }

    /**
     * Zobrazí formulár na úpravu materiálu vrátane výberu choreografie.
     *
     * @param Request $request Požiadavka s id materiálu.
     * @return Response Stránka s vyplneným formulárom.
     */
    public function edit(Request $request): Response
    {
        $material = Material::getOne((int)$request->value('id'));
        $choreographies = Choreography::getAll();

        return $this->html(compact('material', 'choreographies'));
    }

    /**
     * Uloží zmeny materiálu. Zmenou choreografie sa materiál presunie k inej choreografii.
     *
     * @param Request $request Požiadavka s id materiálu a novými údajmi.
     * @return Response Presmerovanie na materiály jeho (aj novej) choreografie.
     */
    public function update(Request $request): Response
    {
        $material = Material::getOne((int)$request->value('id'));

        if ($material === null) {
            return $this->redirect($this->url('choreography.index'));
        }

        $material->setChoreographyId((int)$request->value('choreography_id'));
        $material->setTitle($request->value('title'));
        $material->setSection($request->value('section'));
        $material->setType($request->value('type'));
        $material->setDescription($request->value('description'));

        $material->save();

        return $this->redirect($this->url('material.index', ['choreography_id' => $material->getChoreographyId()]));
    }

    /**
     * Zmaže materiál a vráti sa na materiály jeho choreografie.
     *
     * @param Request $request Požiadavka s id materiálu.
     * @return Response Presmerovanie na zoznam materiálov.
     */
    public function delete(Request $request): Response
    {
        $material = Material::getOne((int)$request->value('id'));

        if ($material === null) {
            return $this->redirect($this->url('choreography.index'));
        }

        // choreografiu si zapamätáme ešte pred zmazaním, aby sme sa mali kam vrátiť
        $choreographyId = $material->getChoreographyId();
        $material->delete();

        return $this->redirect($this->url('material.index', ['choreography_id' => $choreographyId]));
    }

}