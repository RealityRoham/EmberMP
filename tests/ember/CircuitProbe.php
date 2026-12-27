<?php

declare(strict_types=1);

namespace ember\tests;

use pocketmine\block\VanillaBlocks as B;
use pocketmine\math\Facing;
use pocketmine\plugin\PluginBase;
use pocketmine\scheduler\ClosureTask;

/**
 * @main ember\tests\CircuitProbe
 * @api 5.0.0
 * @name CircuitProbe
 */
final class CircuitProbe extends PluginBase{
	private int $runs = 0;

	protected function onEnable() : void{
		$this->getLogger()->info("Enable cycle " . ++$this->runs);
		if($this->runs !== 1){
			return;
		}
		$world = $this->getServer()->getWorldManager()->getDefaultWorld();
		$spawn = $world->getSpawnLocation();
		$x = ($spawn->getFloorX() & ~15) + 2;
		$z = ($spawn->getFloorZ() & ~15) + 2;
		if($world->loadChunk($x >> 4, $z >> 4) === null){
			$world->setChunk($x >> 4, $z >> 4, new \pocketmine\world\format\Chunk([], true));
		}
		for($i = 0; $i <= 6; ++$i){
			foreach([0, 3, 6, 9] as $row){
				$world->setBlockAt($x + $i, 109, $z + $row, B::STONE());
				$world->setBlockAt($x + $i, 110, $z + $row, B::AIR());
				$world->setBlockAt($x + $i, 111, $z + $row, B::AIR());
			}
		}
		foreach([0, 3, 6, 9] as $row){
			$world->setBlockAt($x, 110, $z + $row, B::REDSTONE());
			$world->setBlockAt($x + 1, 110, $z + $row, B::REDSTONE_WIRE());
		}
		$world->setBlockAt($x + 2, 110, $z, B::REDSTONE_WIRE());
		$world->setBlockAt($x + 3, 110, $z, B::REDSTONE_LAMP());
		$world->setBlockAt($x + 2, 110, $z + 3, B::REDSTONE_REPEATER()->setFacing(Facing::WEST)->setDelay(2));
		$world->setBlockAt($x + 3, 110, $z + 3, B::REDSTONE_LAMP());
		$world->setBlockAt($x + 2, 110, $z + 6, B::REDSTONE_COMPARATOR()->setFacing(Facing::WEST)->setSubtractMode(true));
		$world->setBlockAt($x + 2, 110, $z + 9, B::STONE());
		$world->setBlockAt($x + 2, 111, $z + 9, B::REDSTONE_WIRE());
		foreach([10, 23] as $delay){
			$this->getScheduler()->scheduleDelayedTask(new ClosureTask(function() use ($world, $x, $z, $delay) : void{
				$actual = [
					$world->getBlockAt($x + 1, 110, $z)->getOutputSignalStrength(),
					$world->getBlockAt($x + 2, 110, $z)->getOutputSignalStrength(),
					(int) $world->getBlockAt($x + 3, 110, $z)->isLit(),
					(int) $world->getBlockAt($x + 3, 110, $z + 3)->isLit(),
					$world->getBlockAt($x + 2, 110, $z + 6)->getOutputSignalStrength(),
					$world->getBlockAt($x + 2, 111, $z + 9)->getOutputSignalStrength()
				];
				$expected = $delay === 10 ? [15, 14, 1, 1, 15, 14] : [0, 0, 0, 0, 0, 0];
				$this->getLogger()->info(($actual === $expected ? "PASS" : "FAIL") . " circuit $delay " . json_encode($actual));
				if($delay === 10){
					foreach([0, 3, 6, 9] as $row){
						$world->setBlockAt($x, 110, $z + $row, B::AIR());
					}
				}
			}), $delay);
		}
	}
}
