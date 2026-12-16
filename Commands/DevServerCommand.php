<?php
/**
 * Arikaim
 *
 * @link        http://www.arikaim.com
 * @copyright   Copyright (c)  Intersoft <info@arikaim.com>
 * @license     http://www.arikaim.com/license
 * 
 */
namespace Arikaim\Core\App\Commands;

use Arikaim\Core\Console\ConsoleCommand;

/**
 *  Run dev server command
 */
class DevServerCommand extends ConsoleCommand
{  
    /**
     * Configure command
     *
     * @return void
     */
    protected function configure(): void
    {
        $this
            ->setName('dev')
            ->setDescription('Run php dev server');

        $this->addOptionalArgument('host', "Dev server host",'localhost');
        $this->addOptionalArgument('port', "Dev server port",'8000');   
    }

    /**
     * Command code
     *
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return mixed
     */
    protected function executeCommand($input, $output)
    {
        $host = $input->getArgument('host');
        $port = $input->getArgument('port');
        $configFile = ROOT_PATH . "/arikaim/config/dev-server.php";

        if (is_file($configFile) == false) {
            $this->showError("Config file not found: {$configFile}");
            return;
        }
        $this->writeLn("Loaad config file " . $configFile);
        $this->writeLn("Root path " . ROOT_PATH);

        passthru("php -S {$host}:{$port} -t " . ROOT_PATH . " $configFile");
    }
}
