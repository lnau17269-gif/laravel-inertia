<?php

namespace Tests\Feature;

use Tests\TestCase;

class DatabaseConfigTest extends TestCase
{
    public function test_mysql_ssl_constant_uses_non_deprecated_name_when_available(): void
    {
        $config = file_get_contents(base_path('config/database.php'));

        if (PHP_VERSION_ID >= 80500) {
            $this->assertStringNotContainsString('PDO::MYSQL_ATTR_SSL_CA', $config);
            $this->assertStringContainsString('Pdo\\Mysql::ATTR_SSL_CA', $config);
        } else {
            $this->markTestSkipped('PHP 8.5+ is required for this regression check.');
        }
    }
}
