<?php

namespace App\Entity;

use App\Repository\SoftwareVersionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SoftwareVersionRepository::class)]
#[ORM\Table(name: 'software_version')]
#[ORM\UniqueConstraint(name: 'uniq_version_hw_lci', columns: ['system_version', 'hw_type', 'is_lci'])]
class SoftwareVersion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /** Human-readable product name, e.g. "MMI Prime CIC" or "LCI MMI PRO NBT" */
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    private string $name = '';

    /**
     * Version string exactly as shown in the MMI (without leading "v"),
     * e.g. "3.3.7.mmipri.c"
     */
    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    private string $systemVersion = '';

    /** Hardware platform: "CIC", "NBT", or "EVO" */
    #[ORM\Column(length: 10)]
    #[Assert\NotBlank]
    #[Assert\Choice(choices: ['CIC', 'NBT', 'EVO'])]
    private string $hwType = '';

    /** Whether this belongs to the LCI (facelift) hardware generation */
    #[ORM\Column]
    private bool $isLci = false;

    /** Google Drive link for the ST-chip firmware package */
    #[ORM\Column(length: 500)]
    private string $stLink = '';

    /** Google Drive link for the GD-chip firmware package */
    #[ORM\Column(length: 500)]
    private string $gdLink = '';

    /** Legacy combined-variants folder link (kept for backwards compatibility) */
    #[ORM\Column(length: 500)]
    private string $legacyLink = '';

    /** Whether this is the latest released version for this product / hw combination */
    #[ORM\Column]
    private bool $isLatest = false;

    // ── Getters & setters ─────────────────────────────────────────────────────

    public function getId(): ?int { return $this->id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }

    public function getSystemVersion(): string { return $this->systemVersion; }
    public function setSystemVersion(string $v): static { $this->systemVersion = ltrim($v, 'vV'); return $this; }

    public function getHwType(): string { return $this->hwType; }
    public function setHwType(string $hwType): static { $this->hwType = strtoupper($hwType); return $this; }

    public function isLci(): bool { return $this->isLci; }
    public function setIsLci(bool $isLci): static { $this->isLci = $isLci; return $this; }

    public function getStLink(): string { return $this->stLink; }
    public function setStLink(?string $stLink): static { $this->stLink = $stLink ?? ''; return $this; }

    public function getGdLink(): string { return $this->gdLink; }
    public function setGdLink(?string $gdLink): static { $this->gdLink = $gdLink ?? ''; return $this; }

    public function getLegacyLink(): string { return $this->legacyLink; }
    public function setLegacyLink(?string $link): static { $this->legacyLink = $link ?? ''; return $this; }

    public function isLatest(): bool { return $this->isLatest; }
    public function setIsLatest(bool $isLatest): static { $this->isLatest = $isLatest; return $this; }
}