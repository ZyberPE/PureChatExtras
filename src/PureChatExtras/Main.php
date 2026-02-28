<?php
declare(strict_types=1);

namespace PureChatExtras;

use _64FF00\PureChat\PureChat;
use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\command\PluginCommand;
use pocketmine\plugin\PluginBase;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;

class Main extends PluginBase{

    private ?PureChat $pureChat = null;

    public function onEnable() : void{
        $plugin = $this->getServer()->getPluginManager()->getPlugin("PureChat");

        if(!$plugin instanceof PureChat){
            $this->getLogger()->error("PureChat not found! Disabling...");
            $this->getServer()->getPluginManager()->disablePlugin($this);
            return;
        }

        $this->pureChat = $plugin;

        $suffix = $this->getServer()->getCommandMap()->getCommand("setsuffix");
        if($suffix instanceof PluginCommand){
            $suffix->setUsage("/setsuffix <player> <suffix>");
            $suffix->setExecutor($this);
        }

        $prefix = $this->getServer()->getCommandMap()->getCommand("setprefix");
        if($prefix instanceof PluginCommand){
            $prefix->setUsage("/setprefix <player> <prefix>");
            $prefix->setExecutor($this);
        }
    }

    public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{
        if($this->pureChat === null){
            return false;
        }

        switch(strtolower($command->getName())){

            case "setprefix":
                if(!isset($args[0])){
                    return false;
                }

                $player = $this->getServer()->getPlayerExact($args[0]);

                if(!$player instanceof Player){
                    return $this->pureChat->onCommand($sender, $command, $label, $args);
                }

                array_shift($args);
                $prefix = str_replace("{BLANK}", " ", implode(" ", $args));

                $world = $this->pureChat->getConfig()->get("enable-multiworld-chat")
                    ? $player->getWorld()->getFolderName()
                    : null;

                $this->pureChat->setPrefix($prefix, $player, $world);

                $sender->sendMessage(TextFormat::GREEN . PureChat::MAIN_PREFIX . " You set your prefix to " . $prefix . ".");
                return true;

            case "setsuffix":
                if(!isset($args[0])){
                    return false;
                }

                $player = $this->getServer()->getPlayerExact($args[0]);

                if(!$player instanceof Player){
                    return $this->pureChat->onCommand($sender, $command, $label, $args);
                }

                array_shift($args);
                $suffix = str_replace("{BLANK}", " ", implode(" ", $args));

                $world = $this->pureChat->getConfig()->get("enable-multiworld-chat")
                    ? $player->getWorld()->getFolderName()
                    : null;

                $this->pureChat->setSuffix($suffix, $player, $world);

                $sender->sendMessage(TextFormat::GREEN . PureChat::MAIN_PREFIX . " You set your suffix to " . $suffix . ".");
                return true;
        }

        return true;
    }
}
