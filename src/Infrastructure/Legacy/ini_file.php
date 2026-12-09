<?php

/**
 * 旧页面用的 iniFile。方法名和返回值与 fqxy/class/iniclass.php 一致。
 * zt.ini / ztt.ini / yl.ini 交给旧 PlayerStore，其余交给 DbIniStore。
 */
if (!class_exists('iniFile', false)) {
    class iniFile
    {
        public $iniFilePath;
        public $iniFileHandle;
        public $store;

        public function __construct($iniFilePath)
        {
            $this->iniFilePath = $iniFilePath;
            if (!class_exists('PlayerStore', false)) {
                class_exists('PlayerStore');
            }
            $this->store = PlayerStore::match($iniFilePath);
            $this->iniFileHandle = $this->store
                ? PlayerStore::load($this->store[0], $this->store[1], $iniFilePath)
                : DbIniStore::load($iniFilePath);
            if (!is_array($this->iniFileHandle)) {
                $this->iniFileHandle = [];
            }
        }

        public function addCategory($category_name, array $item = [])
        {
            if (!isset($this->iniFileHandle[$category_name]) || !is_array($this->iniFileHandle[$category_name])) {
                $this->iniFileHandle[$category_name] = [];
            }
            foreach ($item as $key => $value) {
                $this->iniFileHandle[$category_name][$key] = $value;
            }
            return $this->save();
        }

        public function addItem($category_name, array $item)
        {
            return $this->updItem($category_name, $item);
        }

        public function getAll()
        {
            return $this->iniFileHandle;
        }

        public function getCategory($category_name)
        {
            return isset($this->iniFileHandle[$category_name]) && is_array($this->iniFileHandle[$category_name])
                ? $this->iniFileHandle[$category_name]
                : [];
        }

        public function getItem($category_name, $item_name)
        {
            $items = $this->getCategory($category_name);
            if ($item_name === null) {
                return null;
            }
            if (is_array($item_name)) {
                $out = [];
                foreach ($item_name as $name) {
                    if ($name === null || $name === '') {
                        continue;
                    }
                    $out[$name] = $items[$name] ?? null;
                }
                return $out;
            }
            return $items[$item_name] ?? null;
        }

        public function updItem($category_name, array $item)
        {
            if (!isset($this->iniFileHandle[$category_name]) || !is_array($this->iniFileHandle[$category_name])) {
                $this->iniFileHandle[$category_name] = [];
            }
            foreach ($item as $key => $value) {
                $this->iniFileHandle[$category_name][$key] = $value;
            }
            return $this->save();
        }

        public function delCategory($category_name)
        {
            unset($this->iniFileHandle[$category_name]);
            return $this->save();
        }

        public function replaceCategories(array $categories)
        {
            foreach ($categories as $category_name => $item) {
                if ($item === null) {
                    unset($this->iniFileHandle[$category_name]);
                } else {
                    $this->iniFileHandle[$category_name] = is_array($item) ? $item : [];
                }
            }
            return $this->save();
        }

        public function delItem($category_name, $item_name)
        {
            if (isset($this->iniFileHandle[$category_name])) {
                unset($this->iniFileHandle[$category_name][$item_name]);
            }
            return $this->save();
        }

        public function save()
        {
            if ($this->store) {
                return PlayerStore::save($this->store[0], $this->store[1], $this->iniFilePath, $this->iniFileHandle);
            }
            return DbIniStore::save($this->iniFilePath, $this->iniFileHandle);
        }

        public function getInt($category_name, $item_name, $default = 0)
        {
            $value = $this->getItem($category_name, $item_name);
            return ($value === null || $value === '') ? (int) $default : (int) $value;
        }

        public function getString($category_name, $item_name, $default = '')
        {
            $value = $this->getItem($category_name, $item_name);
            return $value === null ? (string) $default : (string) $value;
        }
    }
}
