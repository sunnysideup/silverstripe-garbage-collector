<?php

declare(strict_types=1);

namespace SilverStripe\GarbageCollector;

interface CollectorInterface
{
    public function getName(): string;

    public function getCollections(): array;

    /**
     * @return string[] Array of Processor Classes to be initiated with args
     */
    public function getProcessors(): array;
}
