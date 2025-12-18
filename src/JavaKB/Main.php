<?php

namespace JavaKB;

use pocketmine\plugin\PluginBase;
use JavaKB\commands\KBCommand;
use JavaKB\listeners\KnockbackListener;
use JavaKB\manager\KBManager;

class Main extends PluginBase {

    private static ?Main $instance = null;
    private ?KBManager $kbManager = null;

    public function onEnable(): void {
        self::$instance = $this;
        $this->saveDefaultConfig();

        $this->kbManager = new KBManager($this);

        $this->getServer()->getPluginManager()->registerEvents(
            new KnockbackListener($this),
            $this
        );

        $this->getServer()->getCommandMap()->register(
            "javakb",
            new KBCommand($this)
        );

        $this->getLogger()->info("JavaKB habilitado");
    }

    public function onDisable(): void {
        $this->getLogger()->info("JavaKB deshabilitado");
    }

    public static function getInstance(): Main {
        return self::$instance;
    }

    public function getKBManager(): KBManager {
        return $this->kbManager;
    }
}