<?php

declare(strict_types=1);

namespace App\Monitor;

use App\Service\Config;
use Laminas\Diagnostics\Check\CheckInterface;
use Laminas\Diagnostics\Result\Failure;
use Laminas\Diagnostics\Result\ResultInterface;
use Laminas\Diagnostics\Result\Success;
use Override;

readonly class ConfigurationValueTypes implements CheckInterface
{
    public const int STRING_OR_NULL = 1;
    public const int INT_OR_NULL = 2;
    public const int BOOL_OR_NULL = 3;

    // todo: add all possible Ilios settings to this list.
    public const array SETTINGS = [
        ['ILIOS_STORAGE_S3_URL', 'storage_s3_url', self::STRING_OR_NULL],
        ['ILIOS_CAS_AUTHENTICATION_VERSION', 'cas_authentication_version', self::INT_OR_NULL],
        ['ILIOS_CAS_AUTHENTICATION_VERIFY_SSL', 'cas_authentication_verify_ssl', self::BOOL_OR_NULL],
    ];

    public function __construct(protected Config $config)
    {
    }

    #[Override]
    public function check(): ResultInterface
    {
        $mismatches = [];
        foreach (self::SETTINGS as [$envName, $dbName, $expectedType]) {
            $val = $this->config->getValue($envName, $dbName);
            $ok = match ($expectedType) {
                self::STRING_OR_NULL => is_string($val) || is_null($val),
                self::BOOL_OR_NULL => is_bool($val) || is_null($val),
                self::INT_OR_NULL => is_int($val) || is_null($val),
            };
            if (!$ok) {
                $mismatches[] = [$envName, $dbName, $expectedType, gettype($val)];
            }
        }

        if (count($mismatches)) {
            $out[] = 'Value type mismatch detected!';
            $out[] = 'The following config settings have values that do not match their expected data types.';
            foreach ($mismatches as [$envName, $dbName, $expectedType, $actualType]) {
                $expectedTypeLabel = match ($expectedType) {
                    self::INT_OR_NULL => 'integer or NULL',
                    self::STRING_OR_NULL => 'string or NULL',
                    self::BOOL_OR_NULL => 'boolean or NULL',
                };
                $out[] = sprintf(
                    'Environment variable "%s" or database entry "%s" has the wrong datatype',
                    $envName,
                    $dbName
                )
                    . sprintf(
                        'The expected value type was "%s", but the actual type is "%s".',
                        $expectedTypeLabel,
                        $actualType
                    );
                return new Failure(implode(PHP_EOL, $out));
            }
        }
        return new Success('All config values meet their expected data types.');
    }

    #[Override]
    public function getLabel(): string
    {
        return 'Configuration settings';
    }
}
