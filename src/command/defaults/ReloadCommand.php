<?php

declare(strict_types=1);

namespace pocketmine\command\defaults;

use pocketmine\command\CommandSender;
use pocketmine\permission\DefaultPermissionNames;
use function count;
use function preg_match;

final class ReloadCommand extends VanillaCommand{
	public function __construct(){
		parent::__construct("reload", "Refresh configuration, resource packs and active plugins", "/reload <seconds>");
		$this->setPermission(DefaultPermissionNames::COMMAND_RELOAD);
	}

	public function execute(CommandSender $sender, string $commandLabel, array $args) : bool{
		if(count($args) !== 1 || preg_match('/^[1-9][0-9]{0,3}$/D', $args[0]) !== 1 || (int) $args[0] > 3600){
			$sender->sendMessage("Usage: /reload <seconds> (1-3600)");
			return false;
		}
		if(!$sender->getServer()->scheduleLiveReload((int) $args[0])){
			$sender->sendMessage("A reload is already pending or the server is stopping.");
			return false;
		}
		return true;
	}
}
