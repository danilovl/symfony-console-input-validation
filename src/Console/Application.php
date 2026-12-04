<?php declare(strict_types=1);

namespace Danilovl\SymfonyConsoleInputValidation\Console;

use Danilovl\SymfonyConsoleInputValidation\Console\Input\ArgvInput;
use Override;
use Symfony\Component\Console\Input\{
    InputInterface,
    ArgvInput as SymfonyArgvInput
};
use Symfony\Component\Console\Output\OutputInterface;

class Application extends \Symfony\Bundle\FrameworkBundle\Console\Application
{
    #[Override]
    public function doRun(InputInterface $input, OutputInterface $output): int
    {
        $resolvedInput = $this->resolveInput($input);

        return parent::doRun($resolvedInput, $output);
    }

    private function resolveInput(InputInterface $input): InputInterface
    {
        if ($input instanceof ArgvInput || !$input instanceof SymfonyArgvInput) {
            return $input;
        }

        $tokens = $input->getRawTokens();
        $argvInput = new ArgvInput(['', ...$tokens]);
        $argvInput->setInteractive($input->isInteractive());

        return $argvInput;
    }
}
