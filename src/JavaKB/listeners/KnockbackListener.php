<?php

namespace JavaKB\listeners;

use pocketmine\event\Listener;
use pocketmine\event\entity\EntityDamageByEntityEvent;
use pocketmine\player\Player;
use JavaKB\Main;

class KnockbackListener implements Listener {

    public function __construct(private Main $plugin) {}

    public function onDamage(EntityDamageByEntityEvent $event): void {
        $manager = $this->plugin->getKBManager();

        if (!$manager->isEnabled()) {
            return;
        }

        $victim = $event->getEntity();
        $damager = $event->getDamager();

        if (!$victim instanceof Player || !$damager instanceof Player) {
            return;
        }

        $horizontal = $manager->getHorizontal();
        $vertical = $manager->getVertical();

        $event->setKnockBack($horizontal);
        $event->setAttackCooldown(10);

        $motion = $victim->getDirectionVector()->normalize()->multiply($horizontal);
        $motion->y = $vertical;

        $victim->setMotion($motion);
    }
}