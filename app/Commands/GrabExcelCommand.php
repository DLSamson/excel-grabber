<?php

namespace ExcelGrabber\Commands;

use ExcelGrabber\Domains\ExcelGrabber\Actions\ExtractCellsFromFileAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\RenderCellsAsHtmlAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\RenderCellsAsJsonAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\ResolveTemplateFileNameForExcelFile;
use ExcelGrabber\Domains\ExcelGrabber\Actions\SaveRenderToFileAction;
use ExcelGrabber\RecursiveFileFinder;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class GrabExcelCommand extends Command
{
    public function __construct(
        protected ExtractCellsFromFileAction $extractCellsFromFileAction,
        protected RenderCellsAsJsonAction $renderCellsAsJsonAction,
        protected ResolveTemplateFileNameForExcelFile $resolveTemplateFileNameForExcelFile,
        protected RenderCellsAsHtmlAction $renderCellsAsHtmlAction,
        protected SaveRenderToFileAction $saveRenderToFileAction,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setName('grab-excel')
            ->setDescription('Grabs excel files into json and html files')
            ->addOption('file', '-f',InputOption::VALUE_OPTIONAL, 'A path to file to grab from, otherwise will grab all files from uploads folder')
            ->addOption('template', '-t', InputOption::VALUE_OPTIONAL, 'A template name to render in', 'default')
            ->addOption('render', '-r', InputOption::VALUE_OPTIONAL, 'Render to json, html, both', 'both');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $inputFile = $input->getOption('file');
        $filePath = INPUT_DIR."/$inputFile";

        $template = $input->getOption('template');
        $render = $input->getOption('render');

        $output->writeln($inputFile ? "Grabbing only $inputFile" : "Grabbing all files");
        $files = $inputFile ? [$filePath] : RecursiveFileFinder::findPaths(INPUT_DIR);

        if(!$inputFile) {
            $output->writeln($files);
        }

        $progressBar = new ProgressBar($output);
        foreach($progressBar->iterate($files) as $file) {
            $cells = $this->extractCellsFromFileAction->execute($file);

            if(in_array($render, ['json', 'both'])) {
                $json = $this->renderCellsAsJsonAction->execute($cells);
                $this->saveRenderToFileAction->execute($json, OUTPUT_DIR . '/json/' . $file . '.json');
            }

            if(in_array($render, ['html', 'both'])) {
                $templateName = $template ?: $this->resolveTemplateFileNameForExcelFile->execute($file);
                $html = $this->renderCellsAsHtmlAction->execute($cells, $templateName);
                $file = $inputFile ?: pathinfo($file, PATHINFO_FILENAME);
                $this->saveRenderToFileAction->execute($html, OUTPUT_DIR . '/html/' . $file . '.html');
            }
        }

        return Command::SUCCESS;
    }
}