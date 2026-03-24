<?php

namespace App\DataFixtures;

use App\Entity\SoftwareVersion;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

/**
 * Loads all software versions from the original softwareversions.json.
 * Run with:  php bin/console doctrine:fixtures:load
 */
class SoftwareVersionFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        foreach ($this->getData() as $row) {
            $v = new SoftwareVersion();
            $v->setName($row['name']);
            $v->setSystemVersion($row['version']);
            $v->setHwType($row['hw_type']);
            $v->setIsLci($row['is_lci']);
            $v->setStLink($row['st']);
            $v->setGdLink($row['gd']);
            $v->setLegacyLink($row['link']);
            $v->setIsLatest($row['latest']);
            $manager->persist($v);
        }

        $manager->flush();
    }

    private function getData(): array
    {
        // ── Shared Drive URLs ────────────────────────────────────────────────
        $L = [
            'cic_prime'      => 'https://drive.google.com/drive/folders/1SRkHReNFxeAl6mXzOiwyXcdv9CIdPWyE',
            'cic_prime_st'   => 'https://drive.google.com/drive/folders/1wXfribAWWliCvUMQEtdDrnki3he9EKCK',
            'nbt_prime'      => 'https://drive.google.com/drive/folders/1PyoGrao0HT1Nh9RIlYiEoYIODF9xgoJL',
            'nbt_prime_st'   => 'https://drive.google.com/drive/folders/1Bk3ZdyrpsWRT0R3fN7jCYEhnRT1YcEYg',
            'nbt_prime_gd'   => 'https://drive.google.com/drive/folders/1Rv6pVyo2qy0rAIkEVUFJwyItWsRLuiuE',
            'evo_prime'      => 'https://drive.google.com/drive/folders/1F8hm9jIN9vPwxEv2Dqk9ABBxZoqrSQyS',
            'evo_prime_st'   => 'https://drive.google.com/drive/folders/1B6xGokuf5pzV1Y4qZBYlcQ-8uK99Yfff',
            'evo_prime_gd'   => 'https://drive.google.com/drive/folders/1L7Uj4H4La8OMguKGtI0M0b4_DZcFqDlU',
            'cic_pro'        => 'https://drive.google.com/drive/folders/1CGC4iZoX2uvuiMUsA7AYp8n6roc602jJ',
            'cic_pro_st'     => 'https://drive.google.com/drive/folders/1tP5HBhEgZnS4e8boX4MNut1ZZMtObfwD',
            'nbt_pro'        => 'https://drive.google.com/drive/folders/1gwe0Bmq5m1V0oSGjCWDzPIlkqc7dqm3f',
            'nbt_pro_st'     => 'https://drive.google.com/drive/folders/1rCgqberGLDSj9yn2McHVDc-0ydphqHRw',
            'nbt_pro_gd'     => 'https://drive.google.com/drive/folders/1bd61AefAypTICA2PFfJw_5Ly3RCSRkqh',
            'evo_pro'        => 'https://drive.google.com/drive/folders/1Mx1ysAA6_CL8Cx0dva4BSaiT_Bgsypb3',
            'evo_pro_st'     => 'https://drive.google.com/drive/folders/1qsKnjRagUMDDJac6ek4rHwYmKEDOlxB7',
            'evo_pro_gd'     => 'https://drive.google.com/drive/folders/1y2YKwsdAn9hllyBqcR_jPXIZh1CWuP1w',
            'lci_cic_pri_st' => 'https://drive.google.com/drive/folders/1Hl3h1Az7vYzCiUO9RD8x6mvbF_pFAqJS',
            'lci_nbt_pri_gd' => 'https://drive.google.com/drive/folders/1y7pX-EiPzHtV9x29VregYmu8F9q6IGsG',
            'lci_evo_pri_gd' => 'https://drive.google.com/drive/folders/1cG7ECeagNhRDC0VybI-nkjW7MGxxqMDQ',
            'lci_cic_pro_st' => 'https://drive.google.com/drive/folders/10QQWbjgQg_Gt5vZruZzJkeU_9qYg8YYn',
            'lci_nbt_pro_gd' => 'https://drive.google.com/drive/folders/1vaffOAawGnKXnkEKcA6d39JhtOTLwfJV',
            'lci_evo_pro_gd' => 'https://drive.google.com/drive/folders/1Xgj1DXUHMbQON6Sm_wYB76H04HkYBNHV',
        ];

        // Helper: standard row
        $s = static fn(string $name, string $hw, string $ver, string $link, string $st, string $gd, bool $latest) => [
            'name' => $name, 'hw_type' => $hw, 'is_lci' => false,
            'version' => $ver, 'link' => $link, 'st' => $st, 'gd' => $gd, 'latest' => $latest,
        ];

        // Helper: LCI row
        $l = static fn(string $name, string $hw, string $ver, string $st, string $gd, bool $latest) => [
            'name' => $name, 'hw_type' => $hw, 'is_lci' => true,
            'version' => $ver, 'link' => '', 'st' => $st, 'gd' => $gd, 'latest' => $latest,
        ];

        return [
            // ── MMI Prime CIC ────────────────────────────────────────────────
            $s('MMI Prime CIC','CIC','3.1.1.2.mmi.c',   $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.4.mmi.c',   $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.4t.mmi.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.5t.mmi.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.6s.mmi.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.7.mmi.c',   $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.7R4.mmi.c', $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.8.mmi.c',   $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.8R4.mmi.c', $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.1.1.9.mmipri.c',$L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.2.0.mmipri.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.3.0.mmipri.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.3.1.mmipri.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.3.2.mmipri.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.3.3.mmipri.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.3.4.mmipri.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.3.5.mmipri.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.3.6.mmipri.c',  $L['cic_prime'],$L['cic_prime_st'],'',false),
            $s('MMI Prime CIC','CIC','3.3.7.mmipri.c',  $L['cic_prime'],'','',true),

            // ── MMI Prime NBT ────────────────────────────────────────────────
            $s('MMI Prime NBT','NBT','3.1.1.4.mmi.b',   $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.4t.mmi.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.5t.mmi.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.5t4.mmi.b', $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.6s.mmi.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.7.mmi.b',   $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.7R4.mmi.b', $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.8.mmi.b',   $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.8R4.mmi.b', $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.1.1.9.mmipri.b',$L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.2.0.mmipri.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.3.0.mmipri.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.3.1.mmipri.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.3.2.mmipri.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.3.3.mmipri.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.3.4.mmipri.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.3.5.mmipri.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.3.6.mmipri.b',  $L['nbt_prime'],$L['nbt_prime_st'],$L['nbt_prime_gd'],false),
            $s('MMI Prime NBT','NBT','3.3.7.mmipri.b',  $L['nbt_prime'],'','',true),

            // ── MMI Prime EVO ────────────────────────────────────────────────
            $s('MMI Prime EVO','EVO','3.1.1.2.mmi.e',   $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.4.mmi.e',   $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.4t1.mmi.e', $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.5t.mmi.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.6.mmi.e',   $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.6s.mmi.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.7.mmi.e',   $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.7R4.mmi.e', $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.8.mmi.e',   $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.8R4.mmi.e', $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.1.1.9.mmipri.e',$L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.2.0.mmipri.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.3.0.mmipri.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.3.1.mmipri.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.3.2.mmipri.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.3.3.mmipri.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.3.4.mmipri.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.3.5.mmipri.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.3.6.mmipri.e',  $L['evo_prime'],$L['evo_prime_st'],$L['evo_prime_gd'],false),
            $s('MMI Prime EVO','EVO','3.3.7.mmipri.e',  $L['evo_prime'],'','',true),

            // ── MMI PRO CIC ──────────────────────────────────────────────────
            $s('MMI PRO CIC','CIC','3.1.1.8R1.mmipro.c',$L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.1.1.8R3.mmipro.c',$L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.1.1.8R4.mmipro.c',$L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.1.1.9.mmipro.c',  $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.2.0.mmipro.c',    $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.3.0.mmipro.c',    $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.3.1.mmipro.c',    $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.3.2.mmipro.c',    $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.3.3.mmipro.c',    $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.3.4.mmipro.c',    $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.3.5.mmipro.c',    $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.3.6.mmipro.c',    $L['cic_pro'],$L['cic_pro_st'],'',false),
            $s('MMI PRO CIC','CIC','3.3.7.mmipro.c',    $L['cic_pro'],'','',true),

            // ── MMI PRO NBT ──────────────────────────────────────────────────
            $s('MMI PRO NBT','NBT','3.1.1.8R1.mmipro.b',$L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.1.1.8R3.mmipro.b',$L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.1.1.8R4.mmipro.b',$L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.1.1.9.mmipro.b',  $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.2.0.mmipro.b',    $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.3.0.mmipro.b',    $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.3.1.mmipro.b',    $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.3.2.mmipro.b',    $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.3.3.mmipro.b',    $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.3.4.mmipro.b',    $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.3.5.mmipro.b',    $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.3.6.mmipro.b',    $L['nbt_pro'],$L['nbt_pro_st'],$L['nbt_pro_gd'],false),
            $s('MMI PRO NBT','NBT','3.3.7.mmipro.b',    $L['nbt_pro'],'','',true),

            // ── MMI PRO EVO ──────────────────────────────────────────────────
            $s('MMI PRO EVO','EVO','3.1.1.8R1.mmipro.e',$L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.1.1.8R3.mmipro.e',$L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.1.1.8R4.mmipro.e',$L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.1.1.9.mmipro.e',  $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.2.0.mmipro.e',    $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.3.0.mmipro.e',    $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.3.1.mmipro.e',    $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.3.2.mmipro.e',    $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.3.3.mmipro.e',    $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.3.4.mmipro.e',    $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.3.5.mmipro.e',    $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.3.6.mmipro.e',    $L['evo_pro'],$L['evo_pro_st'],$L['evo_pro_gd'],false),
            $s('MMI PRO EVO','EVO','3.3.7.mmipro.e',    $L['evo_pro'],'','',true),

            // ── LCI MMI Prime CIC ────────────────────────────────────────────
            $l('LCI MMI Prime CIC','CIC','3.4.1.mmiprixu.b',$L['lci_cic_pri_st'],'',false),
            $l('LCI MMI Prime CIC','CIC','3.4.2.mmiprilci', $L['lci_cic_pri_st'],'',false),
            $l('LCI MMI Prime CIC','CIC','3.4.4.mmiprilci', '','',true),

            // ── LCI MMI Prime NBT ────────────────────────────────────────────
            $l('LCI MMI Prime NBT','NBT','3.4.1.mmiprixu.b','',$L['lci_nbt_pri_gd'],false),
            $l('LCI MMI Prime NBT','NBT','3.4.2.mmiprilci', '',$L['lci_nbt_pri_gd'],false),
            $l('LCI MMI Prime NBT','NBT','3.4.4.mmiprilci', '','',true),

            // ── LCI MMI Prime EVO ────────────────────────────────────────────
            $l('LCI MMI Prime EVO','EVO','3.4.1.mmiprixu.b','',$L['lci_evo_pri_gd'],false),
            $l('LCI MMI Prime EVO','EVO','3.4.2.mmiprilci', '',$L['lci_evo_pri_gd'],false),
            $l('LCI MMI Prime EVO','EVO','3.4.4.mmiprilci', '','',true),

            // ── LCI MMI PRO CIC ──────────────────────────────────────────────
            $l('LCI MMI PRO CIC','CIC','3.4.1.mmiproxu.b',$L['lci_cic_pro_st'],'',false),
            $l('LCI MMI PRO CIC','CIC','3.4.2.mmiprolci', $L['lci_cic_pro_st'],'',false),
            $l('LCI MMI PRO CIC','CIC','3.4.4.mmiprolci', '','',true),

            // ── LCI MMI PRO NBT ──────────────────────────────────────────────
            $l('LCI MMI PRO NBT','NBT','3.4.1.mmiproxu.b','',$L['lci_nbt_pro_gd'],false),
            $l('LCI MMI PRO NBT','NBT','3.4.2.mmiprolci', '',$L['lci_nbt_pro_gd'],false),
            $l('LCI MMI PRO NBT','NBT','3.4.4.mmiprolci', '','',true),

            // ── LCI MMI PRO EVO ──────────────────────────────────────────────
            $l('LCI MMI PRO EVO','EVO','3.4.1.mmiproxu.b','',$L['lci_evo_pro_gd'],false),
            $l('LCI MMI PRO EVO','EVO','3.4.2.mmiprolci', '',$L['lci_evo_pro_gd'],false),
            $l('LCI MMI PRO EVO','EVO','3.4.4.mmiprolci', '','',true),
        ];
    }
}