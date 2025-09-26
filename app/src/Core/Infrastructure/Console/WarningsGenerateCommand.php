<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Console;

use App\Core\Application\Service\WarningService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\Table;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:warnings:generate')]
class WarningsGenerateCommand extends Command
{
    public function __construct(private readonly WarningService $warningService)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $reports = $this->warningService->generateAll();
        $rows = [];

        foreach ($reports as $report) {
            $rows[] = [
                $report->category->value,
                $report->added,
                $report->kept,
                $report->closed,
            ];
        }

        $table = new Table($output);
        $table
            ->setHeaders(['Rodzaj ostrzeżenia', 'Dodano', 'Podtrzymano', 'Zamknięto'])
            ->setRows($rows)
            ->setStyle('box-double')
            ->render()
        ;

        return Command::SUCCESS;
    }
}
