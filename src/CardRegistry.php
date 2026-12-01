<?php

namespace BradTipper\DashboardFramework;

use InvalidArgumentException;

/** Turns the `cards` config into an ordered list. */
final class CardRegistry
{
    /**
     * Each entry is `key: ClassName` or `key: { class, sort, width }`. An entry
     * set to `false` or `null` is left out, so a project can remove a card that
     * another config added. Cards without a sort value go last, in config order.
     *
     * @param array<string|int, mixed> $config
     * @return list<array{key: string, class: string, sort: int, width: int|null}>
     */
    public static function definitions(array $config): array
    {
        $definitions = [];
        foreach ($config as $key => $entry) {
            if ($entry === false || $entry === null) {
                continue;
            }
            if (is_string($entry)) {
                $entry = ['class' => $entry];
            }
            if (!is_array($entry) || empty($entry['class']) || !is_string($entry['class'])) {
                throw new InvalidArgumentException(sprintf('Dashboard card "%s" needs a class.', $key));
            }
            $definitions[] = [
                'key' => (string) $key,
                'class' => $entry['class'],
                'sort' => isset($entry['sort']) ? (int) $entry['sort'] : PHP_INT_MAX,
                'width' => isset($entry['width']) ? (int) $entry['width'] : null,
            ];
        }
        // PHP's sort is stable, so equal sort values keep config order.
        usort($definitions, static fn (array $a, array $b) => $a['sort'] <=> $b['sort']);
        return $definitions;
    }
}
