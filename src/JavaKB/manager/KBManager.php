<?php

namespace JavaKB\manager;

use JavaKB\Main;

class KBManager {

    public function __construct(
        private Main $plugin,
        private float $horizontal = 0.4,
        private float $vertical = 0.4,
        private bool $enabled = true
    ) {
        $this->loadConfig();
    }

    private function loadConfig(): void {
        $config = $this->plugin->getConfig();
        $this->horizontal = (float) $config->getNested("knockback.horizontal", 0.4);
        $this->vertical = (float) $config->getNested("knockback.vertical", 0.4);
        $this->enabled = (bool) $config->getNested("knockback.enabled", true);
    }

    public function setKnockback(float $horizontal, float $vertical): void {
        $this->horizontal = $horizontal;
        $this->vertical = $vertical;
        $this->saveToConfig();
    }

    public function reset(): void {
        $this->horizontal = 0.4;
        $this->vertical = 0.4;
        $this->enabled = true;
        $this->saveToConfig();
    }

    public function toggle(): bool {
        $this->enabled = !$this->enabled;
        $this->saveToConfig();
        return $this->enabled;
    }

    private function saveToConfig(): void {
        $config = $this->plugin->getConfig();
        $config->setNested("knockback.horizontal", $this->horizontal);
        $config->setNested("knockback.vertical", $this->vertical);
        $config->setNested("knockback.enabled", $this->enabled);
        $config->save();
    }

    public function getHorizontal(): float {
        return $this->horizontal;
    }

    public function getVertical(): float {
        return $this->vertical;
    }

    public function isEnabled(): bool {
        return $this->enabled;
    }

    public function getMessage(string $key, array $replacements = []): string {
        $message = $this->plugin->getConfig()->getNested("messages." . $key, "");
        foreach ($replacements as $search => $replace) {
            $message = str_replace("{" . $search . "}", $replace, $message);
        }
        return $message;
    }
}