<?php

declare(strict_types=1);

namespace pocketmine\block;

use pocketmine\block\utils\AnalogRedstoneSignalEmitter;
use pocketmine\block\utils\RedstoneWireConnectionType;
use pocketmine\math\Facing;
use function max;

/** @internal Directions point from the receiver to its neighbour. */
final class RedstonePower{
	public static function input(Block $source, int $side, bool $dust = false) : int{
		if($source instanceof RedstoneWire){
			if($dust){
				return max(0, $source->getOutputSignalStrength() - 1);
			}
			if($side === Facing::DOWN || ($side !== Facing::UP && $source->getConnection(Facing::opposite($side)) === RedstoneWireConnectionType::NONE)){
				return 0;
			}
			return $source->getOutputSignalStrength();
		}
		if(($source instanceof RedstoneRepeater || $source instanceof RedstoneComparator) && $source->getFacing() !== $side){
			return 0;
		}
		return match(true){
			$source instanceof Redstone => 15,
			$source instanceof Lever => $source->isActivated() ? 15 : 0,
			$source instanceof Button, $source instanceof SimplePressurePlate => $source->isPressed() ? 15 : 0,
			$source instanceof RedstoneTorch => $source->isLit() && $source->getFacing() !== $side ? 15 : 0,
			$source instanceof RedstoneRepeater => $source->isPowered() ? 15 : 0,
			$source instanceof AnalogRedstoneSignalEmitter => $source->getOutputSignalStrength(),
			default => 0
		};
	}

	public static function isPowered(Block $receiver) : bool{
		foreach(Facing::OFFSET as $side => $_){
			if(self::input($receiver->getSide($side), $side) > 0){
				return true;
			}
		}
		return false;
	}
}
