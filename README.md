# 幻想西游 · 维护指南

这是《幻想西游》的游戏站。玩家看到的页面大多还在旧目录里，按页号打开。登录、背包、商店、战斗结算、任务、穿脱装备已经改成 `src/` 里的服务。新功能写在 `src/`，旧页面只负责把结果打出来。

本机用 PHP 8.3 做过语法检查。代码没有用只有 8.5 才有的写法，8.3 和 8.5 都能跑。手机上的 KSWEB 请选 PHP 8.5。

## src 目录

```
src/
├── autoload.php              类自动加载。Hxxy\ 对应 src/ 下的路径
├── Bootstrap.php             启动：读 .env、时区、状态库根目录。这里不连数据库
├── Auth/                     账号、密码、进游戏
│   ├── AccountService.php    注册、登录、改密
│   ├── AuthService.php       校验账号格式和口令
│   ├── EnterService.php      选区之后创建这一次的游戏会话
│   └── ZhangHao.php          账号在页面上要显示的结果
├── Config/
│   └── AppConfig.php         读 .env。数据库名、二区地址、GM 口令都从这里拿
├── Http/                     一次点击怎么进来
│   ├── LoginController.php   登录页提交
│   ├── PageRouter.php        页号对应哪个旧模板。页号不要改
│   ├── Site.php              网站根、游戏页入口文件的位置
│   ├── Clock.php             维护时间、发呆下线
│   ├── LinkBook.php          页面上的链接编号
│   └── game_front.php        进游戏后的门闩：会话、点太快、再按页号打开模板
├── Infrastructure/           底层，一般不用在这里写玩法
│   ├── Db/                   PDO 连接。游戏库和账号库各一条，请求结束就断开
│   ├── Legacy/               旧页面还能跑的垫片：mysql_*、未加引号的数组键、iniFile
│   └── State/                玩家状态。路径仍像 ache/角色号/zt.ini，实际写在数据库
├── Module/                   新玩法放这里。一个功能一个目录
│   ├── Combat/               普通怪这一场：令牌、结算、出手页、胜利页、死亡页
│   ├── Equip/                玩家自己穿上、卸下。宝石和装备在同一笔事务里
│   └── Quest/                普通任务的接取、进度、对话、交任务
├── Player/                   角色和背包，很多模块都会用到
│   ├── IdService.php         账号号和角色号
│   ├── BagService.php        背包、使用、丢弃、银两商店。外面只调用这个类
│   ├── BagDongzuo.php        背包的具体动作，给 BagService 用
│   ├── ShopDongzuo.php       买入、卖出、回购
│   └── ShopConfig.php        商店链接上的参数
└── View/                     登录页、首页、选区页的 HTML
```

`Player/` 里还有几份只装结果的小类：`PlayerItem`（背包里的一格）、`ItemXiang`（物品详情）、`UseJieguo`（使用结果）、`DropJieguo`（丢弃结果）、`BagYe`（背包翻页）、`ShopJieguo`、`ShopMian`、`ShopPin`。它们不写数据库。

## 以后新功能写在哪

1. 在 `src/Module/` 下新建一个目录，例如 `src/Module/Marriage/MarriageService.php`。类名用 `Hxxy\Module\Marriage\MarriageService`。`autoload.php` 会按这个名字找到文件，不用再写 require。
2. 要动背包、银两、经验时，调用 `BagService`，并先拿它的锁（方法名是 `suoWan`）。同一笔事务里要么全部成功，要么全部取消。不要在新代码里调用 `ItemDb`、`PlayerDb`、`CurrencyDb`。
3. 页号保持不变。找到原来的 `legacy/8.163.117.175/fqxy/template/xy页号.php`，改成调用你的服务，再把返回的文字打出来。
4. 登录、会话、页号分发放在 `src/Auth` 和 `src/Http`。新的数据库连接方式放在 `src/Infrastructure/Db`。不要再写一套 ini 读写。
5. 改完在项目根目录执行 `php scripts/skeleton_check.php`。它不连数据库，用来确认页号和关键入口没有被改丢。

普通怪战斗里放技能，写在 `src/Module/Skill/SkillService.php`。学会、扣蓝、伤害倍率都在这个类里。出手要带战斗页发出的回合令牌，令牌用过就不能再放；没有冷却。整场胜利的结算令牌仍由 `BattleService` 管，放技能不会把它用掉。角色号用 `IdService` 判断，不要再写「小于 10000000 就无效」。

宠物的捕获、孵蛋、出战、休息、回收写在 `src/Module/Pet/PetService.php`。宠物只进 `xy_player_cw`。捕获链接带回合令牌，同一个链接不会抓住第二只。宠物装备的位置是 `pet`，回收时退回背包，背包放不下就整笔取消。宠物技能仍写在宠物自己的技能表里。

人物攻防血的公式在 `src/Module/Attribute/AttributeService.php`。门派底数是系数乘在等级项上，+300 和 +200 在乘号外面。`fqxy/wj/ztt.php` 只负责把装备、丹药这些数字收齐，调用这个类，再把结果写进 `ztt.ini` 给还没改的旧页面读。伤害计算仍在 `DamageCalculator`，它吃的是算好的属性数组。

宠物列表页 362 的画面在 `src/Module/Pet/views/pet_list.php`。`PetService::getPetListViewData` 准备数组，视图只负责画。出战和休息做完仍回到这个页。

背包列表 701、物品详情 702、技能页 12 也是这样。旧模板只留一行打开页面，画面分别在 `src/Player/views/bag_list.php`、`src/Player/views/bag_detail.php`、`src/Module/Skill/views/skill_list.php`。这三个画面文件不查数据库。

装备栏 709 的名单由 `EquipmentService::zhuangLan` 读出，画面在 `src/Module/Equip/views/equip_bar.php`。角色状态页 11 的 VIP、徽章、称号、配偶和住宅由 `StatusPage::getStatusViewData` 收好，画面在 `src/Module/Attribute/views/status.php`。这两个画面文件也不查数据库。

VIP3 的【至臻·站岗灵符】在登录时发放。`GuardToken::deliverVipGift` 先拿背包锁，在同一笔事务里占住领取标记、放入背包、再写成已发。背包放不下就整笔取消，下次登录再试。

每日签到、五档累计和活跃度档位都在 `SignInService`。跨月按年月清零，不再只看月份数字。领取先拿背包锁，在事务里核对今天和已领标记，再用背包服务发物品、银两和经验。放不下就整笔取消。福利中心画面在 `src/Module/Sign/views/`。

打孔、镶嵌、卸石、精炼和心法打孔在 `ForgeService`。这些动作先拿背包锁，在同一笔事务里扣打孔器、宝石或精炼材料，再改孔位和镶嵌记录。背包放不下卸下来的宝石时，镶嵌记录保留。画面在 `src/Module/Forge/views/`。

阵营写入在 `CampStore`，国家写入在 `CountryStore`。入营走阵营入口。建国、捐献、设施升级、修炼、耀石兑换和申请攻城从国家面板交到仓库，扣物品和改状态在同一笔事务里。画面在 `src/Module/Faction/views/country_panel.php`。覆盖前先在游戏库执行 `sql_schema/083_country_columns.sql`。阵营商店兑换在 `CampShang`，材料和发货同一笔；画面在 `src/Module/Faction/views/camp_shop.php`。攻城破门和击杀积分由 `CountryStore::poMen`、`jiSha` 写入。星盘属性计算已经去掉。时装页已关闭，坐骑仍按装备部位穿上卸下，加成留在装备合计里。求婚、接受、拒绝、离婚和驸马在 `MarriageStore`，金豆、婚饰和配偶写在同一把背包锁里。这些页号由 `PageRouter` 直接打开 `src/` 里的新页。空壳清单和删除命令写在 `docs/旧模板删除指南.md`。给第一次接手的人看的部署步骤在 `docs/小白维护与部署指南.md`。

房屋管家、打造、摆放和房屋管理员走 `HouseStore`，画面在 `src/Module/House/views/`。打造和摆放仍调用原来的 `HouseButler`，购买和转让写在 `HouseStore`。洞天福地的祝福、进层和小兽爪从街上的 `dtfd_` 进 `DongtianStore`，费用仍按 `Dongtian` 原来的规则，连点交给全站两秒刷新校验。NPC 页号 7 打开 `src/Module/Npc/pages/talk.php`，对白表仍是 `npc/npc.php`。任务列表的接和交在 `QuestBoard`，真正改任务状态的仍是 `QuestService`。这些小操作不再各加一把背包锁。

## 旧目录还在干什么

`legacy/8.163.117.175/` 是原来的网站。手机上 KSWEB 的网站根就指到这里，图片和页面才能对上。

| 位置 | 作用 |
| --- | --- |
| `fqxy/template/xyNNN.php` | 一个页号一份页面。新服务从这里被调用 |
| `fqxy/wj/` | 战斗公式、属性重算。伤害计算还在这里 |
| `fqxy/map/`、`fqxy/npc/`、`fqxy/rwmap/` | 地图、NPC、任务场景 |
| `lib/` | 旧的业务类。模板写 `ItemDb::` 时，由 `src/autoload.php` 去 `lib/类名.php` 加载 |
| `fqxy/class/iniclass.php` | 旧页面里的 `iniFile`。新入口会先加载 `src` 里的那份，这份只在还没加载时补上 |
| `public/` | 在电脑上用 PHP 自带服务器时的入口。手机不走这里 |

编辑器备份、带 `(1)` 的重复件，以及没有任何页面调用的死文件，已经从目录里删掉。地图或物品编辑器在保存时仍可能在旁边新写一份 `.bak`，那是保存留下的副本，游戏页面不会加载它。`ItemDb`、`PlayerDb`、`CurrencyDb` 和状态读写还在被旧页面使用，不要删。

## 玩家怎么走

1. 打开首页，进登录。
2. 登录或注册成功后到选区。
3. 一区进入游戏，地址形如 `xy.php?uid=玩家号&cmd=1&sid=会话码`。
4. 二区按钮仍指向原来的地址，可用 `ZONE2_URL` 改。

账号不存在时直接回登录。不再往账号表里补一条默认口令。

## 准备数据库

游戏要连两个库，名字默认是 `hxxy`（游戏）和 `xxjyuser`（账号）。这套源码包里的 SQL 不完整，不能单靠包里的文件建出空库。把你现在正在跑的这两个库导入到本机 MySQL，再把连接写进 `.env`。

```bash
cp .env.example .env
```

`.env` 放在项目根，和 `src` 同一层。不要提交 `.env`。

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

1. 用文件管理器把整个项目拷进内部存储，例如 `/mnt/sdcard/htdocs/hxxy`。这一层里要同时看得到 `src`、`.env` 和 `legacy`。
2. 打开 `.env`，主机写 `127.0.0.1`，端口 `3306`，用户 `root`。密码按 KSWEB 里 MySQL 的设置填。库名多半是 `hxxy` 和 `xxjyuser`。
3. 打开 KSWEB，进 Lighttpd，把根目录改成 `.../hxxy/legacy/8.163.117.175`。这一层里有 `fqxy`、`css`、`images`。`.env` 不在网站根下，浏览器下载不到。
4. PHP 版本选 **8.5**。改完后把 PHP 关掉再打开。
5. 打开 Lighttpd、PHP、MySQL。手机浏览器访问 `http://localhost:8080/`，点进入游戏。端口以 KSWEB 主页上 Lighttpd 那一行为准。

登录页是 `http://localhost:8080/fqxy/login.php`。选区之后进入 `fqxy/xy.php`。

若页面写「找不到 src 目录」，到 KSWEB → PHP → 配置，把 `open_basedir` 改成 `/mnt/sdcard`，保存后重启 PHP。

## 在电脑上跑起来

文档根必须是 `public`。在项目根目录执行：

```bash
php -S 127.0.0.1:8765 -t public
```

浏览器打开 `http://127.0.0.1:8765/`。

不连数据库时可以看首页和登录页。库导入并且 `.env` 填好之后，用一个已有账号登录，选一区，应进入 `xy.php`，并且 `cmd=1`。

只核对不连库也能确定的规则：

```bash
php scripts/skeleton_check.php
```

## 和旧地址的对应

| 旧地址 | 电脑上 | 手机 KSWEB |
| --- | --- | --- |
| 站点首页 | `public/index.php` | 网站根目录的 `index.php` |
| `fqxy/login.php` | `public/login.php` | `fqxy/login.php` |
| `fqxy/index.php` 选区 | `public/zone.php` | `fqxy/index.php` |
| `fqxy/xyy.php` 进区 | `public/enter.php` | `fqxy/xyy.php` |
| `fqxy/xy.php` | `public/xy.php` | `fqxy/xy.php` |

会话仍放在网址的 `sid` 上。登录凭证和游戏会话是两条记录：`ache/{玩家号}/user.ini` 与 `fqxy/ache/{玩家号}/user.ini`。这两条路径现在是数据库里的键，不是手机上的文件。
