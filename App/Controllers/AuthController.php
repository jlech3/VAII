<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\Material;
use App\Models\User;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Zobrazí prihlasovací formulár a po odoslaní overí e-mail a heslo.
     *
     * @param Request $request Požiadavka, pri odoslaní s e-mailom a heslom.
     * @return Response Formulár alebo presmerovanie do knižnice.
     */
    public function login(Request $request): Response
    {
        // prihlásený nemá na prihlasovacej stránke čo robiť
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('library.index'));
        }

        $message = null;
        if ($request->isPost()) {
            $logged = $this->app->getAuthenticator()->login(
                (string)$request->value('email'),
                (string)$request->value('password')
            );
            if ($logged) {
                return $this->redirect($this->url('library.index'));
            }
            // rovnaká hláška pre zlý e-mail, zlé heslo aj neschválený účet
            $message = 'Nesprávny e-mail alebo heslo, prípadne účet ešte nebol schválený.';
        }

        return $this->html(compact('message'));
    }

    /**
     * Odhlási používateľa a vráti ho na úvodnú stránku.
     *
     * @param Request $request Aktuálna HTTP požiadavka.
     * @return Response Presmerovanie na úvod.
     */
    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();

        return $this->redirect($this->url('home.index'));
    }

    /**
     * Registrácia – žiadosť o členstvo v zložke.
     *
     * Nový používateľ má stav „pending“ a do portálu sa prihlási až po schválení vedúcim.
     * Všetky údaje sa overujú na serveri; kontrola v prehliadači slúži iba na pohodlie.
     *
     * @param Request $request Požiadavka, pri odoslaní s údajmi z formulára.
     * @return Response Formulár s chybami alebo potvrdenie o odoslaní žiadosti.
     */
    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('library.index'));
        }

        $errors = [];
        $success = false;
        // hodnoty sa vrátia do formulára, aby ich používateľ pri chybe nemusel písať znova
        $data = ['first_name' => '', 'last_name' => '', 'email' => '', 'section' => '', 'note' => ''];

        if ($request->isPost()) {
            foreach ($data as $key => $value) {
                $data[$key] = trim((string)$request->value($key));
            }
            $password = (string)$request->value('password');
            $passwordAgain = (string)$request->value('password_again');

            if ($data['first_name'] === '' || $data['last_name'] === '') {
                $errors[] = 'Vyplň meno aj priezvisko.';
            }
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Zadaj platný e-mail.';
            } elseif (User::findByEmail($data['email']) !== null) {
                $errors[] = 'Tento e-mail je už zaregistrovaný.';
            }
            if (strlen($password) < 8 || !preg_match('/\d/', $password)) {
                $errors[] = 'Heslo musí mať aspoň 8 znakov a jedno číslo.';
            } elseif ($password !== $passwordAgain) {
                $errors[] = 'Heslá sa nezhodujú.';
            }
            if (!array_key_exists($data['section'], Material::SECTIONS)) {
                $errors[] = 'Vyber zložku, do ktorej sa hlásiš.';
            }
            if ($request->value('consent') === null) {
                $errors[] = 'Bez súhlasu so spracovaním údajov sa nedá zaregistrovať.';
            }

            if (empty($errors)) {
                $newUser = new User();
                $newUser->setFirstName($data['first_name']);
                $newUser->setLastName($data['last_name']);
                $newUser->setEmail($data['email']);
                $newUser->setPassword($password);   // uloží sa iba hash
                $newUser->setSection($data['section']);
                $newUser->setNote($data['note'] !== '' ? $data['note'] : null);
                $newUser->setCreatedAt(date('Y-m-d H:i:s'));
                $newUser->save();
                $success = true;
            }
        }

        return $this->html(compact('errors', 'success', 'data'));
    }
}
