<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class BackendHealthTest extends TestCase
{
    public function testRequiredBackendFilesExist(): void
    {
        $this->assertFileExists('client/login.php');
        $this->assertFileExists('client/register.php');
        $this->assertFileExists('client/produk.php');
        $this->assertFileExists('server/api/README.md');
    }

    public function testCiFailureCheck(): void
    {
        $this->assertTrue(false, 'Tes CI sengaja dibuat gagal');
    }
}
