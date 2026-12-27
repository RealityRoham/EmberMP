<?php

declare(strict_types=1);

use pocketmine\block\RuntimeBlockStateRegistry;
use pocketmine\block\VanillaBlocks;
use pocketmine\world\format\Chunk;
use pocketmine\world\light\BlockLightUpdate;
use pocketmine\world\light\SkyLightUpdate;
use pocketmine\world\SimpleChunkManager;
use pocketmine\world\utils\SubChunkExplorer;
use pocketmine\world\World;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

function checkLight(int $actual, int $expected) : void{
	if($actual !== $expected){
		throw new RuntimeException("Expected $expected, got $actual");
	}
}

$grid = new SimpleChunkManager(World::Y_MIN, World::Y_MAX);
$registry = RuntimeBlockStateRegistry::getInstance();
$grid->setChunk(0, 0, $west = new Chunk([], true));
$grid->setChunk(1, 0, $east = new Chunk([], true));
$grid->setBlockAt(8, 70, 8, VanillaBlocks::STONE());
$sky = new SkyLightUpdate(new SubChunkExplorer($grid), $registry->lightFilter, $registry->blocksDirectSkyLight);
$sky->recalculateChunk(0, 0);
$sky->execute();
checkLight($west->getSubChunk(4)->getBlockSkyLightArray()->get(8, 7, 8), 15);
checkLight($west->getSubChunk(4)->getBlockSkyLightArray()->get(8, 6, 8), 0);
$level = static fn() => $east->getSubChunk(4)->getBlockLightArray()->get(0, 0, 8);
$times = [];
foreach(range(1, 11) as $run){
	$start = hrtime(true);
	$grid->setBlockAt(15, 64, 8, VanillaBlocks::GLOWSTONE());
	$update = new BlockLightUpdate(new SubChunkExplorer($grid), $registry->lightFilter, $registry->light);
	$update->recalculateNode(15, 64, 8);
	$update->execute();
	checkLight($level(), 14);
	$grid->setBlockAt(15, 64, 8, VanillaBlocks::AIR());
	$update = new BlockLightUpdate(new SubChunkExplorer($grid), $registry->lightFilter, $registry->light);
	$update->recalculateNode(15, 64, 8);
	$update->execute();
	checkLight($level(), 0);
	$times[] = (hrtime(true) - $start) / 1e6;
}
sort($times);
printf("Light checks passed, median %.3f ms for add/remove across two chunks\n", $times[5]);
