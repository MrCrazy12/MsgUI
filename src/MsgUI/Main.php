<?php

declare(strict_types=1);

namespace MsgUI;

use MsgUI\form\MessageForm;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\plugin\PluginBase;

final class Main extends PluginBase{
    protected function onEnable(): void{
        $this->saveDefaultConfig();
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args): bool{
        if($command->getName() !== "msgui"){
            return false;
        }

        if(count($args) < 2){
            $sender->sendMessage("Usage: /msgui <player> <message...>");
            return true;
        }

        $playerName = array_shift($args);
        $message = trim(implode(" ", $args));
        if($message === ""){
            $sender->sendMessage("Usage: /msgui <player> <message...>");
            return true;
        }

        $player = $this->getServer()->getPlayerExact($playerName);
        if($player === null){
            $sender->sendMessage("Player not found: " . $playerName);
            return true;
        }

        $config = $this->getConfig();
        $title = (string) $config->get("title", "Message");
        $button1 = (string) $config->get("button1", "OK");
        $button2 = (string) $config->get("button2", "Close");

        $player->sendForm(new MessageForm($title, $message, $button1, $button2));
        $sender->sendMessage("Message sent to " . $player->getName() . ".");
        return true;
    }
}
