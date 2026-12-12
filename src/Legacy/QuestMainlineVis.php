<?php
/** 长安主线 1080 起事件 NPC 显隐（由原包 rwmap 生成）。PHP 5.6 兼容。 */
class_exists('QuestDb');
class_exists('QuestHeiyi');

class QuestMainlineVis
{
    /** @var array 每条：npc_id, legacy, name, cmd, dtx, dty, quests */
    public static $RULES = array(
        array(
            'npc_id' => 1462,
            'legacy' => 30335,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 0,
            'quests' => array(1376, 1377, 1378),
        ),
        array(
            'npc_id' => 1464,
            'legacy' => 30337,
            'name' => '飞贼背影',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 7,
            'quests' => array(1388, 1389),
        ),
        array(
            'npc_id' => 1465,
            'legacy' => 30338,
            'name' => '飞贼背影',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 8,
            'quests' => array(1389, 1390),
        ),
        array(
            'npc_id' => 1466,
            'legacy' => 30339,
            'name' => '飞贼背影',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 9,
            'quests' => array(1390, 1391),
        ),
        array(
            'npc_id' => 1467,
            'legacy' => 30340,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 11,
            'quests' => array(1377, 1378),
        ),
        array(
            'npc_id' => 1469,
            'legacy' => 30342,
            'name' => '点点蓝光',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 12,
            'quests' => array(1425, 1426),
        ),
        array(
            'npc_id' => 1470,
            'legacy' => 30343,
            'name' => '游方僧人',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 12,
            'quests' => array(1403, 1404),
        ),
        array(
            'npc_id' => 1471,
            'legacy' => 30344,
            'name' => '被打书生',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 12,
            'quests' => array(1156, 1157, 1158, 1159, 1160),
        ),
        array(
            'npc_id' => 1472,
            'legacy' => 30345,
            'name' => '众酒客',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 12,
            'quests' => array(1157, 1158),
        ),
        array(
            'npc_id' => 1473,
            'legacy' => 702,
            'name' => '教训众酒客',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 12,
            'quests' => array(1158),
        ),
        array(
            'npc_id' => 1474,
            'legacy' => 30346,
            'name' => '算命仙',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 12,
            'quests' => array(1166, 1167, 1168, 1169, 1170, 1171, 1172),
        ),
        array(
            'npc_id' => 1475,
            'legacy' => 30347,
            'name' => '点点蓝光',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 13,
            'quests' => array(1426, 1427),
        ),
        array(
            'npc_id' => 1476,
            'legacy' => 30348,
            'name' => '相似的背影',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 13,
            'quests' => array(1380, 1381),
        ),
        array(
            'npc_id' => 1477,
            'legacy' => 30349,
            'name' => '飞贼背影',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 51,
            'quests' => array(1395, 1396),
        ),
        array(
            'npc_id' => 1478,
            'legacy' => 30350,
            'name' => '胆小的书生',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 14,
            'quests' => array(1456, 1457, 1458, 1459, 1460),
        ),
        array(
            'npc_id' => 1479,
            'legacy' => 30351,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 17,
            'quests' => array(1379, 1380),
        ),
        array(
            'npc_id' => 1480,
            'legacy' => 30352,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 45,
            'quests' => array(1453, 1454),
        ),
        array(
            'npc_id' => 1482,
            'legacy' => 30354,
            'name' => '点点蓝光',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 48,
            'quests' => array(1424, 1425),
        ),
        array(
            'npc_id' => 1483,
            'legacy' => 30355,
            'name' => '殷净年',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 49,
            'quests' => array(1160, 1161, 1162, 1163, 1164),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 49,
            'quests' => array(1164, 1165, 1166),
        ),
        array(
            'npc_id' => 1484,
            'legacy' => 30356,
            'name' => '偷偷抹上磷粉',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 49,
            'quests' => array(1422, 1423),
        ),
        array(
            'npc_id' => 1485,
            'legacy' => 30357,
            'name' => '舞娘',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 49,
            'quests' => array(1421, 1422, 1423, 1424),
        ),
        array(
            'npc_id' => 1487,
            'legacy' => 30359,
            'name' => '点点蓝光',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 51,
            'quests' => array(1427, 1428),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 51,
            'quests' => array(),
        ),
        array(
            'npc_id' => 1489,
            'legacy' => 701,
            'name' => '教训野蛮丫头',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1122),
        ),
        array(
            'npc_id' => 1490,
            'legacy' => 30361,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1123, 1124, 1125),
        ),
        array(
            'npc_id' => 1491,
            'legacy' => 30362,
            'name' => '银花',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1125, 1126, 1127, 1128),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1128, 1129, 1144, 1145, 1146, 1147, 1148, 1149, 1150),
        ),
        array(
            'npc_id' => 1492,
            'legacy' => 30363,
            'name' => '挨打的丫环',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1113, 1114),
        ),
        array(
            'npc_id' => 1493,
            'legacy' => 30364,
            'name' => '烧香许愿',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 53,
            'quests' => array(1151),
        ),
        array(
            'npc_id' => 1494,
            'legacy' => 30365,
            'name' => '打人的野蛮丫头',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1114, 1115),
        ),
        array(
            'npc_id' => 1495,
            'legacy' => 30366,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1116, 1117, 1118, 1119, 1120, 1121, 1122, 1123, 1124, 1132, 1133, 1139, 1140, 1141, 1142, 1143),
        ),
        array(
            'npc_id' => 1496,
            'legacy' => 30367,
            'name' => '远远传来一声尖叫',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 53,
            'quests' => array(1130, 1131, 1132, 1133, 1134),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 53,
            'quests' => array(1131, 1135, 1136, 1152, 1153, 1154, 1155),
        ),
        array(
            'npc_id' => 1497,
            'legacy' => 30368,
            'name' => '小流氓',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1137, 1138),
        ),
        array(
            'npc_id' => 1498,
            'legacy' => 700,
            'name' => '教训小流氓',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 52,
            'quests' => array(1138),
        ),
        array(
            'npc_id' => 1499,
            'legacy' => 30369,
            'name' => '点点蓝光',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1428, 1429, 1430),
        ),
        array(
            'npc_id' => 1500,
            'legacy' => 30370,
            'name' => '舞娘',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1430, 1431, 1432),
        ),
        array(
            'npc_id' => 1501,
            'legacy' => 30371,
            'name' => '绿衣女子',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1432, 1433, 1434, 1435, 1436, 1437, 1438, 1439),
        ),
        array(
            'npc_id' => 1502,
            'legacy' => 30372,
            'name' => '飞花教教主',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1439, 1440, 1441, 1442),
        ),
        array(
            'npc_id' => 1503,
            'legacy' => 704,
            'name' => '教训凌月',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1440),
        ),
        array(
            'npc_id' => 1504,
            'legacy' => 705,
            'name' => '杀死绿衣女子',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1433, 1434, 1435, 1436, 1437, 1438, 1465),
        ),
        array(
            'npc_id' => 1505,
            'legacy' => 706,
            'name' => '教训飞贼',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1396, 1397, 1464),
        ),
        array(
            'npc_id' => 1506,
            'legacy' => 30373,
            'name' => '衙役',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1408, 1409),
        ),
        array(
            'npc_id' => 1507,
            'legacy' => 30374,
            'name' => '跟衙役回衙门',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1409, 1410),
        ),
        array(
            'npc_id' => 1508,
            'legacy' => 30375,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1398, 1399, 1400, 1401, 1402, 1403, 1404, 1405, 1406, 1407, 1408),
        ),
        array(
            'npc_id' => 1509,
            'legacy' => 30376,
            'name' => '飞贼',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 57,
            'quests' => array(1396, 1397, 1398),
        ),
        array(
            'npc_id' => 1510,
            'legacy' => 30377,
            'name' => '飞贼背影',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 13,
            'quests' => array(1394, 1395),
        ),
        array(
            'npc_id' => 1511,
            'legacy' => 30378,
            'name' => '飞贼背影',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 59,
            'quests' => array(1393, 1394),
        ),
        array(
            'npc_id' => 1512,
            'legacy' => 30379,
            'name' => '飞贼背影',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 61,
            'quests' => array(1391, 1392),
        ),
        array(
            'npc_id' => 1513,
            'legacy' => 30380,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 16,
            'quests' => array(1225, 1226, 1227, 1228, 1229, 1230),
        ),
        array(
            'npc_id' => 1514,
            'legacy' => 30381,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 85,
            'quests' => array(1378, 1379),
        ),
        array(
            'npc_id' => 1515,
            'legacy' => 30382,
            'name' => '殷净年',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 91,
            'quests' => array(1174, 1175, 1176, 1177, 1178, 1179, 1180, 1181, 1182, 1183, 1184, 1185, 1186, 1187, 1188, 1189, 1190, 1191, 1192, 1193, 1194, 1195),
        ),
        array(
            'npc_id' => 1516,
            'legacy' => 30383,
            'name' => '擂台上',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 91,
            'quests' => array(1177),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 91,
            'quests' => array(1199, 1200, 1201, 1202, 1203, 1204, 1205),
        ),
        array(
            'npc_id' => 1517,
            'legacy' => 30384,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 91,
            'quests' => array(1178, 1179, 1180, 1181, 1182, 1183, 1184, 1185, 1186, 1187, 1188, 1189, 1190, 1191, 1192, 1193, 1194, 1195, 1196, 1197, 1198, 1199, 1200, 1201, 1202, 1203, 1204, 1205, 1206, 1207, 1208, 1209, 1210, 1211, 1212, 1213, 1214, 1215, 1217, 1218, 1219, 1220, 1221, 1222, 1223, 1224, 1225),
        ),
        array(
            'npc_id' => 1518,
            'legacy' => 30385,
            'name' => '秋香',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 91,
            'quests' => array(1211, 1212, 1213, 1214, 1215, 1217, 1218, 1219, 1220, 1221, 1222, 1223),
        ),
        array(
            'npc_id' => 1519,
            'legacy' => 30386,
            'name' => '算命仙',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 91,
            'quests' => array(1213, 1214),
        ),
        array(
            'npc_id' => 1520,
            'legacy' => 30387,
            'name' => '上擂台比武',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 91,
            'quests' => array(1185, 1186),
        ),
        array(
            'npc_id' => 1521,
            'legacy' => 707,
            'name' => '打败萧晓月',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 91,
            'quests' => array(1186),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 93,
            // unbroken-2：1,93 要看得见清清。tianfa：1356 改在村口交，1357 改为点兵马俑；
            // 清清从到达兵马俑坑（1357）一直留到「找到霜儿」（1361）。
            'quests' => array(1357, 1358, 1359, 1360, 1361, 1362),
        ),
        array(
            'npc_id' => 1523,
            'legacy' => 714,
            'name' => '打倒守门兵俑',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 93,
            'quests' => array(1360),
        ),
        array(
            'npc_id' => 1524,
            'legacy' => 30389,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 93,
            'quests' => array(1359, 1360, 1361, 1362, 1363, 1364, 1365, 1366, 1367, 1368, 1369, 1370, 1371, 1372, 1373, 1374, 1375, 1376, 1377, 1378),
        ),
        array(
            'npc_id' => 1526,
            'legacy' => 30391,
            'name' => '客栈古董商',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 96,
            'quests' => array(1384, 1385, 1386, 1387, 1388, 1389, 1390, 1391, 1392, 1393, 1394, 1395, 1396, 1397, 1398, 1399, 1400, 1401),
        ),
        array(
            'npc_id' => 1527,
            'legacy' => 30392,
            'name' => '飞贼',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 96,
            'quests' => array(1385, 1386, 1387, 1388),
        ),
        array(
            'npc_id' => 1505,
            'legacy' => 706,
            'name' => '教训飞贼',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 96,
            'quests' => array(1386, 1464),
        ),
        array(
            'npc_id' => 1528,
            'legacy' => 30393,
            'name' => '黑衣头领',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 96,
            'quests' => array(1080, 1081, 1082, 1083),
        ),
        array(
            'npc_id' => 1529,
            'legacy' => 699,
            'name' => '教训黑衣头领',
            'cmd' => 10,
            'dtx' => 1,
            'dty' => 96,
            'quests' => array(1081),
        ),
        array(
            'npc_id' => 1530,
            'legacy' => 30394,
            'name' => '一动不动的黑衣人',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 96,
            'quests' => array(1084),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 96,
            'quests' => array(1093, 1094, 1095, 1096, 1097, 1098, 1099, 1100, 1104),
        ),
        array(
            'npc_id' => 1531,
            'legacy' => 30395,
            'name' => '呜呜～呜～',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 98,
            'quests' => array(1092, 1093),
        ),
        array(
            'npc_id' => 1532,
            'legacy' => 30396,
            'name' => '外面传来…',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 98,
            'quests' => array(1383, 1384),
        ),
        array(
            'npc_id' => 1533,
            'legacy' => 30397,
            'name' => '摊贩',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 102,
            'quests' => array(1460, 1461),
        ),
        array(
            'npc_id' => 1534,
            'legacy' => 30398,
            'name' => '胆小的书生',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 102,
            'quests' => array(1461, 1463),
        ),
        array(
            'npc_id' => 1535,
            'legacy' => 30399,
            'name' => '胆小的书生',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 111,
            'quests' => array(1463),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 114,
            // unbroken-2：1356/1357 已改到兵马俑坑 1,93，不再在旧村口 1,114 显隐
            'quests' => array(),
        ),
        array(
            'npc_id' => 1536,
            'legacy' => 30400,
            'name' => '霜儿',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 24,
            'quests' => array(1265),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 24,
            // tianfa：村口清清，吴文说完「霜儿被抓走」后在这里谈（1356），1354/1355 吴文两页也要看得见她
            'quests' => array(1354, 1355, 1356),
        ),
        array(
            'npc_id' => 1538,
            'legacy' => 30402,
            'name' => '昏迷的少女',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 25,
            'quests' => array(1254, 1255),
        ),
        array(
            'npc_id' => 1539,
            'legacy' => 30403,
            'name' => '村长吴文',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 25,
            // nongshe：1253 是村口 1537 的最后一页；农舍吴文从 1255 起出现（先点 1254 昏迷的少女）。
            'quests' => array(1255, 1256, 1257, 1258, 1259, 1260, 1261, 1262, 1263, 1264, 1290, 1291, 1292, 1293, 1294, 1296, 1297, 1298, 1299),
        ),
        array(
            'npc_id' => 1540,
            'legacy' => 30404,
            'name' => '霜儿',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 25,
            'quests' => array(1258, 1259, 1260, 1261, 1262, 1263, 1264, 1285, 1286, 1287, 1295, 1590),
        ),
        array(
            'npc_id' => 1541,
            'legacy' => 30405,
            'name' => '你和晓月离开后',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 25,
            'quests' => array(1261, 1262, 1263, 1264),
        ),
        array(
            'npc_id' => 1542,
            'legacy' => 30406,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 25,
            'quests' => array(1284),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 25,
            'quests' => array(1288, 1289),
        ),
        array(
            'npc_id' => 1543,
            'legacy' => 30407,
            'name' => '钓鲤鱼～',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 152,
            'quests' => array(1280, 1281, 1282),
        ),
        array(
            'npc_id' => 1545,
            'legacy' => 30409,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 129,
            'quests' => array(1230, 1231, 1232),
        ),
        array(
            'npc_id' => 1546,
            'legacy' => 30410,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 3,
            'dty' => 0,
            'quests' => array(1350, 1351),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 3,
            'dty' => 0,
            'quests' => array(1349, 1350, 1351, 1352, 1353),
        ),
        array(
            'npc_id' => 1547,
            'legacy' => 712,
            'name' => '杀死赤血龙王',
            'cmd' => 10,
            'dtx' => 3,
            'dty' => 0,
            'quests' => array(1347),
        ),
        array(
            'npc_id' => 1548,
            'legacy' => 30411,
            'name' => '赤血龙王',
            'cmd' => 7,
            'dtx' => 3,
            'dty' => 0,
            'quests' => array(1342, 1343, 1344, 1345, 1346, 1347, 1348, 1349),
        ),
        array(
            'npc_id' => 1549,
            'legacy' => 711,
            'name' => '杀死喽罗',
            'cmd' => 10,
            'dtx' => 3,
            'dty' => 0,
            'quests' => array(1345),
        ),
        array(
            'npc_id' => 1550,
            'legacy' => 30412,
            'name' => '血池',
            'cmd' => 7,
            'dtx' => 3,
            'dty' => 0,
            'quests' => array(1340, 1341, 1342),
        ),
        array(
            'npc_id' => 1455,
            'legacy' => 30330,
            'name' => '清清',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 1,
            'quests' => array(1303, 1304, 1305),
        ),
        array(
            'npc_id' => 1551,
            'legacy' => 30413,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 1,
            'quests' => array(1302, 1303, 1304, 1305, 1306),
        ),
        array(
            'npc_id' => 1552,
            'legacy' => 30414,
            'name' => '晓风',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 1,
            'quests' => array(1301, 1302),
        ),
        array(
            'npc_id' => 1554,
            'legacy' => 30416,
            'name' => '江少云',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 9,
            'quests' => array(1339, 1340),
        ),
        array(
            'npc_id' => 1555,
            'legacy' => 30417,
            'name' => '恢复神志的众道士',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 9,
            'quests' => array(1338, 1339),
        ),
        array(
            'npc_id' => 1556,
            'legacy' => 30418,
            'name' => '晓风',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 9,
            'quests' => array(1306, 1307, 1308, 1309, 1310, 1311, 1312, 1313, 1314, 1315, 1316, 1317, 1318, 1319, 1320, 1321, 1322, 1323, 1324, 1325, 1326, 1327, 1328, 1329, 1330, 1331, 1332, 1333, 1334, 1335, 1336, 1337, 1338),
        ),
        array(
            'npc_id' => 1557,
            'legacy' => 708,
            'name' => '教训清风道长',
            'cmd' => 10,
            'dtx' => 10,
            'dty' => 9,
            'quests' => array(1324),
        ),
        array(
            'npc_id' => 1558,
            'legacy' => 30419,
            'name' => '清风道长',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 9,
            'quests' => array(1319, 1320, 1321, 1322, 1323, 1324, 1325, 1326),
        ),
        array(
            'npc_id' => 1559,
            'legacy' => 30420,
            'name' => '大胡子道长',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 9,
            'quests' => array(1307, 1308, 1309, 1310, 1311, 1312, 1313, 1314),
        ),
        array(
            'npc_id' => 1560,
            'legacy' => 30421,
            'name' => '雄鹿',
            'cmd' => 7,
            'dtx' => 11,
            'dty' => 11,
            'quests' => array(1269),
        ),
        array(
            'npc_id' => 1561,
            'legacy' => 30422,
            'name' => '鹿蹄印～',
            'cmd' => 7,
            'dtx' => 11,
            'dty' => 4,
            'quests' => array(1268),
        ),
        array(
            'npc_id' => 1562,
            'legacy' => 30423,
            'name' => '被夹住的雄鹿',
            'cmd' => 7,
            'dtx' => 11,
            'dty' => 4,
            'quests' => array(1272),
        ),
        array(
            'npc_id' => 1563,
            'legacy' => 30424,
            'name' => '受惊的雄鹿',
            'cmd' => 7,
            'dtx' => 11,
            'dty' => 5,
            'quests' => array(1271),
        ),
        array(
            'npc_id' => 1564,
            'legacy' => 30425,
            'name' => '受惊的雄鹿',
            'cmd' => 7,
            'dtx' => 11,
            'dty' => 10,
            'quests' => array(1270),
        ),
        array(
            'npc_id' => 1565,
            'legacy' => 30426,
            'name' => '捕兽夹',
            'cmd' => 7,
            'dtx' => 11,
            'dty' => 5,
            'quests' => array(1266, 1267),
            // 主线物件，不进 NPC 名单。场景里另画 ！/？ 链接。
            'story' => 1,
        ),
        array(
            'npc_id' => 1566,
            'legacy' => 30427,
            'name' => '蛇妖男',
            'cmd' => 7,
            'dtx' => 17,
            'dty' => 30,
            'quests' => array(1232, 1233, 1234, 1235, 1236),
        ),
        array(
            'npc_id' => 1567,
            'legacy' => 30428,
            'name' => '晓慧',
            'cmd' => 7,
            'dtx' => 17,
            'dty' => 30,
            'quests' => array(1236, 1237, 1238),
        ),
        array(
            'npc_id' => 1568,
            'legacy' => 710,
            'name' => '杀死蛇妖男',
            'cmd' => 10,
            'dtx' => 17,
            'dty' => 30,
            'quests' => array(1234),
        ),
        array(
            'npc_id' => 1569,
            'legacy' => 30429,
            'name' => '狐妖女',
            'cmd' => 7,
            'dtx' => 17,
            'dty' => 0,
            'quests' => array(1238, 1239, 1240, 1241, 1242),
        ),
        array(
            'npc_id' => 1570,
            'legacy' => 30430,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 17,
            'dty' => 0,
            'quests' => array(1243, 1244),
        ),
        array(
            'npc_id' => 1571,
            'legacy' => 709,
            'name' => '杀死狐妖女',
            'cmd' => 10,
            'dtx' => 17,
            'dty' => 0,
            'quests' => array(1241),
        ),
        array(
            'npc_id' => 1572,
            'legacy' => 30431,
            'name' => '村长吴文',
            'cmd' => 7,
            'dtx' => 19,
            'dty' => 0,
            'quests' => array(1372, 1373, 1374, 1375, 1376),
        ),
        array(
            'npc_id' => 1573,
            'legacy' => 30432,
            'name' => '项长老',
            'cmd' => 7,
            'dtx' => 19,
            'dty' => 0,
            'quests' => array(1364, 1365, 1366, 1367, 1368, 1369, 1370, 1371, 1372),
        ),
        array(
            'npc_id' => 1574,
            'legacy' => 703,
            'name' => '被项长老攻击～',
            'cmd' => 10,
            'dtx' => 19,
            'dty' => 0,
            'quests' => array(1363),
        ),
        array(
            'npc_id' => 1575,
            'legacy' => 30433,
            'name' => '霜儿',
            'cmd' => 7,
            'dtx' => 19,
            'dty' => 0,
            'quests' => array(1362, 1363),
        ),
        array(
            'npc_id' => 1576,
            'legacy' => 30434,
            'name' => '被救少女们',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 21,
            'quests' => array(1246, 1247),
        ),
        array(
            'npc_id' => 1578,
            'legacy' => 713,
            'name' => '教训酒鬼',
            'cmd' => 10,
            'dtx' => 21,
            'dty' => 22,
            'quests' => array(1248),
        ),
        array(
            'npc_id' => 1580,
            'legacy' => 30437,
            'name' => '看门大爷老余头',
            'cmd' => 7,
            'dtx' => 21,
            'dty' => 21,
            'quests' => array(1245),
        ),
        // mainline-gaojia-chain：本服实际走到的高家庄是 21,20–21,25（进入高家庄=街道 21,20 → 高家大门 21,21
        // → 西街道 21,22 → 土路 21,23 → 村口 21,24 → 农舍 21,25），旧的 21,8 / 1,114 / 1,115 不在这条路线上。
        // 官方西街道常驻【酒鬼】【小乞丐】，村口常驻【村长吴文】，不按任务显隐：
        //  - 酒鬼 1579（legacy 221）不再在这里藏（原规则 [1247,1248,1249] 会让任务前后街道都空）；打架用的【教训酒鬼】1578 仍按 1248 显隐。
        //  - 小乞丐 1587（legacy 222）、村口吴文 1537（legacy 456）由 map_npc 常驻（SQL 放到 21,22 / 21,24）。
        //  - 1582 是【梦魇(雷)】，与这里无关，不要改。
        //  - 1253 是村口吴文 1537 的最后一页（「就在寒舍内」）；农舍吴文 1539 从 1255 起（先点昏迷的少女 1254）。
        array(
            'npc_id' => 1585,
            'legacy' => 30440,
            'name' => '猎户',
            'cmd' => 7,
            'dtx' => 10,
            'dty' => 14,
            'quests' => array(1265, 1266),
        ),
        array(
            'npc_id' => 1544,
            'legacy' => 30408,
            'name' => '渔夫李定',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 150,
            'quests' => array(1275, 1276, 1277, 1278, 1279, 1283),
        ),
        array(
            'npc_id' => 1586,
            'legacy' => 30441,
            'name' => '？捡起银杏果',
            'cmd' => 7,
            'dtx' => 11,
            'dty' => 5,
            'quests' => array(1271, 1272, 1273, 1274, 1275, 1276, 1277, 1278, 1279, 1280, 1281, 1282, 1283, 1284, 1286, 1287),
        ),
        // 129：雪宫女子 / 饮马峪 / 追魂符 / 雪妖鬼母（按当前环节显隐，bang 仍由 QuestNpcUi 标在当前任务 NPC 上）
        array(
            'npc_id' => 1478,
            'legacy' => 30350,
            'name' => '胆小的书生',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 111,
            'quests' => array(1463, 1467, 1468),
        ),
        array(
            'npc_id' => 1089,
            'legacy' => 0,
            'name' => '马贼',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 111,
            'quests' => array(1466),
        ),
        array(
            'npc_id' => 1592,
            'legacy' => 30450,
            'name' => '发青的尸体',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 104,
            'quests' => array(1469),
        ),
        array(
            'npc_id' => 1462,
            'legacy' => 30335,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 104,
            'quests' => array(1470, 1471, 1474),
        ),
        array(
            'npc_id' => 1593,
            'legacy' => 30451,
            'name' => '白衣女子',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 104,
            'quests' => array(1472, 1473),
        ),
        array(
            'npc_id' => 1462,
            'legacy' => 30335,
            'name' => '萧晓月',
            'cmd' => 7,
            'dtx' => 44,
            'dty' => 21,
            'quests' => array(1475),
        ),
        array(
            'npc_id' => 1205,
            'legacy' => 98,
            'name' => '袁守诚',
            'cmd' => 7,
            'dtx' => 1,
            'dty' => 54,
            'quests' => array(1476, 1477),
        ),
        array(
            'npc_id' => 1595,
            'legacy' => 30453,
            'name' => '？使用追魂符',
            'cmd' => 7,
            'dtx' => 44,
            'dty' => 77,
            'quests' => array(1478),
        ),
        array(
            'npc_id' => 1596,
            'legacy' => 30454,
            'name' => '符咒追踪',
            'cmd' => 7,
            'dtx' => 44,
            'dty' => 77,
            'quests' => array(1479),
        ),
        array(
            'npc_id' => 1593,
            'legacy' => 30451,
            'name' => '白衣女子',
            'cmd' => 7,
            'dtx' => 43,
            'dty' => 47,
            'quests' => array(1480),
        ),
        array(
            'npc_id' => 1594,
            'legacy' => 30452,
            'name' => '雪妖鬼母',
            'cmd' => 7,
            'dtx' => 43,
            'dty' => 47,
            'quests' => array(1481, 1483),
        ),
        array(
            'npc_id' => 1597,
            'legacy' => 30455,
            'name' => '杀死雪妖鬼母',
            'cmd' => 7,
            'dtx' => 43,
            'dty' => 47,
            'quests' => array(1482),
        ),

    );

    public static function apply($npcs, $pid, $dtx, $dty)
    {
        if (!is_array($npcs)) $npcs = array();
        $pid = (int)$pid;
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        $rules = array();
        foreach (self::$RULES as $r) {
            if ((int)$r['dtx'] === $dtx && (int)$r['dty'] === $dty) $rules[] = $r;
        }
        $npcs = self::dropForeign($npcs, $dtx, $dty);
        if (!$rules) return $npcs;
        $show = array();
        $had = array();
        foreach ($rules as $i => $r) {
            // story：地图上的同名行一律拿掉，不当作站着的 NPC。
            $show[$i] = !empty($r['story']) ? false : QuestHeiyi::chainOpen($pid, $r['quests']);
            // mainline-level-gate：链首只差等级时（官方 30 级就能看到 被打书生），NPC 照样站在场景里
            if (!$show[$i] && empty($r['story']) && method_exists('QuestDb', 'gatedMainline')) {
                if (!isset($__gatedIds)) {
                    $__gatedIds = array();
                    foreach (QuestDb::gatedMainline($pid, QuestDb::level($pid)) as $__gq) $__gatedIds[(int)$__gq['id']] = true;
                }
                if (isset($__gatedIds[(int)$r['quests'][0]])) $show[$i] = true;
            }
            if (!empty($r['name']) && $r['name'] === '？捡起银杏果' && $show[$i]) {
                class_exists('PlayerDb');
                if (PlayerDb::get($pid, 'pick_yinxingguo', '') === '1') $show[$i] = false;
            }
            $had[$i] = false;
        }
        $out = array();
        foreach ($npcs as $n) {
            $id = isset($n['id']) ? (int)$n['id'] : 0;
            $name = isset($n['name']) ? $n['name'] : '';
            $base = preg_replace('/（.*$|\(.*$/u', '', $name);
            $matched = false;
            foreach ($rules as $i => $r) {
                $ridleg = (int)$r['legacy'];
                $rn = $r['name'];
                if ($id === (int)$r['npc_id'] || ($ridleg && $id === $ridleg) || $name === $rn || $base === $rn) {
                    $had[$i] = true;
                    $matched = true;
                    if ($show[$i]) $out[] = $n;
                    break;
                }
            }
            if (!$matched) $out[] = $n;
        }
        $i = count($rules) - 1;
        while ($i >= 0) {
            if (!$had[$i] && $show[$i]) {
                $r = $rules[$i];
                array_unshift($out, array(
                    'id' => (int)$r['legacy'] ? (int)$r['legacy'] : (int)$r['npc_id'],
                    'name' => $r['name'],
                    'cmd' => (int)$r['cmd'],
                    'color' => 'blue',
                    'pos' => 'below_img',
                ));
            }
            $i--;
        }
        return $out;
    }

    /**
     * 这条链的人只站在自己那一格。地图库里还留着旧坐标时，不要在旁边的格子再画一个。
     */
    private static function sameActor($n, $r)
    {
        $id = isset($n['id']) ? (int)$n['id'] : 0;
        if ($id > 0 && ($id === (int)$r['npc_id'] || $id === (int)$r['legacy'])) return true;
        return false;
    }

    private static function dropForeign($npcs, $dtx, $dty)
    {
        $out = array();
        foreach ($npcs as $n) {
            $foreign = false;
            foreach (self::$RULES as $r) {
                if ((int)$r['dtx'] !== $dtx || (int)$r['dty'] === $dty) continue;
                if (self::sameActor($n, $r)) { $foreign = true; break; }
            }
            if (!$foreign) $out[] = $n;
        }
        return $out;
    }

    /**
     * 主线物件（捕兽夹）：！/？ 加链接，不带头像。
     * 点击编号仍是 legacy 30426。捕兽夹在进林第一格松树林(2，3)，1266、1267 才能交。
     */
    public static function renderStory($pid, $dtx, $dty, $wjid, $a1, &$cmid, &$cdid, &$clj, &$npc, $tpbl)
    {
        $pid = (int)$pid;
        $dtx = (int)$dtx;
        $dty = (int)$dty;
        class_exists('QuestNpcUi');
        foreach (self::$RULES as $r) {
            if (empty($r['story'])) continue;
            if ((int)$r['dtx'] !== $dtx || (int)$r['dty'] !== $dty) continue;
            if (!QuestHeiyi::chainOpen($pid, $r['quests'])) continue;
            $mark = QuestNpcUi::markerHtml($pid, (int)$r['npc_id'], (int)$tpbl);
            if ($mark === '') $mark = QuestNpcUi::typeHtml(1, (int)$tpbl);
            $cmid = $cmid + 1;
            $cdid[] = $cmid;
            $clj[] = (int)$r['cmd'];
            $npc[] = (int)$r['legacy'] ? (int)$r['legacy'] : (int)$r['npc_id'];
            echo $mark . "<a href='xy.php?uid=$wjid&&cmd=$cmid&&sid=$a1'><font color=blue>" . $r['name'] . "</font></a><br/>";
        }
    }
}

