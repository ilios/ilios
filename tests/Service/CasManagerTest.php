<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\CasManager;
use App\Service\Config;
use App\Service\Fetch;
use App\Tests\TestCase;
use Mockery as m;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(CasManager::class)]
final class CasManagerTest extends TestCase
{
    protected m\MockInterface|Config $config;
    protected m\MockInterface|Fetch $fetch;
    protected CasManager $casManager;

    public function setUp(): void
    {
        parent::setUp();
        $this->config = m::mock(Config::class);
        $this->fetch = m::mock(Fetch::class);
    }

    /**
     * Remove all mock objects
     */
    public function tearDown(): void
    {
        parent::tearDown();
        unset($this->config);
        unset($this->fetch);
    }

    public function testGetLoginUrl(): void
    {
        $url = 'https://example.org';
        $this->config->shouldReceive('getCasAuthenticationServer')->andReturn($url);
        $this->config->shouldReceive('getCasAuthenticationVersion')->andReturn(null);
        $this->config->shouldReceive('hasCasAuthenticationVerifySsl')->andReturn(null);
        $this->config->shouldReceive('getCasAuthenticationCertificatePath')->andReturn(null);
        $casManager = new CasManager($this->config, $this->fetch);
        $this->assertEquals($url . '/login', $casManager->getLoginUrl());
    }

    public function testGetLoginUrlFailsWithDotsPath(): void
    {
        $url = 'https://example.org/foo/../bar';
        $this->config->shouldReceive('getCasAuthenticationServer')->andReturn($url);
        $this->config->shouldReceive('getCasAuthenticationVersion')->andReturn(null);
        $this->config->shouldReceive('hasCasAuthenticationVerifySsl')->andReturn(null);
        $this->config->shouldReceive('getCasAuthenticationCertificatePath')->andReturn(null);
        $casManager = new CasManager($this->config, $this->fetch);
        $this->expectExceptionMessageIsOrContains('URL path must not contain dot segments.');
        $casManager->getLoginUrl();
    }

    public function testGetLogoutUrl(): void
    {
        $url = 'https://example.org';
        $this->config->shouldReceive('getCasAuthenticationServer')->andReturn($url);
        $this->config->shouldReceive('getCasAuthenticationVersion')->andReturn(null);
        $this->config->shouldReceive('hasCasAuthenticationVerifySsl')->andReturn(null);
        $this->config->shouldReceive('getCasAuthenticationCertificatePath')->andReturn(null);
        $casManager = new CasManager($this->config, $this->fetch);
        $this->assertEquals($url . '/logout', $casManager->getLogoutUrl());
    }

    public function testGetLogoutUrlFailsWithDotsPath(): void
    {
        $url = 'https://example.org/foo/../bar';
        $this->config->shouldReceive('getCasAuthenticationServer')->andReturn($url);
        $this->config->shouldReceive('getCasAuthenticationVersion')->andReturn(null);
        $this->config->shouldReceive('hasCasAuthenticationVerifySsl')->andReturn(null);
        $this->config->shouldReceive('getCasAuthenticationCertificatePath')->andReturn(null);
        $this->expectExceptionMessageIsOrContains('URL path must not contain dot segments.');
        $casManager = new CasManager($this->config, $this->fetch);
        $casManager->getLogoutUrl();
    }
}
