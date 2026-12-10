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
        $result = $config->get($key);
        $this->assertNull($result);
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
        $result = $config->get($key);
        $this->assertNull($result);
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

    public function testDoesntLooksInServerIfEnvIsNull(): void
    {
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $value = '123Test';
        $key = 'random-key-99';
        $envKey = 'ILIOS_RANDOM_KEY_99';
        $_ENV[$envKey] = 'null';
        $_SERVER[$envKey] = $value;
        $result = $config->get($key);
        $this->assertNull($result);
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
        $this->getConfigFromTest(
            'ILIOS_LDAP_AUTHENTICATION_HOST',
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

    // this test stands in for all other setting-specific getters, since
    // they all retrieve their data through the same non-public method.
    public function testGetLdapAuthenticationNullValueInEnv(): void
    {
        $key = 'ILIOS_LDAP_AUTHENTICATION_HOST';
        $repository = m::mock(ApplicationConfigRepository::class);
        $config = new Config($repository);
        $_ENV[$key] = 'null';
        $result = $config->getLdapAuthenticationHost();
        $repository->shouldNotHaveReceived('getValue');
        $this->assertNull($result);
        unset($_ENV[$key]);
    }

    #[DataProvider('stringValueProvider')]
    public function testGetLdapAuthenticationPort(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_LDAP_AUTHENTICATION_PORT',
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
        $this->getConfigFromTest(
            'ILIOS_LDAP_AUTHENTICATION_BIND_TEMPLATE',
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
        $this->getConfigFromTest(
            'ILIOS_CAS_AUTHENTICATION_VERSION',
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
        $this->getConfigFromTest(
            'ILIOS_CAS_AUTHENTICATION_VERIFY_SSL',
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
        $this->getConfigFromTest(
            'ILIOS_CAS_AUTHENTICATION_SERVER',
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
        $this->getConfigFromTest(
            'ILIOS_CAS_AUTHENTICATION_CERTIFICATE_PATH',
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
    public function testHasKeepFrontendUpdated(string $value, bool $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_KEEP_FRONTEND_UPDATED',
            'keep_frontend_updated',
            'hasKeepFrontendUpdated',
            $value,
            $expected
        );
    }

    public function testHasKeepFrontendUpdatedNoValue(): void
    {
        $this->noValueTest('keep_frontend_updated', 'hasKeepFrontendUpdated');
    }

    #[DataProvider('boolValueProvider')]
    public function testHasMaterialStatusEnabled(string $value, bool $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_MATERIAL_STATUS_ENABLED',
            'material_status_enabled',
            'hasMaterialStatusEnabled',
            $value,
            $expected
        );
    }

    public function testHasMaterialStatusEnabledNoValue(): void
    {
        $this->noValueTest('material_status_enabled', 'hasMaterialStatusEnabled');
    }

    #[DataProvider('boolValueProvider')]
    public function testHasRequireSecureConnection(string $value, bool $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_REQUIRE_SECURE_CONNECTION',
            'requireSecureConnection',
            'hasRequireSecureConnection',
            $value,
            $expected
        );
    }

    public function testHasRequireSecureConnectionNoValue(): void
    {
        $this->noValueTest('requireSecureConnection', 'hasRequireSecureConnection');
    }

    #[DataProvider('boolValueProvider')]
    public function testHasShowCampusNameOfRecord(string $value, bool $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_SHOW_CAMPUS_NAME_OF_RECORD',
            'showCampusNameOfRecord',
            'hasShowCampusNameOfRecord',
            $value,
            $expected
        );
    }

    public function testHasShowCampusNameOfRecordNoValue(): void
    {
        $this->noValueTest('showCampusNameOfRecord', 'hasShowCampusNameOfRecord');
    }

    #[DataProvider('boolValueProvider')]
    public function testHasAcademicYearCrossesCalendarYearBoundaries(string $value, bool $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_ACADEMIC_YEAR_CROSSES_CALENDAR_YEAR_BOUNDARIES',
            'academic_year_crosses_calendar_year_boundaries',
            'hasAcademicYearCrossesCalendarYearBoundaries',
            $value,
            $expected
        );
    }

    public function testHasAcademicYearCrossesCalendarYearBoundariesNoValue(): void
    {
        $this->noValueTest(
            'academic_year_crosses_calendar_year_boundaries',
            'hasAcademicYearCrossesCalendarYearBoundaries',
        );
    }

    #[DataProvider('boolValueProvider')]
    public function testHasErrorCaptureEnabled(string $value, bool $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_ERROR_CAPTURE_ENABLED',
            'errorCaptureEnabled',
            'hasErrorCaptureEnabled',
            $value,
            $expected
        );
    }

    public function testHasErrorCaptureEnabledNoValue(): void
    {
        $this->noValueTest(
            'errorCaptureEnabled',
            'hasErrorCaptureEnabled',
        );
    }

    #[DataProvider('stringValueProvider')]
    public function testGetErrorCaptureEnvironment(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_ERROR_CAPTURE_ENVIRONMENT',
            'errorCaptureEnvironment',
            'getErrorCaptureEnvironment',
            $value,
            $expected
        );
    }

    public function testGetErrorCaptureEnvironmentNoValue(): void
    {
        $this->noValueTest('errorCaptureEnvironment', 'getErrorCaptureEnvironment');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetFrontendReleaseVersion(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_FRONTEND_RELEASE_VERSION',
            'frontend_release_version',
            'getFrontendReleaseVersion',
            $value,
            $expected
        );
    }

    public function testGetFrontendReleaseVersionNoValue(): void
    {
        $this->noValueTest('frontend_release_version', 'getFrontendReleaseVersion');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetTikaUrl(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_TIKA_URL',
            'tika_url',
            'getTikaUrl',
            $value,
            $expected
        );
    }

    public function testGetTikaUrlNoValue(): void
    {
        $this->noValueTest('tika_url', 'getTikaUrl');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetSearchHosts(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_SEARCH_HOSTS',
            'search_hosts',
            'getSearchHosts',
            $value,
            $expected
        );
    }

    public function testGetSearchHostsNoValue(): void
    {
        $this->noValueTest('search_hosts', 'getSearchHosts');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetSearchHost(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_SEARCH_HOST',
            'search_host',
            'getSearchHost',
            $value,
            $expected
        );
    }

    public function testGetSearchHostNoValue(): void
    {
        $this->noValueTest('search_host', 'getSearchHost');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetShibbolethAuthenticationLoginPath(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_SHIBBOLETH_AUTHENTICATION_LOGIN_PATH',
            'shibboleth_authentication_login_path',
            'getShibbolethAuthenticationLoginPath',
            $value,
            $expected
        );
    }

    public function testGetShibbolethAuthenticationLoginPathNoValue(): void
    {
        $this->noValueTest('shibboleth_authentication_login_path', 'getShibbolethAuthenticationLoginPath');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetShibbolethAuthenticationLogoutPath(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_SHIBBOLETH_AUTHENTICATION_LOGOUT_PATH',
            'shibboleth_authentication_logout_path',
            'getShibbolethAuthenticationLogoutPath',
            $value,
            $expected
        );
    }

    public function testGetShibbolethAuthenticationLogoutPathNoValue(): void
    {
        $this->noValueTest('shibboleth_authentication_logout_path', 'getShibbolethAuthenticationLogoutPath');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetShibbolethAuthenticationUserIdAttribute(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_SHIBBOLETH_AUTHENTICATION_USER_ID_ATTRIBUTE',
            'shibboleth_authentication_user_id_attribute',
            'getShibbolethAuthenticationUserIdAttribute',
            $value,
            $expected
        );
    }

    public function testGetShibbolethAuthenticationUserIdAttributeNoValue(): void
    {
        $this->noValueTest(
            'shibboleth_authentication_user_id_attribute',
            'getShibbolethAuthenticationUserIdAttribute'
        );
    }

    #[DataProvider('stringValueProvider')]
    public function testInstitutionDomain(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_INSTITUTION_DOMAIN',
            'institution_domain',
            'getInstitutionDomain',
            $value,
            $expected
        );
    }

    public function testGetInstitutionDomainNoValue(): void
    {
        $this->noValueTest('institution_domain', 'getInstitutionDomain');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetStorageS3Url(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_STORAGE_S3_URL',
            'storage_s3_url',
            'getStorageS3Url',
            $value,
            $expected
        );
    }

    public function testGetStorageS3UrlNoValue(): void
    {
        $this->noValueTest('storage_s3_url', 'getStorageS3Url');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetSupportingLink(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_SUPPORTING_LINK',
            'supporting_link',
            'getSupportingLink',
            $value,
            $expected
        );
    }

    public function testGetSupportingLinkNoValue(): void
    {
        $this->noValueTest('supporting_link', 'getSupportingLink');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetTimezone(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_TIMEZONE',
            'timezone',
            'getTimezone',
            $value,
            $expected
        );
    }

    public function testGetTimezoneNoValue(): void
    {
        $this->noValueTest('timezone', 'getTimezone');
    }

    #[DataProvider('stringValueProvider')]
    public function testGetSearchUploadLimit(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_SEARCH_UPLOAD_LIMIT',
            'search_upload_limit',
            'getSearchUploadLimit',
            $value,
            $expected
        );
    }

    public function testGetSearchUploadLimitNoValue(): void
    {
        $this->noValueTest('search_upload_limit', 'getSearchUploadLimit');
    }


    #[DataProvider('boolValueProvider')]
    public function testHasLearningMaterialsDisabled(string $value, bool $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_LEARNING_MATERIALS_DISABLED',
            'learningMaterialsDisabled',
            'hasLearningMaterialsDisabled',
            $value,
            $expected
        );
    }

    public function testHasLearningMaterialsDisabledNoValue(): void
    {
        $this->noValueTest(
            'learningMaterialsDisabled',
            'hasLearningMaterialsDisabled',
        );
    }
    #[DataProvider('stringValueProvider')]
    public function testGetAuthenticationType(string $value, string $expected): void
    {
        $this->getConfigFromTest(
            'ILIOS_AUTHENTICATION_TYPE',
            'authentication_type',
            'getAuthenticationType',
            $value,
            $expected
        );
    }

    public function testGetAuthenticationTypeNoValue(): void
    {
        $this->noValueTest('authentication_type', 'getAuthenticationType');
    }

    protected function getConfigFromTest(
        string $envConfigName,
        string $dbConfigName,
        string $methodName,
        string $value,
        bool|int|string $expected
    ): void {

        $this->fromEnvTest($envConfigName, $methodName, $value, $expected);
        $this->fromServerTest($envConfigName, $methodName, $value, $expected);
        $this->fromDbTest($dbConfigName, $methodName, $value, $expected);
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
