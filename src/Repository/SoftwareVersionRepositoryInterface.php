<?php

namespace App\Repository;

use App\Entity\SoftwareVersion;

interface SoftwareVersionRepositoryInterface
{
    /**
     * Find a single version entry matching the given version string,
     * LCI flag, and hardware type. Returns null if not found.
     */
    public function findMatch(string $version, bool $isLci, string $hwType): ?SoftwareVersion;

    /**
     * Return all versions ordered by the given field.
     *
     * @return SoftwareVersion[]
     */
    public function findAllSorted(string $orderByField = 'name', string $direction = 'ASC'): array;

    /**
     * Persist a new or existing entity and flush immediately.
     */
    public function save(SoftwareVersion $version): void;

    /**
     * Remove an entity and flush immediately.
     */
    public function delete(SoftwareVersion $version): void;

    /**
     * Find a single entity by its primary key, or return null.
     */
    public function findById(int $id): ?SoftwareVersion;
}