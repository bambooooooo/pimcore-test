<?php

namespace App\Command;

use App\Service\ProductSetJsonExporter;
use Pimcore\Model\DataObject;
use Pimcore\Model\DataObject\Concrete;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Usage:
 *   bin/console app:product-set:dump-json 123
 *   bin/console app:product-set:dump-json 123 -l pl -l en > 123.json
 *
 * Works for Product and ProductSet objects.
 */
#[AsCommand(name: 'app:product-set:dump-json', description: 'Dump a Product or ProductSet as JSON for the LLM')]
class DumpProductSetJsonCommand extends Command
{
    public function __construct(private readonly ProductSetJsonExporter $exporter)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('id', InputArgument::REQUIRED, 'Product or ProductSet object ID')
            ->addOption('lang', 'l', InputOption::VALUE_REQUIRED | InputOption::VALUE_IS_ARRAY, 'Languages to include (default: all valid languages)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Return inherited values (variants / parent products) instead of empty fields.
        DataObject::setGetInheritedValues(true);

        $object = Concrete::getById((int) $input->getArgument('id'));
        if (!ProductSetJsonExporter::supports($object)) {
            $output->writeln('<error>No Product or ProductSet with this ID.</error>');

            return Command::FAILURE;
        }

        $output->writeln($this->exporter->toJson($object, $input->getOption('lang') ?: null));

        return Command::SUCCESS;
    }
}
