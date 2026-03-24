<?php

namespace App\Controller;

use App\Repository\SoftwareVersionRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Replicates the exact behaviour of the original ConnectedSiteController::softwareDownload().
 *
 * POST /api2/carplay/software/version
 *
 * Body params:
 *   version    – firmware version string shown in the MMI
 *   hwVersion  – hardware version string shown in the MMI
 *   mcuVersion – accepted but ignored (not required by the device)
 *
 * HW version patterns
 * -------------------
 * Standard hardware
 *   CPAA_YYYY.MM.DD[_SUFFIX]     → ST chip
 *   CPAA_G_YYYY.MM.DD[_SUFFIX]   → GD chip
 *
 * LCI hardware
 *   B_C_YYYY.MM.DD   → CIC, ST chip
 *   B_N_G_YYYY.MM.DD → NBT, GD chip
 *   B_E_G_YYYY.MM.DD → EVO, GD chip
 */
#[Route('/api2/carplay/software/version', name: 'api_software_version', methods: ['POST'])]
class ApiController extends AbstractController
{
    private const PATTERN_ST      = '/^CPAA_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';
    private const PATTERN_GD      = '/^CPAA_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';
    private const PATTERN_LCI_CIC = '/^B_C_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
    private const PATTERN_LCI_NBT = '/^B_N_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
    private const PATTERN_LCI_EVO = '/^B_E_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';

    private const LATEST_STANDARD = 'v3.3.7';
    private const LATEST_LCI      = 'v3.4.4';

    public function __construct(
        private readonly SoftwareVersionRepositoryInterface $repository,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $version   = trim((string) $request->request->get('version', ''));
        $hwVersion = trim((string) $request->request->get('hwVersion', ''));

        if ($version === '') {
            return $this->json(['msg' => 'Version is required']);
        }
        if ($hwVersion === '') {
            return $this->json(['msg' => 'HW Version is required']);
        }

        // Identify chip variant, hardware type, and LCI flag from hwVersion
        [$isLci, $hwType, $useStLink, $useGdLink] = $this->parseHwVersion($hwVersion);

        if ($hwType === '' && !$isLci) {
            // parseHwVersion returns empty hwType for standard units —
            // we derive it below from the version suffix instead.
            // But if nothing matched at all, the chipVariant booleans are both
            // false, which means the pattern was unrecognised.
            if (!$useStLink && !$useGdLink) {
                return $this->json([
                    'msg' => 'There was a problem identifying your software. Contact us for help. (HW version pattern not recognised)',
                ]);
            }
        }

        // For standard (non-LCI) units the database has separate rows per
        // hardware type, keyed by the last character of the version string.
        if (!$isLci) {
            $hwType = $this->hwTypeFromVersionSuffix($version);
            if ($hwType === '') {
                return $this->json([
                    'versionExist' => false,
                    'msg'          => 'There was a problem identifying your software. Contact us for help.',
                    'link'         => '',
                    'st'           => '',
                    'gd'           => '',
                ]);
            }
        }

        $entry = $this->repository->findMatch($version, $isLci, $hwType);

        if ($entry === null) {
            return $this->json([
                'versionExist' => false,
                'msg'          => 'There was a problem identifying your software. Contact us for help.',
                'link'         => '',
                'st'           => '',
                'gd'           => '',
            ]);
        }

        if ($entry->isLatest()) {
            return $this->json([
                'versionExist' => true,
                'msg'          => 'Your system is upto date!',
                'link'         => '',
                'st'           => '',
                'gd'           => '',
            ]);
        }

        $latestLabel = $isLci ? self::LATEST_LCI : self::LATEST_STANDARD;

        return $this->json([
            'versionExist' => true,
            'msg'          => 'The latest version of software is ' . $latestLabel . ' ',
            'link'         => $entry->getLegacyLink(),
            'st'           => $useStLink ? $entry->getStLink() : '',
            'gd'           => $useGdLink ? $entry->getGdLink() : '',
        ]);
    }

    /**
     * Parse hwVersion into [isLci, hwType, useStLink, useGdLink].
     * For standard units hwType is returned as '' — it is derived later
     * from the software version string suffix.
     *
     * @return array{bool, string, bool, bool}
     */
    private function parseHwVersion(string $hwVersion): array
    {
        if (preg_match(self::PATTERN_LCI_CIC, $hwVersion)) {
            return [true,  'CIC', true,  false];
        }
        if (preg_match(self::PATTERN_LCI_NBT, $hwVersion)) {
            return [true,  'NBT', false, true];
        }
        if (preg_match(self::PATTERN_LCI_EVO, $hwVersion)) {
            return [true,  'EVO', false, true];
        }
        // GD must be tested before ST — CPAA_G_ also satisfies the ST pattern
        if (preg_match(self::PATTERN_GD, $hwVersion)) {
            return [false, '',    false, true];
        }
        if (preg_match(self::PATTERN_ST, $hwVersion)) {
            return [false, '',    true,  false];
        }

        return [false, '', false, false]; // unrecognised
    }

    /**
     * Derive hardware type from the last character of a standard version string:
     *   .c → CIC  |  .b → NBT  |  .e → EVO
     */
    private function hwTypeFromVersionSuffix(string $version): string
    {
        return match (strtolower(substr(ltrim($version, 'vV'), -1))) {
            'c' => 'CIC',
            'b' => 'NBT',
            'e' => 'EVO',
            default => '',
        };
    }
}