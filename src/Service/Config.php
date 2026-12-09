<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\ApplicationConfigRepository;
use Deprecated;
use Doctrine\DBAL\Exception\ConnectionException;
use Doctrine\DBAL\Exception\ServerException;
use UnexpectedValueException;

use function preg_replace;
use function strtoupper;

class Config
{
    /**
     * Config constructor.
     */
    public function __construct(protected ApplicationConfigRepository $applicationConfigRepository)
    {
    }

    public function getAuthenticationType(): ?string
    {
        return $this->getValue('ILIOS_AUTHENTICATION_TYPE', 'authentication_type');
    }

    public function getFrontendReleaseVersion(): ?string
    {
        return $this->getValue('ILIOS_FRONTEND_RELEASE_VERSION', 'frontend_release_version');
    }

    public function getFileSystemStoragePath(): ?string
    {
        return $this->getValue('ILIOS_FILE_SYSTEM_STORAGE_PATH', 'file_system_storage_path');
    }

    public function getInstitutionDomain(): ?string
    {
        return $this->getValue('ILIOS_INSTITUTION_DOMAIN', 'institution_domain');
    }

    public function getErrorCaptureEnvironment(): ?string
    {
        return $this->getValue('ILIOS_ERROR_CAPTURE_ENVIRONMENT', 'errorCaptureEnvironment');
    }

    public function getStorageS3Url(): ?string
    {
        return $this->getValue('ILIOS_STORAGE_S3_URL', 'storage_s3_url');
    }

    public function getSupportingLink(): ?string
    {
        return $this->getValue('ILIOS_SUPPORTING_LINK', 'supporting_link');
    }

    public function getTimezone(): ?string
    {
        return $this->getValue('ILIOS_TIMEZONE', 'timezone');
    }

    public function getSearchUploadLimit(): ?string
    {
        return $this->getValue('ILIOS_SEARCH_UPLOAD_LIMIT', 'search_upload_limit');
    }

    public function getTikaUrl(): ?string
    {
        return $this->getValue('ILIOS_TIKA_URL', 'tika_url');
    }

    public function getSearchHosts(): ?string
    {
        return $this->getValue('ILIOS_SEARCH_HOSTS', 'search_hosts');
    }

    public function getSearchHost(): ?string
    {
        return $this->getValue('ILIOS_SEARCH_HOST', 'search_host');
    }

    public function getShibbolethAuthenticationLoginPath(): ?string
    {
        return $this->getValue('ILIOS_SHIBBOLETH_AUTHENTICATION_LOGIN_PATH', 'shibboleth_authentication_login_path');
    }

    public function getShibbolethAuthenticationLogoutPath(): ?string
    {
        return $this->getValue('ILIOS_SHIBBOLETH_AUTHENTICATION_LOGOUT_PATH', 'shibboleth_authentication_logout_path');
    }

    public function getShibbolethAuthenticationUserIdAttribute(): ?string
    {
        return $this->getValue(
            'ILIOS_SHIBBOLETH_AUTHENTICATION_USER_ID_ATTRIBUTE',
            'shibboleth_authentication_user_id_attribute'
        );
    }

    public function hasKeepFrontendUpdated(): ?bool
    {
        return $this->castValueToBool(
            $this->getValue('ILIOS_KEEP_FRONTEND_UPDATED', 'keep_frontend_updated')
        );
    }

    public function hasCasAuthenticationVerifySsl(): ?bool
    {
        return $this->castValueToBool(
            $this->getValue('ILIOS_CAS_AUTHENTICATION_VERIFY_SSL', 'cas_authentication_verify_ssl')
        );
    }

    public function hasAcademicYearCrossesCalendarYearBoundaries(): ?bool
    {
        return $this->castValueToBool(
            $this->getValue(
                'ILIOS_ACADEMIC_YEAR_CROSSES_CALENDAR_YEAR_BOUNDARIES',
                'academic_year_crosses_calendar_year_boundaries',
            )
        );
    }

    public function hasErrorCaptureEnabled(): ?bool
    {
        return $this->castValueToBool(
            $this->getValue(
                'ILIOS_ERROR_CAPTURE_ENABLED',
                'errorCaptureEnabled',
            )
        );
    }

    public function hasLearningMaterialsDisabled(): ?bool
    {
        return $this->castValueToBool(
            $this->getValue(
                'ILIOS_LEARNING_MATERIALS_DISABLED',
                'learningMaterialsDisabled',
            )
        );
    }

    public function hasMaterialStatusEnabled(): ?bool
    {
        return $this->castValueToBool(
            $this->getValue(
                'ILIOS_MATERIAL_STATUS_ENABLED',
                'material_status_enabled',
            )
        );
    }

    public function hasShowCampusNameOfRecord(): ?bool
    {
        return $this->castValueToBool(
            $this->getValue(
                'ILIOS_SHOW_CAMPUS_NAME_OF_RECORD',
                'showCampusNameOfRecord',
            )
        );
    }

    public function hasRequireSecureConnection(): ?bool
    {
        return $this->castValueToBool(
            $this->getValue(
                'ILIOS_REQUIRE_SECURE_CONNECTION',
                'requireSecureConnection',
            )
        );
    }

    /**
     * @psalm-taint-escape redirect
     * @psalm-taint-escape url_component
     */
    public function getCasAuthenticationServer(): ?string
    {
        $envName = 'ILIOS_CAS_AUTHENTICATION_SERVER';
        $dbName = 'cas_authentication_server';

        $value = $this->getValue($envName, $dbName);
        return $this->assertStringOrNull($value, $envName, $dbName);
    }

    public function getCasAuthenticationCertificatePath(): ?string
    {
        $envName = 'ILIOS_CAS_AUTHENTICATION_CERTIFICATE_PATH';
        $dbName = 'cas_authentication_certificate_path';

        $value = $this->getValue($envName, $dbName);
        return $this->assertStringOrNull($value, $envName, $dbName);
    }

    public function getCasAuthenticationVersion(): ?int
    {
        $envName = 'ILIOS_CAS_AUTHENTICATION_VERSION';
        $dbName = 'cas_authentication_version';

        $value = $this->getValue($envName, $dbName);
        return $this->assertIntOrNull($value, $envName, $dbName);
    }

    /**
     * @psalm-taint-escape ssrf
     */
    public function getLdapAuthenticationHost(): ?string
    {
        $envName = 'ILIOS_LDAP_AUTHENTICATION_HOST';
        $dbName = 'ldap_authentication_host';

        $value = $this->getValue($envName, $dbName);
        return $this->assertStringOrNull($value, $envName, $dbName);
    }

    /**
     * @psalm-taint-escape ssrf
     */
    public function getLdapAuthenticationPort(): ?string
    {
        $envName = 'ILIOS_LDAP_AUTHENTICATION_PORT';
        $dbName = 'ldap_authentication_port';

        $value = $this->getValue($envName, $dbName);
        return $this->assertStringOrNull($value, $envName, $dbName);
    }

    /**
     * @psalm-taint-escape ssrf
     */
    public function getLdapAuthenticationBindTemplate(): ?string
    {
        $envName = 'ILIOS_LDAP_AUTHENTICATION_BIND_TEMPLATE';
        $dbName = 'ldap_authentication_bind_template';

        $value = $this->getValue($envName, $dbName);
        return $this->assertStringOrNull($value, $envName, $dbName);
    }

    /**
     * Look in ENV variables first, if this is set there then
     * go ahead and ignore the DB
     */
    #[Deprecated(message: "use setting-specific getters instead.")]
    public function get(string $name): string|bool|int|null
    {
        $snakeName = $this->camelToSnake($name);
        $envName = 'ILIOS_' .  strtoupper($snakeName);
        $result = $this->getValueFromEnv($envName);
        if (null === $result) {
            $result = $this->getValueFromDb($name);
        }
        return $result;
    }

    /**
     * Cascading lookup of a config value by its name. If no value can be found in the env settings,
     * then the lookup falls through to the database.
     * @param string $envName The environment config var name.
     * @param string $dbName The database config var name.
     * @return string|bool|int|null The retrieved value.
     */
    protected function getValue(string $envName, string $dbName): string|bool|int|null
    {
        $result = $this->getValueFromEnv($envName);
        if (!is_null($result)) {
            return $result;
        }
        return $this->getValueFromDb($dbName);
    }

    /**
     * See if there is an environmental variable for this var
     */
    protected function getValueFromEnv(string $name): string|bool|null
    {
        $result = null;
        if (isset($_ENV[$name])) {
            $result = $_ENV[$name];
        }
        if ($result === null && isset($_SERVER[$name])) {
            $result = $_SERVER[$name];
        }
        if (is_bool($result)) {
            return $result;
        }
        if ($result !== null) {
            $lowerCaseResult = strtolower($result);
            if (in_array($lowerCaseResult, ['null', 'false', 'true'])) {
                $result = json_decode($lowerCaseResult);
            }
        }

        return $result;
    }

    /**
     * Get the value from the database.
     * If there is a problem connecting to the DB or with the tables we
     * just return null
     *
     */
    protected function getValueFromDb(string $name): string|null
    {
        try {
            return $this->applicationConfigRepository->getValue($name);
        } catch (ServerException | ConnectionException) {
            return null;
        }
    }

    protected function castValueToInt(string $value): ?int
    {
        return (int) json_decode($value);
    }

    protected function castValueToBool(string $value): ?bool
    {
        return (bool) json_decode($value);
    }

    /**
     * Convert camelCaseString to camel_case_string
     */
    protected function camelToSnake(string $str): string
    {
        $rhett = preg_replace('/[A-Z]/', '_$0', $str);
        $rhett = preg_replace('/[-\s]/', '_', $rhett);
        return strtolower($rhett);
    }

    protected function assertStringOrNull(mixed $value, string $envName, string $dbName): ?string
    {
        if (!is_null($value) && !is_string($value)) {
            throw new UnexpectedValueException(
                sprintf(
                    'Invalid value type for config setting "%s"/"%s". Should have been a string or null, but was %s.',
                    $envName,
                    $dbName,
                    gettype($value)
                )
            );
        }
        return $value;
    }

    protected function assertIntOrNull(mixed $value, string $envName, string $dbName): ?int
    {
        if (is_string($value)) {
            $value = $this->castValueToInt($value);
        }

        if (!is_null($value) && !is_int($value)) {
            throw new UnexpectedValueException(
                sprintf(
                    'Invalid value type for config setting "%s"/"%s". Should have been an integer or null, but was %s.',
                    $envName,
                    $dbName,
                    gettype($value)
                )
            );
        }
        return $value;
    }

    protected function assertBoolOrNull(mixed $value, string $envName, string $dbName): ?bool
    {
        if (is_string($value)) {
            $value = $this->castValueToBool($value);
        }
        if (!is_null($value) && !is_bool($value)) {
            throw new UnexpectedValueException(
                sprintf(
                    'Invalid value type for config setting "%s"/"%s". Should have been a boolean or null, but was %s.',
                    $envName,
                    $dbName,
                    gettype($value)
                )
            );
        }
        return $value;
    }
}
