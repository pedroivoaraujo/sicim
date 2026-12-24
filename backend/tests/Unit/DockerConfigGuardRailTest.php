<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class DockerConfigGuardRailTest extends TestCase
{
    public function test_php_85_dockerfile_does_not_compile_opcache_as_shared_extension(): void
    {
        $dockerfilePath = dirname(__DIR__, 3) . '/docker/backend/Dockerfile';
        if (! file_exists($dockerfilePath)) {
            $this->markTestSkipped('Monorepo docker/ directory is not mounted inside this container.');
        }

        $content = file_get_contents($dockerfilePath);
        $this->assertIsString($content);
        $this->assertStringContainsString('FROM php:8.5.13-fpm', $content);

        // Guard rail: no PHP 8.5+, opcache é embutido no core e falha em docker-php-ext-install
        $this->assertDoesNotMatchRegularExpression(
            '/docker-php-ext-install[^\n]*\bopcache\b/',
            $content,
            'PHP 8.5+ já inclui opcache nativamente; não incluir opcache em docker-php-ext-install.'
        );

        // Guard rail: Postgres 19 exige pdo_pgsql no container PHP
        $this->assertStringContainsString('pdo_pgsql', $content);
    }

    public function test_frontend_dockerfile_checks_node_modules_bin_for_anonymous_volume(): void
    {
        $dockerfilePath = dirname(__DIR__, 3) . '/docker/frontend/Dockerfile';
        if (! file_exists($dockerfilePath)) {
            $this->markTestSkipped('Monorepo docker/ directory is not mounted inside this container.');
        }

        $content = file_get_contents($dockerfilePath);
        $this->assertIsString($content);

        // Guard rail: volume anônimo /app/node_modules cria diretório vazio; verificar .bin
        $this->assertStringContainsString('node_modules/.bin', $content);
    }
}
