<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\ServiceTokenInterface;
use App\Repository\ServiceTokenRepository;
use Exception;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'ilios:service-token:update-description',
    description: 'Updates the description of a given service token.'
)]
class UpdateServiceTokenDescriptionCommand extends Command
{
    public function __construct(protected ServiceTokenRepository $repository)
    {
        parent::__construct();
    }

    public function __invoke(
        SymfonyStyle $io,
        OutputInterface $output,
        #[Argument(description: 'The token ID.')] string $id,
        #[Argument(description: 'The new token description.')] string $description,
    ): int {
        $description = trim($description);
        if ('' === $description) {
            $output->writeln("<error>The given description is empty. Please provide one.</error>");
            return Command::FAILURE;
        }

        /** @var ?ServiceTokenInterface $token */
        $token = $this->repository->findOneById($id);
        if (!$token) {
            $output->writeln("<error>No service token with id #{$id} was found.</error>");
            return Command::FAILURE;
        }

        try {
            $token->setDescription($description);
            $this->repository->update($token);
        } catch (Exception $e) {
            $output->writeln('<error>Something went wrong while updating the token:</error>');
            $output->writeln(sprintf('<error>%s</error>', $e->getMessage()));
            return Command::FAILURE;
        }

        $output->writeln("<info>Success! Description for token with id #{$id} updated.</info>");
        return Command::SUCCESS;
    }
}
