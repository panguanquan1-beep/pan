# 幻想西游 · PHP 8.5 运行骨架

这是《幻想西游》从 PHP 5.6 迁到 PHP 8.5 的第一层：入口、选区、进游戏、页号分发、配置和数据库连接。背包、战斗、任务这些玩法仍用原来的页面，页号没有改。

本机用 PHP 8.3 做了语法和骨架检查。代码没有使用 8.5 才有的写法，可以在 8.3 和 8.5 上跑。

## 目录

- `public/` 网站根目录。玩家从这里进。
- `src/` 新代码。配置、连接、登录、进游戏、页号门闩。
- `legacy/8.163.117.175/` 原来的 PHP 5.6 站点。730 个页面还在 `fqxy/template/`。
- `.env.example` 数据库口令的样例。复制成 `.env` 再填，`.env` 不要提交。

## 玩家怎么走

1. 打开首页，进登录。
2. 登录或注册成功后到选区。
3. 一区进入游戏，地址形如 `xy.php?uid=玩家号&cmd=1&sid=会话码`。
4. 二区按钮仍指向原来的地址，可用 `ZONE2_URL` 改。

账号不存在时直接回登录。不再往账号表里补一条默认口令。

## 准备数据库

游戏要连两个库，名字默认是 `hxxy`（游戏）和 `xxjyuser`（账号）。这套源码包里的 SQL 不完整，早期建表脚本没有打进来，所以不能单靠包里的文件建出空库来开档。把你现在正在跑的这两个库导入到本机 MySQL，再把连接写进 `.env`。

```bash
cp .env.example .env
```

`.env` 里要填的是：

| 变量 | 作用 |
| --- | --- |
| `DB_HOST` / `DB_PORT` | MySQL 地址 |
| `DB_USER` / `DB_PASS` | 连接账号，不要写进 PHP |
| `DB_GAME` | 游戏库，默认 `hxxy` |
| `DB_ACCOUNT` | 账号库，默认 `xxjyuser` |
| `ZONE2_URL` | 选区页二区地址 |
| `GM_SECRET` | 旧 GM 配置若还来读，只从这里拿 |

旧页面若 `include config/app.php`，读到的也是这几项环境变量。

## 在安卓 KSWEB 上跑

手机上不用电脑。KSWEB 4 里可以选择 PHP 8.5。网站默认从 `http://localhost:8080/` 打开，端口以 KSWEB 主页上 Lighttpd 那一行为准。

1. 用文件管理器把整个项目拷进内部存储，例如 `/mnt/sdcard/htdocs/hxxy`。这一层里要同时看得到 `src`、`.env.example` 和 `legacy`。
2. 把 `.env.example` 复制成 `.env`，放在 `src` 旁边。用 KSWEB 自带的编辑器打开，填 MySQL。主机写 `127.0.0.1`，端口 `3306`，用户 `root`。密码按你在 KSWEB 的 MySQL 里设的填，默认常常是空的。游戏库、账号库如果手机上的旧站已经在用，名字多半就是 `hxxy` 和 `xxjyuser`，不用重新建。
3. 打开 KSWEB，进 Lighttpd，把根目录从 `/mnt/sdcard/htdocs` 改成项目里含有 `fqxy`、`css`、`images` 的那一层，也就是 `.../hxxy/legacy/8.163.117.175`。这样图片还在原来的位置，`.env` 也不会被浏览器直接下载。
4. 打开 PHP 那一页，版本选 **8.5**。还停在 5.6 或 7 的话，页面会提示你改版本。改完后把 PHP 关掉再打开。
5. 打开 Lighttpd、PHP、MySQL 三个开关。手机浏览器访问 `http://localhost:8080/`，点「进入游戏」。

登录页地址是 `http://localhost:8080/fqxy/login.php`。选区之后进入 `fqxy/xy.php`。账号不存在时回到登录。

若页面写「找不到 src 目录」，到 KSWEB → PHP → 配置，把 `open_basedir` 改成 `/mnt/sdcard`，保存后重启 PHP。

## 在电脑上跑起来

文档根必须是 `public`。在项目根目录执行：

```bash
php -S 127.0.0.1:8765 -t public
```

浏览器打开 `http://127.0.0.1:8765/`。

不连数据库时可以看首页和登录页。点登录、选区、进入游戏会提示「数据库连接失败，请检查环境变量」。库导入并且 `.env` 填好之后，用一个已有账号登录，选一区，应进入 `xy.php`，并且 `cmd=1`。

只核对不连库也能确定的规则：

```bash
php scripts/skeleton_check.php
```

## 和旧站的对应关系

手机上的地址仍是原来的 `fqxy/login.php`、`fqxy/index.php`、`fqxy/xyy.php`、`fqxy/xy.php`。电脑上同一套页面在 `public/`。

| 旧地址 | 电脑上 | 手机 KSWEB |
| --- | --- | --- |
| 站点首页 | `public/index.php` | 网站根目录的 `index.php` |
| `fqxy/login.php` | `public/login.php` | `fqxy/login.php` |
| `fqxy/index.php` 选区 | `public/zone.php` | `fqxy/index.php` 或 `fqxy/zone.php` |
| `fqxy/xyy.php` 进区 | `public/enter.php` | `fqxy/xyy.php` 或 `fqxy/enter.php` |
| `fqxy/xy.php` | `public/xy.php` | `fqxy/xy.php` |

游戏里的图片、样式从 `public` 下的链接指回旧目录，页面文件没有搬。

会话仍放在网址的 `sid` 上，没有开 PHP Session。登录凭证和游戏会话是两条记录：`ache/{玩家号}/user.ini` 与 `fqxy/ache/{玩家号}/user.ini`。

## 这层还没做的

- 背包、战斗、任务、门派等页面逻辑没有改。
- 旧页面里的 SQL 仍是原来的拼接。新的登录和注册用的是预处理语句。
- `fqxy/template/xy369.php` 有未闭合的括号，`fqxy/wj/pk.php` 有一处 `break` 不在循环里。这两处在 PHP 8 下打不开，留到对应玩法再处理。
- 没有连接池。每个请求游戏库一条 mysqli，账号库一条 PDO，请求结束就断开。
