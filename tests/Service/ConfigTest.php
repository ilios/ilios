<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Repository\ApplicationConfigRepository;
use App\Service\Config;
use App\Tests\TestCase;
use Mockery as m;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Class LoggerQueueTest
 * @package App\Tests\Classes
 */
final class ConfigTest extends TestCase
{
    public function testPullsFromENVFirst(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = '123Test';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = $value;
        $result = $config->get($key);
        $this->assertEquals($value, $result);
        unset($_ENV[$envKey]);
    }

    public function testPullsFromDBIfNoEnv(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = '123Test';
        $key = 'random-key-99';
        $repository->shouldReceive('getValue')->with($key)->once()->andReturn($value);
        $result = $config->get($key);
        $this->assertEquals($value, $result);
    }

    public function testConvertsStringFalseToBooleanFalse(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = 'false';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = $value;
        $result = $config->get($key);
        $this->assertTrue($result === false);
        unset($_ENV[$envKey]);
    }

    public function testConvertsStringTrueToBooleanTrue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = 'true';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = $value;
        $result = $config->get($key);
        $this->assertTrue($result === true);
        unset($_ENV[$envKey]);
    }

    public function testConvertsStringNullToNullNull(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = 'null';
        $repository->shouldReceive('getValue')->with($key)->once();
        $config->get($key);
        unset($_ENV[$envKey]);
    }

    public function testConvertsUppercaseStringFalseToBooleanFalse(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = 'FALSE';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = $value;
        $result = $config->get($key);
        $this->assertTrue($result === false);
        unset($_ENV[$envKey]);
    }

    public function testConvertsUppercaseStringTrueToBooleanTrue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = 'TRUE';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = $value;
        $result = $config->get($key);
        $this->assertTrue($result === true);
        unset($_ENV[$envKey]);
    }

    public function testConvertsUppercaseStringNullToNullNull(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = 'NULL';
        $repository->shouldReceive('getValue')->with($key)->once();
        $config->get($key);
        unset($_ENV[$envKey]);
    }

    public function testDoesNotOverwriteEnvWithServer(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = '123Test';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = $value;
        $_SERVER[$envKey] = 'bad';
        $result = $config->get($key);
        $this->assertEquals($value, $result);
        unset($_SERVER[$envKey]);
        unset($_ENV[$envKey]);
    }

    public function testLooksInServerIfEnvIsNull(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = '123Test';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = null;
        $_SERVER[$envKey] = $value;
        $result = $config->get($key);
        $this->assertEquals($value, $result);
        unset($_SERVER[$envKey]);
        unset($_ENV[$envKey]);
    }

    public function testLooksInServerIfEnvIsNotSet(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = '123Test';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_SERVER[$envKey] = $value;
        $result = $config->get($key);
        $this->assertEquals($value, $result);
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationHostFromEnv(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_LDAP_AUTHENTICATION_HOST';
        $_ENV[$envKey] = $value;
        $this->assertEquals($expected, $config->getLdapAuthenticationHost());
        unset($_ENV[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationHostFromServer(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_LDAP_AUTHENTICATION_HOST';
        $_SERVER[$envKey] = $value;
        $this->assertEquals($expected, $config->getLdapAuthenticationHost());
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationHostFromDb(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('ldap_authentication_host')->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->getLdapAuthenticationHost());
    }

    public function testGetLdapAuthenticationHostNoValue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('ldap_authentication_host')->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->getLdapAuthenticationHost());
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationPortFromEnv(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_LDAP_AUTHENTICATION_PORT';
        $_ENV[$envKey] = $value;
        $this->assertEquals($expected, $config->getLdapAuthenticationPort());
        unset($_ENV[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationPortFromServer(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_LDAP_AUTHENTICATION_PORT';
        $_SERVER[$envKey] = $value;
        $this->assertEquals($expected, $config->getLdapAuthenticationPort());
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationPortFromDb(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('ldap_authentication_port')->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->getLdapAuthenticationPort());
    }

    public function testGetLdapAuthenticationPortNoValue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('ldap_authentication_port')->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->getLdapAuthenticationPort());
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationBindTemplateFromEnv(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_LDAP_AUTHENTICATION_BIND_TEMPLATE';
        $_ENV[$envKey] = $value;
        $this->assertEquals($expected, $config->getLdapAuthenticationBindTemplate());
        unset($_ENV[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationBindTemplateFromServer(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_LDAP_AUTHENTICATION_BIND_TEMPLATE';
        $_SERVER[$envKey] = $value;
        $this->assertEquals($expected, $config->getLdapAuthenticationBindTemplate());
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationBindTemplateFromDb(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('ldap_authentication_bind_template')->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->getLdapAuthenticationBindTemplate());
    }

    public function testGetLdapAuthenticationBindTemplateNoValue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('ldap_authentication_bind_template')->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->getLdapAuthenticationBindTemplate());
    }

    #[DataProvider('intValueProvider')]
    public function testGetCasAuthenticationVersionFromEnv(string $value, int $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_CAS_AUTHENTICATION_VERSION';
        $_ENV[$envKey] = $value;
        $this->assertEquals($expected, $config->getCasAuthenticationVersion());
        unset($_ENV[$envKey]);
    }

    #[DataProvider('intValueProvider')]
    public function testGetCasAuthenticationVersionFromServer(string $value, int $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_CAS_AUTHENTICATION_VERSION';
        $_SERVER[$envKey] = $value;
        $this->assertEquals($expected, $config->getCasAuthenticationVersion());
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('intValueProvider')]
    public function testGetCasAuthenticationVersionFromDb(string $value, int $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('cas_authentication_version')->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->getCasAuthenticationVersion());
    }

    public function testGetCasAuthenticationVersionNoValue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('cas_authentication_version')->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->getCasAuthenticationVersion());
    }

    #[DataProvider('boolValueProvider')]
    public function testHasCasAuthenticationVerifySslFromEnv(string $value, bool $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_CAS_AUTHENTICATION_VERIFY_SSL';
        $_ENV[$envKey] = $value;
        $this->assertEquals($expected, $config->hasCasAuthenticationVerifySsl());
        unset($_ENV[$envKey]);
    }

    #[DataProvider('boolValueProvider')]
    public function testHasCasAuthenticationVerifySslFromServer(string $value, bool $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_CAS_AUTHENTICATION_VERIFY_SSL';
        $_SERVER[$envKey] = $value;
        $this->assertEquals($expected, $config->hasCasAuthenticationVerifySsl());
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('boolValueProvider')]
    public function testHasCasAuthenticationVerifySslFromDb(string $value, bool $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('cas_authentication_verify_ssl')->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->hasCasAuthenticationVerifySsl());
    }

    public function testHasCasAuthenticationVerifySsl(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('cas_authentication_verify_ssl')->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->hasCasAuthenticationVerifySsl());
    }

    #[DataProvider('stringValueProvider')]
    public function testGetCasAuthenticationServerFromEnv(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_CAS_AUTHENTICATION_SERVER';
        $_ENV[$envKey] = $value;
        $this->assertEquals($expected, $config->getCasAuthenticationServer());
        unset($_ENV[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetCasAuthenticationServerFromServer(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_CAS_AUTHENTICATION_SERVER';
        $_SERVER[$envKey] = $value;
        $this->assertEquals($expected, $config->getCasAuthenticationServer());
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetCasAuthenticationServerFromDb(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('cas_authentication_server')->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->getCasAuthenticationServer());
    }

    public function testGetCasAuthenticationServerNoValue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('cas_authentication_server')->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->getCasAuthenticationServer());
    }

    #[DataProvider('stringValueProvider')]
    public function testGetCasAuthenticationCertificatePathFromEnv(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_CAS_AUTHENTICATION_CERTIFICATE_PATH';
        $_ENV[$envKey] = $value;
        $this->assertEquals($expected, $config->getCasAuthenticationCertificatePath());
        unset($_ENV[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetCasAuthenticationCertificatePathFromCertificatePath(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_CAS_AUTHENTICATION_CERTIFICATE_PATH';
        $_SERVER[$envKey] = $value;
        $this->assertEquals($expected, $config->getCasAuthenticationCertificatePath());
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetCasAuthenticationCertificatePathFromDb(string $value, string $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('cas_authentication_certificate_path')->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->getCasAuthenticationCertificatePath());
    }

    public function testGetCasAuthenticationCertificatePathNoValue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('cas_authentication_certificate_path')->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->getCasAuthenticationCertificatePath());
    }

    #[DataProvider('boolValueProvider')]
    public function testHasKeepFrontendUpdatedFromEnv(string $value, bool $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_KEEP_FRONTEND_UPDATED';
        $_ENV[$envKey] = $value;
        $this->assertEquals($expected, $config->hasKeepFrontendUpdated());
        unset($_ENV[$envKey]);
    }

    #[DataProvider('boolValueProvider')]
    public function testHasKeepFrontendUpdatedFromServer(string $value, bool $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $envKey = 'ILIOS_KEEP_FRONTEND_UPDATED';
        $_SERVER[$envKey] = $value;
        $this->assertEquals($expected, $config->hasKeepFrontendUpdated());
        unset($_SERVER[$envKey]);
    }

    #[DataProvider('boolValueProvider')]
    public function testHasKeepFrontendUpdatedFromDb(string $value, bool $expected): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('keep_frontend_updated')->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->hasKeepFrontendUpdated());
    }

    public function testHasKeepFrontendUpdatedNoValue(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with('keep_frontend_updated')->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->hasKeepFrontendUpdated());
    }

    public static function stringValueProvider(): array
    {
        return [
            ['', ''],
            ['foo', 'foo'],
        ];
    }

    public static function intValueProvider(): array
    {
        return [
            ['', 0],
            ['0', 0],
            ['1', 1],
            ['3', 3],
        ];
    }

    public static function boolValueProvider(): array
    {
        return [
            ['1', true],
            ['true', true],
            ['0', false],
            ['false', false],
        ];
    }
}
