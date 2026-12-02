<?php
/**
 * 注册页随机昵称（PHP 5.6）
 * 一键随出一个可用名字，填进注册表单；仍可手改。
 * 不涉及玩家 ID 分配。
 */
if (!function_exists('reg_random_nickname')) {

    function reg_nickname_surnames()
    {
        return array(
            '李','王','张','刘','陈','杨','赵','黄','周','吴',
            '徐','孙','胡','朱','高','林','何','郭','马','罗',
            '梁','宋','郑','谢','韩','唐','冯','于','董','萧',
            '程','曹','袁','邓','许','傅','沈','曾','彭','吕',
            '苏','卢','蒋','蔡','贾','丁','魏','薛','叶','阎',
            '余','潘','杜','戴','夏','钟','汪','田','任','姜',
            '范','方','石','姚','谭','廖','邹','熊','金','陆',
            '郝','孔','白','崔','康','毛','邱','秦','江','史',
            '顾','侯','邵','孟','龙','万','段','曹','钱','汤',
            '尹','黎','易','常','武','乔','贺','赖','龚','文',
        );
    }

    function reg_nickname_given()
    {
        return array(
            '云飞','天行','无忌','清风','子轩','浩然','逸尘','凌风',
            '志远','承安','景行','明远','嘉树','寒川','望舒','清越',
            '若溪','清辞','婉儿','如烟','思远','语嫣','念安','清秋',
            '小鱼','阿南','阿福','铁柱','石头','大牛','小荷','青青',
            '灵儿','霜华','月白','疏影','听雨','问舟','拾光','晚晴',
            '北辰','南风','东篱','西江','怀远','致远','知秋','听澜',
            '无忧','乐山','永安','长歌','破晓','流光','踏雪','听松',
        );
    }

    /**
     * 生成一个 2～4 字、通过注册页敏感字符检查的昵称。
     */
    function reg_utf8_len($s)
    {
        if (function_exists('iconv_strlen')) return iconv_strlen($s, 'UTF-8');
        if (function_exists('mb_strlen')) return mb_strlen($s, 'UTF-8');
        return preg_match_all('/./u', (string)$s);
    }

    function reg_random_nickname()
    {
        $surnames = reg_nickname_surnames();
        $given = reg_nickname_given();
        $name = $surnames[array_rand($surnames)] . $given[array_rand($given)];
        $len = reg_utf8_len($name);
        if ($len < 1 || $len > 7) {
            $name = '云飞';
        }
        if (preg_match("/[ ';~`@#\$%^&+=)(<>{}]|\\]|\\[|\\/|\\\\|\"|\\|/", $name)) {
            $name = '云飞';
        }
        return $name;
    }
}
