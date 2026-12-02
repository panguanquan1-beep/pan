<?php

declare(strict_types=1);

namespace Hxxy\Auth;

use Hxxy\Infrastructure\Db\ConnectionKind;
use Hxxy\Infrastructure\Db\Database;
use PDO;
use PDOException;

/**
 * 新服账号。密码用 password_hash，查询全部参数绑定。
 * 不写 user.ini，不把角色号或密码放到网址上。
 * 登录成功后，由控制器把角色号放进 $_SESSION。
 *
 * 账号表 o_user_list.password 至少要 VARCHAR(255)，bcrypt 结果大约 60 个字符。
 */
final class AuthService
{
    /** 游戏里的玩家号 = 账号 uid + 这段数。 */
    public const PIAN_YI = 10_000_000;

    /**
     * 账号不存在时也做一次校验，避免别人从响应快慢猜出账号在不在。
     * 这不是任何一个真实密码。
     */
    private const ZHAN_WEI = '$2y$10$2u2vaj34bqPlXzFDWD.lz.da3Lul6.M.w7R3pLoQzvP.BmI/8Rkqy';

    public function __construct(private readonly PDO $zhanghaoku)
    {
    }

    /** 连账号库。 */
    public static function kai(): self
    {
        return new self(Database::pdo(ConnectionKind::Account));
    }

    /**
     * 登录。账号不存在和密码错误都是同一句话。
     */
    public function dl(string $zhanghao, string $mima): ZhangHao
    {
        $zhanghao = trim($zhanghao);
        $cuowu = self::jy($zhanghao, $mima, false);
        if ($cuowu !== null) {
            return ZhangHao::sb($cuowu);
        }

        $cha = $this->zhanghaoku->prepare(
            'SELECT uid, password, name FROM o_user_list WHERE username = ? LIMIT 1'
        );
        $cha->execute([$zhanghao]);
        $hang = $cha->fetch();
        $cunfang = is_array($hang) ? (string) ($hang['password'] ?? '') : '';
        $duide = self::yz($mima, $cunfang !== '' ? $cunfang : self::ZHAN_WEI);
        $uid = is_array($hang) ? (int) ($hang['uid'] ?? 0) : 0;
        if ($uid <= 0 || $cunfang === '' || !$duide) {
            return ZhangHao::sb('账号或密码错误');
        }

        $nicheng = trim((string) ($hang['name'] ?? ''));
        if ($nicheng === '') {
            $nicheng = $zhanghao;
        }

        return ZhangHao::cg(self::jsh($uid), $nicheng);
    }

    /**
     * 注册。密码只存哈希，安全码 ma 留空。
     */
    public function zc(string $zhanghao, string $mima): ZhangHao
    {
        $zhanghao = trim($zhanghao);
        $cuowu = self::jy($zhanghao, $mima, true);
        if ($cuowu !== null) {
            return ZhangHao::sb($cuowu);
        }

        $hash = self::jm($mima);
        $xianzai = new \DateTimeImmutable('now');
        try {
            $this->zhanghaoku->beginTransaction();
            if ($this->czh($zhanghao)) {
                $this->zhanghaoku->rollBack();
                return ZhangHao::sb('该账号已存在');
            }
            $uid = $this->xyh();
            $xie = $this->zhanghaoku->prepare(
                'INSERT INTO o_user_list
                    (uid, m_id, name, username, password, n, y, r, s, f, m, ma, aqm)
                 VALUES (?, 0, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $xie->execute([
                $uid,
                $zhanghao,
                $zhanghao,
                $hash,
                (int) $xianzai->format('Y'),
                (int) $xianzai->format('n'),
                (int) $xianzai->format('j'),
                (int) $xianzai->format('G'),
                (int) $xianzai->format('i'),
                (int) $xianzai->format('s'),
                '',
                '',
            ]);
            $this->zhanghaoku->commit();
        } catch (PDOException $e) {
            if ($this->zhanghaoku->inTransaction()) {
                $this->zhanghaoku->rollBack();
            }
            error_log('注册失败: ' . $e->getMessage());
            if ($e->getCode() === '23000') {
                return ZhangHao::sb('该账号已存在');
            }

            return ZhangHao::sb('注册失败，请确认 password 字段至少能存 255 个字符');
        }

        return ZhangHao::cg(self::jsh($uid), $zhanghao);
    }

    /**
     * 校验格式。通过返回 null，不通过返回给页面看的那句话。
     * 登录不透露是账号空还是密码空。
     */
    public static function jy(string $zhanghao, string $mima, bool $zhuce): ?string
    {
        $zhanghao = trim($zhanghao);
        if ($zhuce) {
            if ($zhanghao === '') {
                return '账号不能为空';
            }
            if (preg_match('/^[A-Za-z0-9_\-.]{3,30}$/', $zhanghao) !== 1) {
                return '账号只能为3-30位字母、数字或下划线';
            }
            if (mb_strlen($mima) < 8 || strlen($mima) > 72) {
                return '密码至少 8 个字符，且不能超过 72 个字节';
            }

            return null;
        }
        if ($zhanghao === '' || $mima === '') {
            return '账号或密码错误';
        }

        return null;
    }

    /** 加密。用 PHP 当前默认算法，现在是 bcrypt。 */
    public static function jm(string $mingwen): string
    {
        return password_hash($mingwen, PASSWORD_DEFAULT);
    }

    /** 验证明文和库里的哈希。 */
    public static function yz(string $mingwen, string $yicun): bool
    {
        return password_verify($mingwen, $yicun);
    }

    /** 这个账号是否已经有人注册。 */
    public function czh(string $zhanghao): bool
    {
        $cha = $this->zhanghaoku->prepare(
            'SELECT uid FROM o_user_list WHERE username = ? LIMIT 1'
        );
        $cha->execute([trim($zhanghao)]);

        return (bool) $cha->fetch();
    }

    /** 账号 uid 换成游戏里的玩家号。 */
    public static function jsh(int $uid): int
    {
        return $uid + self::PIAN_YI;
    }

    /** 下一个账号号。要放在注册事务里调用。 */
    private function xyh(): int
    {
        $hang = $this->zhanghaoku->query(
            'SELECT COALESCE(MAX(uid), 0) AS m FROM o_user_list'
        )->fetch();
        $zuidai = is_array($hang) ? (int) ($hang['m'] ?? 0) : 0;

        return $zuidai + 1;
    }
}
