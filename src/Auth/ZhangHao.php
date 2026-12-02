<?php

declare(strict_types=1);

namespace Hxxy\Auth;

/**
 * 一次登录或注册的结果。没通过时角色号为 0，页面只显示错误这句话。
 */
final readonly class ZhangHao
{
    public function __construct(
        public bool $tongguo,
        public string $cuowu,
        public int $juesehao,
        public string $nicheng,
    ) {
    }

    /** 失败。 */
    public static function sb(string $cuowu): self
    {
        return new self(false, $cuowu, 0, '');
    }

    /** 成功。角色号交给控制器放进 Session，不要拼进网址。 */
    public static function cg(int $juesehao, string $nicheng): self
    {
        return new self(true, '', $juesehao, $nicheng);
    }
}
