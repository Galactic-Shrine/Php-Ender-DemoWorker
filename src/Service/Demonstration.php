<?php
declare(strict_types=1);
namespace App\Service;

use GalacticShrine\Ender\Bridge\GsId\GsIdFactory;
use GalacticShrine\Ender\Messenger\EnvelopeFactory;
use GalacticShrine\Ender\Messenger\MessageBus;
use GalacticShrine\Ender\Messenger\Transport\InMemoryTransport;
use GalacticShrine\Ender\Worker\Worker;
use PDO;
use stdClass;
use RuntimeException;

final readonly class Demonstration
{
    public function __construct(private string $ProjectDirectory) {}
    public function Run(): string
    {
        ob_start();
        try {
            
            if (!class_exists(\GalacticShrine\GsId\GsId::class)) {
                fwrite(STDERR, "This example requires galactic-shrine/gsid. Run Composer install first.\n");
                throw new \RuntimeException('Install Composer dependencies.');
            }
            
            $Bus = new MessageBus();
            $Bus->Register(stdClass::class, static function (stdClass $Message): void {
                echo 'Processed: ' . $Message->Name . PHP_EOL;
            });
            
            $Transport = new InMemoryTransport();
            $Factory = new EnvelopeFactory(new GsIdFactory());
            $Transport->Send($Factory->Wrap((object) ['Name' => 'Ender']));
            $Report = (new Worker($Bus))->Run($Transport, 10);
            echo 'Processed=' . $Report->Processed . ' Failed=' . $Report->Failed . PHP_EOL;
            
            return (string) ob_get_contents();
        } finally { ob_end_clean(); }
    }
}
