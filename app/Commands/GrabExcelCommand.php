<?php

namespace ExcelGrabber\Commands;

use ExcelGrabber\Domains\ExcelGrabber\Actions\ExtractCellsFromFileAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\RenderCellsAsHtmlAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\RenderCellsAsJsonAction;
use ExcelGrabber\Domains\ExcelGrabber\Actions\ResolveTemplateFileNameForExcelFile;
use ExcelGrabber\Domains\ExcelGrabber\Actions\SaveRenderToFileAction;
use ExcelGrabber\RecursiveFileFinder;
use Exception;
use RuntimeException;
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

    /**
     * @throws Exception
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $fileOption = $input->getOption('file');
        $filePath = $this->resolveRealPathForProcessing($fileOption);

        $templateOption = $input->getOption('template');

        $renderOption = $input->getOption('render');
        $this->validateRenderOption($renderOption);

        $mode = $this->getWorkingMode($filePath);
        match ($mode) {
            'dir' => $output->writeln("Grabbing all files in $fileOption"),
            'file' => $output->writeln("Grabbing file $fileOption"),
        };
        $files = $mode === 'file' ? [$filePath] : RecursiveFileFinder::findExcelFiles($filePath);

        if($mode === 'dir') {
            // Also expects an array
            $output->writeln($files);
        }

        $progressBar = new ProgressBar($output);
        foreach($progressBar->iterate($files) as $file) {
            $fileName = pathinfo($file, PATHINFO_FILENAME);
            $cells = $this->extractCellsFromFileAction->execute($file);

            if(in_array($renderOption, ['json', 'both'])) {
                $json = $this->renderCellsAsJsonAction->execute($cells);
                $this->saveRenderToFileAction->execute($json, OUTPUT_DIR . '/json/' . $file . '.json');
            }

            if(in_array($renderOption, ['html', 'both'])) {
                $templateName = $this->resolveTemplateFileNameForExcelFile->execute($file, $templateOption);
                $html = $this->renderCellsAsHtmlAction->execute($cells, $templateName);
                $file = $fileName ?: pathinfo($file, PATHINFO_FILENAME);
                $this->saveRenderToFileAction->execute($html, OUTPUT_DIR . '/html/' . $file . '.html');
            }
        }

        return Command::SUCCESS;
    }

    /**
     * $fileName can be null, directory, file, fullpath
     *
     * @param string|null $fileName
     * @return string
     */
    protected function resolveRealPathForProcessing(?string $fileName): string
    {
        if($fileName === null) {
            return INPUT_DIR;
        }
        else if(is_dir($fileName)) {
            return $fileName;
        }
        else if(is_file(INPUT_DIR."/$fileName")) {
            return INPUT_DIR."/$fileName";
        }
        else if(is_file($fileName)) {
            return $fileName;
        }
        else {
            throw new RuntimeException("Could not determine the file path for $fileName");
        }
    }

    /**
     * @param string $filePath
     * @return "dir" | "file"
     * @throws Exception
     */
    public function getWorkingMode(string $filePath): string {
        if(is_dir($filePath))
            return 'dir';
        else if(is_file($filePath))
            return 'file';
        else
            throw new Exception("Couldn't resolve file or a directory for $filePath");
    }

    protected function validateRenderOption(string $render): void {
        if(!in_array($render, ['json', 'html', 'both'])) {
            throw new RuntimeException("Wrong render option, expected: json, html, both, got $render");
        }
    }
}