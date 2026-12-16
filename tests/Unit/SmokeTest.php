<?php

declare(strict_types=1);

namespace WoTackle\Tests\Unit;

use PHPUnit\Framework\TestCase;

final class SmokeTest extends TestCase
{
    public function testVersiPhpMemenuhiSyarat(): void
    {
        $this->assertTrue(version_compare(PHP_VERSION, '8.1.0', '>='));
    }

    public function testPolaKodeTransaksiContoh(): void
    {
        $kode = sprintf('TRX-%s-%03d', '20261212', 1);

        $this->assertMatchesRegularExpression('/^TRX-\d{8}-\d{3}$/', $kode);
    }
}
