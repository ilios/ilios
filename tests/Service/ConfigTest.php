<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Repository\ApplicationConfigRepository;
use App\Service\Config;
use App\Tests\TestCase;
use Mockery as m;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @package App\Tests\Service
 */
#[CoversClass(Config::class)]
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
    public function testGetLdapAuthenticationHost(string $value, string $expected): void
    {
        $this->fromEnvTest(
            'ILIOS_LDAP_AUTHENTICATION_HOST',
            'getLdapAuthenticationHost',
            $value,
            $expected
        );
        $this->fromServerTest(
            'ILIOS_LDAP_AUTHENTICATION_HOST',
            'getLdapAuthenticationHost',
            $value,
            $expected
        );
        $this->fromDbTest(
            'ldap_authentication_host',
            'getLdapAuthenticationHost',
            $value,
            $expected
        );
    }

    public function testGetLdapAuthenticationHostNoValue(): void
    {
        $this->noValueTest('ldap_authentication_host', 'getLdapAuthenticationHost');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationPort(string $value, string $expected): void
    {
        $this->fromEnvTest(
            'ILIOS_LDAP_AUTHENTICATION_PORT',
            'getLdapAuthenticationPort',
            $value,
            $expected
        );
        $this->fromServerTest(
            'ILIOS_LDAP_AUTHENTICATION_PORT',
            'getLdapAuthenticationPort',
            $value,
            $expected
        );
        $this->fromDbTest(
            'ldap_authentication_port',
            'getLdapAuthenticationPort',
            $value,
            $expected
        );
    }

    public function testGetLdapAuthenticationPortNoValue(): void
    {
        $this->noValueTest('ldap_authentication_port', 'getLdapAuthenticationPort');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationBindTemplate(string $value, string $expected): void
    {
        $this->fromEnvTest(
            'ILIOS_LDAP_AUTHENTICATION_BIND_TEMPLATE',
            'getLdapAuthenticationBindTemplate',
            $value,
            $expected
        );
        $this->fromServerTest(
            'ILIOS_LDAP_AUTHENTICATION_BIND_TEMPLATE',
            'getLdapAuthenticationBindTemplate',
            $value,
            $expected
        );
        $this->fromDbTest(
            'ldap_authentication_bind_template',
            'getLdapAuthenticationBindTemplate',
            $value,
            $expected
        );
    }

    public function testGetLdapAuthenticationBindTemplateNoValue(): void
    {
        $this->noValueTest('ldap_authentication_bind_template', 'getLdapAuthenticationBindTemplate');
    }

    #[DataProvider('intValueProvider')]
    public function testGetCasAuthenticationVersion(string $value, int $expected): void
    {
        $this->fromEnvTest(
            'ILIOS_CAS_AUTHENTICATION_VERSION',
            'getCasAuthenticationVersion',
            $value,
            $expected
        );
        $this->fromServerTest(
            'ILIOS_CAS_AUTHENTICATION_VERSION',
            'getCasAuthenticationVersion',
            $value,
            $expected
        );
        $this->fromDbTest(
            'cas_authentication_version',
            'getCasAuthenticationVersion',
            $value,
            $expected
        );
    }

    public function testGetCasAuthenticationVersionNoValue(): void
    {
        $this->noValueTest('cas_authentication_version', 'getCasAuthenticationVersion');
    }

    #[DataProvider('boolValueProvider')]
    public function testHasCasAuthenticationVerifySsl(string $value, bool $expected): void
    {
        $this->fromEnvTest(
            'ILIOS_CAS_AUTHENTICATION_VERIFY_SSL',
            'hasCasAuthenticationVerifySsl',
            $value,
            $expected
        );
        $this->fromServerTest(
            'ILIOS_CAS_AUTHENTICATION_VERIFY_SSL',
            'hasCasAuthenticationVerifySsl',
            $value,
            $expected
        );
        $this->fromDbTest(
            'cas_authentication_verify_ssl',
            'hasCasAuthenticationVerifySsl',
            $value,
            $expected
        );
    }

    public function testHasCasAuthenticationVerifySslNoValue(): void
    {
        $this->noValueTest('cas_authentication_verify_ssl', 'hasCasAuthenticationVerifySsl');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetCasAuthenticationServer(string $value, string $expected): void
    {
        $this->fromEnvTest(
            'ILIOS_CAS_AUTHENTICATION_SERVER',
            'getCasAuthenticationServer',
            $value,
            $expected
        );
        $this->fromServerTest(
            'ILIOS_CAS_AUTHENTICATION_SERVER',
            'getCasAuthenticationServer',
            $value,
            $expected
        );
        $this->fromDbTest(
            'cas_authentication_server',
            'getCasAuthenticationServer',
            $value,
            $expected
        );
    }

    public function testGetCasAuthenticationServerNoValue(): void
    {
        $this->noValueTest('cas_authentication_server', 'getCasAuthenticationServer');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetCasAuthenticationCertificatePath(string $value, string $expected): void
    {
        $this->fromEnvTest(
            'ILIOS_CAS_AUTHENTICATION_CERTIFICATE_PATH',
            'getCasAuthenticationCertificatePath',
            $value,
            $expected
        );
        $this->fromServerTest(
            'ILIOS_CAS_AUTHENTICATION_CERTIFICATE_PATH',
            'getCasAuthenticationCertificatePath',
            $value,
            $expected
        );
        $this->fromDbTest(
            'cas_authentication_certificate_path',
            'getCasAuthenticationCertificatePath',
            $value,
            $expected
        );
    }

    public function testGetCasAuthenticationCertificatePathNoValue(): void
    {
        $this->noValueTest('cas_authentication_certificate_path', 'getCasAuthenticationCertificatePath');
    }

    #[DataProvider('boolValueProvider')]
    public function testHasKeepFrontendUpdatedFromEnv(string $value, bool $expected): void
    {
        $this->fromEnvTest('ILIOS_KEEP_FRONTEND_UPDATED', 'hasKeepFrontendUpdated', $value, $expected);
    }

    #[DataProvider('boolValueProvider')]
    public function testHasKeepFrontendUpdatedFromServer(string $value, bool $expected): void
    {
        $this->fromServerTest('ILIOS_KEEP_FRONTEND_UPDATED', 'hasKeepFrontendUpdated', $value, $expected);
    }

    #[DataProvider('boolValueProvider')]
    public function testHasKeepFrontendUpdatedFromDb(string $value, bool $expected): void
    {
        $this->fromDbTest('keep_frontend_updated', 'hasKeepFrontendUpdated', $value, $expected);
    }

    public function testHasKeepFrontendUpdatedNoValue(): void
    {
        $this->noValueTest('keep_frontend_updated', 'hasKeepFrontendUpdated');
    }

    protected function fromEnvTest(
        string $configName,
        string $methodName,
        string $value,
        bool|int|string $expected
    ): void {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $_ENV[$configName] = $value;
        $this->assertEquals($expected, $config->$methodName());
        unset($_ENV[$configName]);
    }

    protected function fromServerTest(
        string $configName,
        string $methodName,
        string $value,
        bool|int|string $expected
    ): void {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $_SERVER[$configName] = $value;
        $this->assertEquals($expected, $config->$methodName());
        unset($_SERVER[$configName]);
    }

    protected function fromDbTest(
        string $configName,
        string $methodName,
        string $value,
        bool|int|string $expected
    ): void {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with($configName)->once()->andReturn($value);
        $config = new Config($repository);
        $this->assertEquals($expected, $config->$methodName());
    }

    protected function noValueTest(string $configName, string $methodName): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $repository->shouldReceive('getValue')->with($configName)->once()->andReturn(null);
        $config = new Config($repository);
        $this->assertNull($config->$methodName());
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
