<?php

namespace JavaKB\commands;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\player\Player;
use JavaKB\Main;

class KBCommand extends Command {

    public function __construct(private Main $plugin) {
        parent::__construct("kb", "Ajusta el knockback del servidor", "/kb <set|reset|toggle>");
        $this->setPermission("javakb.command");
    }

    public function execute(CommandSender $sender, string $label, array $args): bool {
        if (!$sender->hasPermission("javakb.command")) {
            $sender->sendMessage($this->plugin->getKBManager()->getMessage("no-permission"));
            return false;
        }

        if (empty($args)) {
            $sender->sendMessage("§eUso: /kb <set|reset|toggle>");
            return false;
        }

        $manager = $this->plugin->getKBManager();

        switch (strtolower($args[0])) {
            case "set":
                if (!isset($args[1]) || !isset($args[2])) {
                    $sender->sendMessage("§eUso: /kb set <horizontal> <vertical>");
                    return false;
                }

                $horizontal = (float) $args[1];
                $vertical = (float) $args[2];
                $manager->setKnockback($horizontal, $vertical);
                $sender->sendMessage($manager->getMessage("kb-set", [
                    "horizontal" => $horizontal,
                    "vertical" => $vertical
                ]));
                break;

            case "reset":
                $manager->reset();
                $sender->sendMessage($manager->getMessage("kb-reset"));
                break;

            case "toggle":
                $enabled = $manager->toggle();
                $sender->sendMessage($manager->getMessage($enabled ? "kb-enabled" : "kb-disabled"));
                break;

            default:
                $sender->sendMessage("§eUso: /kb <set|reset|toggle>");
                return false;
        }

        return true;
    }
}