<?php
// 统一数据库状态存储：历史 .ini 路径不再访问磁盘
if (!class_exists('DbIniStore', false)) {
    (static function () {
        $d = __DIR__;
        for ($i = 0; $i < 8 && !is_file($d . '/src/autoload.php'); $i++) {
            $p = dirname($d);
            if ($p === $d) break;
            $d = $p;
        }
        if (is_file($d . '/src/autoload.php')) require_once $d . '/src/autoload.php';
    })();
    class_exists('DbIniStore');
}




echo "<font color=red>【公共数据管理】</font>"."<br>";







function deldir($dir) {
  // 旧目录中的 .ini 状态已迁入数据库；刷新时删除对应 DB 记录，不再依赖 opendir/readdir。
  DbIniStore::deleteByPrefix($dir);
  // 非 .ini 的临时文件/锁文件仍按原文件系统方式清理。
  if (is_dir($dir)) {
    $dh = opendir($dir);
    if ($dh) {
      while (($file = readdir($dh)) !== false) {
        if ($file === '.' || $file === '..') continue;
        $fullpath = $dir . '/' . $file;
        if (is_dir($fullpath)) deldir($fullpath);
        elseif (!preg_match('/\.ini$/i', $file)) @unlink($fullpath);
      }
      closedir($dh);
    }
  }
  return true;
}



$path='acher/boss';
deldir($path);
$path='acher/bp';
deldir($path);
$path='acher/gz';
deldir($path);
$path='acher/lock';
deldir($path);
$path='acher/lt';
deldir($path);
$path='acher/map';
deldir($path);
$path='acher/phb';
deldir($path);


echo "<font color=black>公共数据刷新完毕</font>"."<br>";







echo "<br>";
echo "<font color=black>---------------------</font>"."<br>";
echo "<a href='gm.php?wjid=$wjiddd&&pass=$password&&gid=1'><font color=blue>【返回GM管理首页】</font></a>"."<br>";

echo "<br>";
echo "<font color=black>---------------------</font>"."<br>";


echo "<a href=http://".$xxjyurl."/admin/index.php?wjid=$wjid&&pass=$password><font color=blue>返回GM管理平台</font></a>"."<br>";


















?>





