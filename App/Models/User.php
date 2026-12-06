<?php

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

/**
 * Používateľ aplikácie – člen súboru alebo vedúci.
 *
 * Implementuje IIdentity, preto ho framework vie po prihlásení uložiť do session
 * a v pohľadoch je dostupný cez premennú $user.
 */
class User extends Model implements IIdentity
{
    protected ?int $id = null;
    protected ?string $first_name = null;
    protected ?string $last_name = null;
    protected ?string $email = null;
    protected ?string $password_hash = null;
    // predvolené hodnoty pre nového používateľa z registrácie – save() ukladá všetky stĺpce
    protected ?string $role = 'member';     // nový používateľ je vždy obyčajný člen
    protected ?string $section = null;
    protected ?string $status = 'pending';  // ...a čaká na schválenie vedúcim
    protected ?string $note = null;
    protected ?string $created_at = null;

    /**
     * Nájde používateľa podľa e-mailu (prihlasovacieho mena).
     *
     * @param string $email E-mail zadaný pri prihlásení.
     * @return User|null Používateľ, alebo null, ak taký neexistuje.
     */
    public static function findByEmail(string $email): ?User
    {
        // prepared statement – e-mail sa do SQL nevkladá priamo, chráni to pred SQL injection
        $users = self::getAll('email = ?', [$email]);

        return $users[0] ?? null;
    }

    /** Meno, ktoré sa zobrazí v hlavičke (vyžaduje rozhranie IIdentity). */
    public function getName(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /** Do portálu sa smie prihlásiť iba schválený člen. */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Zistí, či má používateľ niektorú z uvedených rolí.
     *
     * @param string ...$roles Povolené roly, napr. 'admin', 'leader'.
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->first_name = $firstName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->last_name = $lastName;
    }

    public function getPasswordHash(): ?string
    {
        return $this->password_hash;
    }

    /**
     * Nastaví heslo – uloží sa iba jeho hash, nikdy nie samotné heslo.
     *
     * @param string $password Heslo v čitateľnej podobe z formulára.
     */
    public function setPassword(string $password): void
    {
        $this->password_hash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function getSection(): ?string
    {
        return $this->section;
    }

    public function setSection(?string $section): void
    {
        $this->section = $section;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    // settery potrebné pri registrácii
    public function setNote(?string $note): void
    {
        $this->note = $note;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->created_at = $createdAt;
    }
}