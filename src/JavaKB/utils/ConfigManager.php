<?php

namespace JavaKB\utils;

use pocketmine\utils\Config;
use JavaKB\Main;

class ConfigManager {

    public function __construct(private Main $plugin) {}

    public function get(string $key, mixed $default = null): mixed {
        return $this->plugin->getConfig()->get($key, $default);
    }

    public function getNested(string $key, mixed $default = null): mixed {
        return $this->plugin->getConfig()->getNested($key, $default);
    }

    public function set(string $key, mixed $value): void {
        $this->plugin->getConfig()->set($key, $value);
        $this->save();
    }

    public function setNested(string $key, mixed $value): void {
        $this->plugin->getConfig()->setNested($key, $value);
        $this->save();
    }

    public function save(): void {
        $this->plugin->getConfig()->save();
    }

    public function reload(): void {
        $this->plugin->reloadConfig();
    }

    public function exists(string $key): bool {
        return $this->plugin->getConfig()->exists($key);
    }

    public function remove(string $key): void {
        $this->plugin->getConfig()->remove($key);
        $this->save();
    }

    public function getAll(): array {
        return $this->plugin->getConfig()->getAll();
    }
}