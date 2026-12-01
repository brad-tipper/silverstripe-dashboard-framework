<?php

namespace BradTipper\DashboardFramework;

/**
 * A card with one headline value: title, value and description. Any rows from
 * getRows() are listed underneath.
 */
abstract class ValueCard extends Card
{
    abstract public function getValue(): int|float|string|null;

    protected function getTemplate(): string
    {
        return 'BradTipper/DashboardFramework/ValueCard';
    }

    protected function getTemplateData(): array
    {
        return parent::getTemplateData() + ['Value' => Format::value($this->getValue())];
    }
}
