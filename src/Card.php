<?php

namespace BradTipper\DashboardFramework;

use SilverStripe\Core\Config\Configurable;
use SilverStripe\Core\Injector\Injectable;
use SilverStripe\Model\ArrayData;
use SilverStripe\Model\List\ArrayList;
use SilverStripe\ORM\FieldType\DBHTMLText;
use SilverStripe\Security\Member;

/**
 * One card on the dashboard: a title, a description and a table of label/value
 * pairs. Extend it, set $title and $description (or override their getters) and
 * return your data from getRows().
 *
 * Everything a card returns is escaped when rendered.
 */
class Card
{
    use Injectable;
    use Configurable;

    /** Columns a card can span in the four-column grid. */
    public const MAX_WIDTH = 4;

    protected string $title = '';

    protected string $description = '';

    protected int $width = 1;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * The card's table, as label => value.
     *
     * @return array<string, int|float|string|null>
     */
    public function getRows(): array
    {
        return [];
    }

    /** Shown in place of the table when there are no rows. */
    public function getEmptyMessage(): string
    {
        return 'Nothing to show yet.';
    }

    public function getWidth(): int
    {
        return max(1, min(self::MAX_WIDTH, $this->width));
    }

    public function setWidth(int $width): static
    {
        $this->width = $width;
        return $this;
    }

    /** Override to hide a card from some CMS users. */
    public function canView(?Member $member = null): bool
    {
        return true;
    }

    public function render(): DBHTMLText
    {
        return ArrayData::create($this->getTemplateData())->renderWith($this->getTemplate());
    }

    /**
     * The template for this card. Variants override this, and so can any card
     * that wants its own markup.
     */
    protected function getTemplate(): string
    {
        return 'BradTipper/DashboardFramework/Card';
    }

    /**
     * What the template can use. Add to the parent's array to pass more.
     *
     * @return array<string, mixed>
     */
    protected function getTemplateData(): array
    {
        $rows = ArrayList::create();
        foreach ($this->getRows() as $label => $value) {
            $rows->push(ArrayData::create(['Label' => (string) $label, 'Value' => Format::value($value)]));
        }

        return [
            'Title' => $this->getTitle(),
            'Description' => $this->getDescription(),
            'Rows' => $rows,
            'EmptyMessage' => $this->getEmptyMessage(),
            'Width' => $this->getWidth(),
        ];
    }
}
