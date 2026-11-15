<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Model materiálu k choreografii (noty, nahrávka, video, dokument).
 *
 * Zodpovedá tabuľke `materials`. Každý materiál patrí práve jednej choreografii
 * cez cudzí kľúč `choreography_id` – vzťah 1:N (choreografia má viac materiálov).
 */
class Material extends Model
{
    /** Povolené hodnoty stĺpca `section` a ich popis pre používateľa. */
    public const SECTIONS = [
        'music' => 'Hudba',
        'dance' => 'Tanec',
    ];

    /** Povolené hodnoty stĺpca `type` a ich popis pre používateľa. */
    public const TYPES = [
        'sheet' => 'Noty',
        'audio' => 'Nahrávka',
        'video' => 'Video',
        'document' => 'Dokument',
    ];

    protected ?int $id = null;
    protected ?int $choreography_id = null;
    protected ?string $title = null;
    protected ?string $section = null;
    protected ?string $type = null;
    protected ?string $description = null;

    /**
     * Načíta choreografiu, ku ktorej materiál patrí.
     *
     * Názov stĺpca uvádzame, lebo framework by inak hľadal `choreographyId`.
     *
     * @return Choreography|null Choreografia materiálu.
     */
    public function getChoreography(): ?Choreography
    {
        return $this->getOneRelated(Choreography::class, 'choreography_id');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getChoreographyId(): ?int
    {
        return $this->choreography_id;
    }

    public function setChoreographyId(?int $choreographyId): void
    {
        $this->choreography_id = $choreographyId;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getSection(): ?string
    {
        return $this->section;
    }

    public function setSection(?string $section): void
    {
        $this->section = $section;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
}
