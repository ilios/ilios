<?php

declare(strict_types=1);

namespace App\Tests\Command;

use App\Command\UpdateServiceTokenDescriptionCommand;
use App\Entity\ServiceTokenInterface;
use App\Repository\ServiceTokenRepository;
use Exception;
use Mockery as m;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

/**
 * @package App\Tests\Command
 */
#[Group('cli')]
#[CoversClass(UpdateServiceTokenDescriptionCommand::class)]
final class UpdateServiceTokenDescriptionCommandTest extends KernelTestCase
{
    use MockeryPHPUnitIntegration;

    protected CommandTester $commandTester;
    protected m\MockInterface|ServiceTokenRepository $repository;

    public function setUp(): void
    {
        parent::setUp();
        $this->repository = m::mock(ServiceTokenRepository::class);
        $command = new UpdateServiceTokenDescriptionCommand($this->repository);
        $kernel = self::bootKernel();
        $application = new Application($kernel);
        $application->addCommands([$command]);
        $commandInApp = $application->find($command->getName());
        $this->commandTester = new CommandTester($commandInApp);
    }

    public function tearDown(): void
    {
        parent::tearDown();
        unset($this->commandTester);
        unset($this->repository);
    }

    public function testCommandSucceeds(): void
    {
        $description = 'lorem ipsum';
        $tokenId = '10';
        $serviceTokenMock = m::mock(ServiceTokenInterface::class);
        $serviceTokenMock->shouldReceive('setDescription')->with($description)->once();
        $this->repository->shouldReceive('findOneById')->with($tokenId)->andReturn($serviceTokenMock);
        $this->repository->shouldReceive('update')->with($serviceTokenMock);

        $this->commandTester->execute([
            'id' => $tokenId,
            'description' => $description,
        ]);

        $output = $this->commandTester->getDisplay();
        $this->assertStringStartsWith(
            "Success! Description for token with id #{$tokenId} updated.",
            $output
        );
        $this->assertEquals(Command::SUCCESS, $this->commandTester->getStatusCode());
    }

    #[DataProvider('emptyDescriptionsProvider')]
    public function testCommandFailsWithEmptyDescription(string $description): void
    {
        $tokenId = '10';

        $this->commandTester->execute([
            'id' => $tokenId,
            'description' => $description,
        ]);

        $output = $this->commandTester->getDisplay();
        $this->assertStringStartsWith(
            'The given description is empty. Please provide one.',
            $output
        );
        $this->assertEquals(Command::FAILURE, $this->commandTester->getStatusCode());
    }

    public function testCommandFailsIfTokenCannotBeFound(): void
    {
        $tokenId = '10';
        $description = 'lorem ipsum';
        $this->repository->shouldReceive('findOneById')->with($tokenId)->andReturn(null);

        $this->commandTester->execute([
            'id' => $tokenId,
            'description' => $description,
        ]);

        $output = $this->commandTester->getDisplay();
        $this->assertStringStartsWith(
            "No service token with id #{$tokenId} was found.",
            $output
        );
        $this->assertEquals(Command::FAILURE, $this->commandTester->getStatusCode());
    }

    public function testCommandFailsOnRecordUpdateError(): void
    {
        $tokenId = '10';
        $description = 'lorem ipsum';
        $errorMessage = 'Database went away.';

        $serviceTokenMock = m::mock(ServiceTokenInterface::class);
        $serviceTokenMock->shouldReceive('setDescription')->with($description)->once();
        $this->repository->shouldReceive('findOneById')->with($tokenId)->andReturn($serviceTokenMock);
        $this->repository->shouldReceive('update')->with($serviceTokenMock)->andThrow(new Exception($errorMessage));

        $this->commandTester->execute([
            'id' => $tokenId,
            'description' => $description,
        ]);

        $output = $this->commandTester->getDisplay();
        $this->assertStringStartsWith(
            'Something went wrong while updating the token:',
            $output
        );
        $this->assertStringContainsString(
            $errorMessage,
            $output
        );
        $this->assertEquals(Command::FAILURE, $this->commandTester->getStatusCode());
    }

    public static function emptyDescriptionsProvider(): array
    {
        return [
            [''],
            ['  '],
            ["\n"],
        ];
    }
}
