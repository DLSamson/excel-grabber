<?php

namespace ExcelGrabber\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class EchoCommand extends Command
{
    protected function configure(): void
    {
        $this->setName('echo')
            ->setDescription('Echo output')
            ->addArgument('value', InputArgument::REQUIRED);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $value = $input->getArgument('value');

        $output->write($value);

        return Command::SUCCESS;
    }
}