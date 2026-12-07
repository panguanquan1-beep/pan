<?php

declare(strict_types=1);

namespace Hxxy\Http;

/** 当前命令单仍是执行依据；浏览器历史只恢复已经生成的页面。 */
final class GameNavigation
{
    private const KEY = 'game_navigation';
    private const CLICK_INTERVAL = 0.1;
    private const WAIT_SECONDS = 2.0;

    public static function entering(string $sid): void
    {
        $_SESSION[self::KEY] = ['sid' => $sid, 'entering' => true];
    }

    public static function isEntry(string $cmd, string $sid, int $last): bool
    {
        $nav = $_SESSION[self::KEY] ?? [];
        return $cmd === '1' && ($last <= 1 || (($nav['sid'] ?? null) === $sid && !empty($nav['entering'])));
    }

    public static function linkedPage(object $ini, string $cmd, int $first, int $last): int
    {
        if (!ctype_digit($cmd) || (int)$cmd < max(1, $first) || (int)$cmd > $last) {
            return 0;
        }
        return (int)$ini->getItem('超链接值', $cmd);
    }

    public static function waitUntil(string $sid, float $now, float $lastClick, bool $exempt): float
    {
        $nav = $_SESSION[self::KEY] ?? [];
        if (($nav['sid'] ?? null) !== $sid) $nav = ['sid' => $sid];
        $until = (float)($nav['until'] ?? 0);
        if ($until > $now) return $until;
        if ($exempt || $now - $lastClick >= self::CLICK_INTERVAL) return 0.0;
        $nav['until'] = $now + self::WAIT_SECONDS;
        $_SESSION[self::KEY] = $nav;
        return $nav['until'];
    }

    public static function remember(string $sid, int $last, string $html): void
    {
        $_SESSION[self::KEY] = ['sid' => $sid, 'last' => $last, 'html' => $html];
    }

    public static function restore(string $sid, int $last): ?string
    {
        $nav = $_SESSION[self::KEY] ?? [];
        return ($nav['sid'] ?? null) === $sid && ($nav['last'] ?? null) === $last ? $nav['html'] : null;
    }

    public static function resumeUrl(int $player, string $sid): string
    {
        return 'xy.php?' . http_build_query(['uid' => $player, 'sid' => $sid, 'resume' => 1]);
    }

    public static function waitPage(string $resume, float $remaining): string
    {
        $ms = max(1, (int)ceil($remaining * 1000));
        $url = htmlspecialchars($resume, ENT_QUOTES, 'UTF-8');
        $seconds = (int)ceil($ms / 1000);
        return <<<HTML
<!doctype html>
<html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>点击太快了</title><noscript><meta http-equiv="refresh" content="{$seconds};url={$url}"></noscript>
</head><body style="padding: 7px">
<p>点击太快了，请稍等…</p>
<a href="{$url}" id="continue" aria-disabled="true">继续</a>
<script>
const next = document.getElementById('continue');
next.addEventListener('click', event => { if (next.getAttribute('aria-disabled') === 'true') event.preventDefault(); });
setTimeout(() => { next.removeAttribute('aria-disabled'); location.replace(next.href); }, {$ms});
</script></body></html>
HTML;
    }

    /** 旧式 action="" 表单改用新登记的一次性命令，不能沿用已经用过的地址。 */
    public static function bindSelfPosts(string $html, callable $url): string
    {
        return preg_replace_callback('~<form\\b[^>]*>~i', static function ($match) use ($url) {
            $form = $match[0];
            if (!preg_match('~\\smethod\\s*=\\s*(?:"post"|\\x27post\\x27|post(?=\\s|>))~i', $form)) return $form;
            $empty = '~\\saction\\s*=\\s*(?:"\\s*"|\\x27\\s*\\x27)~i';
            if (!preg_match($empty, $form) && preg_match('~\\saction\\s*=~i', $form)) return $form;
            $action = ' action="' . htmlspecialchars($url(), ENT_QUOTES, 'UTF-8') . '"';
            return preg_match($empty, $form) ? preg_replace($empty, $action, $form, 1) : substr($form, 0, -1) . $action . '>';
        }, $html) ?? $html;
    }

    /** 允许浏览历史。旧页面上点返回游戏会重新进入当前场景，其它点击仍恢复已记录的页面。 */
    public static function historyScript(string $sid, int $last, string $resume): string
    {
        $key = json_encode('hxxy-page-' . hash('sha256', $sid));
        $url = json_encode($resume, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        return <<<HTML
<script>
(() => {
    try {
        const key = {$key}, page = {$last};
        const latest = () => Number(sessionStorage.getItem(key) || 0);
        if (page > latest()) sessionStorage.setItem(key, String(page));
        const backGame = (link) => (link.textContent || '').replace(/\s+/g, '').includes('返回游戏');
        const recover = (event) => {
            if (page >= latest()) return;
            event.preventDefault();
            const link = event.target.closest?.('a[href]');
            if (link && backGame(link)) {
                const next = new URL({$url}, location.href);
                next.searchParams.set('backgame', '1');
                location.assign(next.href);
                return;
            }
            location.assign({$url});
        };
        const recoverLink = (event) => { if (event.target.closest?.('a[href]')) recover(event); };
        document.addEventListener('click', recoverLink, true);
        document.addEventListener('auxclick', recoverLink, true);
        document.addEventListener('submit', recover, true);
    } catch (error) {}
})();
</script>
HTML;
    }
}
