> **Beta:** this repo is considered beta and should not be used in production.

# silverstripe-dashboard-framework

A small framework for building dashboards of cards in the Silverstripe 6 CMS. The module provides the screen, the card classes, the markup and the styles. Your project provides the data.

It adds a **Dashboard** section, first in the CMS menu, and makes it the page `/admin` opens.

## Install

```sh
composer config repositories.dashboard-framework vcs https://github.com/brad-tipper/silverstripe-dashboard-framework.git
composer require bradtipper/silverstripe-dashboard-framework
```

Then run `sake db:build --flush`.

## Add a card

A card is a PHP class. Every card has a title, a description and a table of label/value pairs.

```php
namespace App\Dashboard;

use BradTipper\DashboardFramework\Card;

class SubscriptionsCard extends Card
{
    protected string $title = 'Subscriptions';

    protected string $description = 'Users on each plan.';

    public function getRows(): array
    {
        return [
            'Free' => Member::get()->filter('SubscriptionTier', 'free')->count(),
            'Pro' => Member::get()->filter('SubscriptionTier', 'pro')->count(),
        ];
    }
}
```

List it in config:

```yaml
BradTipper\DashboardFramework\DashboardAdmin:
  cards:
    subscriptions:
      class: App\Dashboard\SubscriptionsCard
      sort: 30
      width: 2
```

Run `sake db:build --flush` (or add `?flush=1`) after adding a class or changing config.

## Value cards

`ValueCard` shows a title, one headline value and a description. Rows are optional and sit underneath.

```php
use BradTipper\DashboardFramework\ValueCard;

class OpenTicketsCard extends ValueCard
{
    protected string $title = 'Open tickets';

    protected string $description = 'Waiting for a reply.';

    public function getValue(): int
    {
        return Ticket::get()->filter('Status', 'open')->count();
    }
}
```

## Card API

| Method | Purpose | Default |
| --- | --- | --- |
| `getTitle()` | Heading | `$title` |
| `getDescription()` | Short explanation; hidden when empty | `$description` |
| `getRows()` | `label => value` pairs | none |
| `getValue()` | Headline value (`ValueCard` only) | required |
| `getEmptyMessage()` | Shown by `Card` when there are no rows | "Nothing to show yet." |
| `canView($member)` | Hide the card from some CMS users | `true` |
| `getWidth()` | Columns spanned, 1 to 4 | `$width`, or `width` in config |

Override the getters when text depends on data. Whole numbers are shown with thousands separators, decimals with two places, and `null` as a dash. Strings are shown as they are, so format money, percentages and dates yourself. All output is escaped.

## Config

Each entry under `cards` is `key: ClassName`, or `key: { class, sort, width }`. Lower `sort` comes first; cards without one go last. To remove a card that another config file added, set its key to `false`:

```yaml
BradTipper\DashboardFramework\DashboardAdmin:
  cards:
    subscriptions: false
```

Because cards are created through the Injector, you can also swap a class with Injector config.

## Custom markup and styles

- For different markup, override `getTemplate()` and add to `getTemplateData()`.
- To restyle, override the `--bt-*` custom properties on `.bt-dashboard` from your own CMS stylesheet.
- To keep another screen as the `/admin` landing page, set `SilverStripe\Admin\AdminRootController.default_panel` in config that loads after `#dashboard-framework-default-panel`.

## Access

CMS users need the "Access to 'Dashboard' section" permission. Administrators have it already.

## Behaviour to know about

A card that throws is logged and shown as an error card; the rest of the dashboard still loads. Cards run their queries each time the screen opens, so cache anything slow.

## Development

```sh
composer install
vendor/bin/phpunit
phpcs
```
