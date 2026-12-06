<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Overí prihlasovacie údaje voči tabuľke `users`.
 *
 * Uloženie prihláseného používateľa do session a odhlásenie rieši rodičovská trieda.
 */
class DbAuthenticator extends SessionAuthenticator
{
    /**
     * Vráti používateľa, ak sedí e-mail aj heslo a účet je schválený.
     *
     * @param string $username E-mail z prihlasovacieho formulára.
     * @param string $password Heslo z prihlasovacieho formulára.
     * @return IIdentity|null Prihlásený používateľ, alebo null pri neúspechu.
     */
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::findByEmail($username);

        // neprezrádzame, či neexistuje e-mail alebo nesedí heslo – útočníkovi to sťaží hádanie účtov
        if ($user === null || !password_verify($password, $user->getPasswordHash())) {
            return null;
        }

        // čakateľ, zamietnutý alebo deaktivovaný člen sa do portálu neprihlási
        if (!$user->isActive()) {
            return null;
        }

        // nové ID session po prihlásení – ochrana proti session fixation (prednáška 9)
        session_regenerate_id(true);

        return $user;
    }
}