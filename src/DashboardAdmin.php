<?php

namespace BradTipper\DashboardFramework;

use Psr\Log\LoggerInterface;
use SilverStripe\Admin\LeftAndMain;
use SilverStripe\Core\Injector\Injector;
use SilverStripe\Model\ArrayData;
use SilverStripe\Model\List\ArrayList;
use SilverStripe\Security\Security;

/**
 * The Dashboard screen in the CMS. Which cards it shows is config:
 *
 *     BradTipper\DashboardFramework\DashboardAdmin:
 *       cards:
 *         newUsers:
 *           class: App\Dashboard\NewUsersCard
 *           sort: 10
 *           width: 2
 *
 * Access needs the "Access to 'Dashboard' section" CMS permission.
 */
class DashboardAdmin extends LeftAndMain
{
    private static string $url_segment = 'dashboard';

    private static string $menu_title = 'Dashboard';

    private static string $menu_icon_class = 'font-icon-dashboard';

    /** Above Pages (10), so it is first in the menu. */
    private static int $menu_priority = 20;

    /** @var array<string, mixed> */
    private static array $cards = [];

    /**
     * The rendered cards. A card that throws is logged and replaced by an error
     * card, so one bad query cannot take down the screen.
     */
    public function getDashboardCards(): ArrayList
    {
        $member = Security::getCurrentUser();
        $rendered = ArrayList::create();

        foreach (CardRegistry::definitions((array) static::config()->get('cards')) as $definition) {
            try {
                $card = Injector::inst()->create($definition['class']);
                if (!$card instanceof Card) {
                    throw new \LogicException($definition['class'] . ' must extend ' . Card::class);
                }
                if ($definition['width'] !== null) {
                    $card->setWidth($definition['width']);
                }
                if (!$card->canView($member)) {
                    continue;
                }
                $html = $card->render();
            } catch (\Throwable $e) {
                Injector::inst()->get(LoggerInterface::class)->error(
                    sprintf('Dashboard card "%s" failed: %s', $definition['key'], $e->getMessage()),
                    ['exception' => $e]
                );
                $html = ArrayData::create(['Key' => $definition['key']])
                    ->renderWith('BradTipper/DashboardFramework/CardError');
            }
            $rendered->push(ArrayData::create(['Html' => $html]));
        }

        return $rendered;
    }
}
