<?php

/*
 *
 *   __  __           _            _                ____           _
 *  |  \/  |   __ _  | |_    ___  | |__     __ _   / ___|   __ _  | | __   ___
 *  | |\/| |  / _` | | __|  / __| | '_ \   / _` | | |      / _` | | |/ /  / _ \
 *  | |  | | | (_| | | |_  | (__  | | | | | (_| | | |___  | (_| | |   <  |  __/
 *  |_|  |_|  \__,_|  \__|  \___| |_| |_|  \__,_|  \____|  \__,_| |_|\_\  \___|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author XiGuaM Team
 * @link https://github.com/XiGuaM/MatchaCake
 *
 *
 */

namespace pocketmine\maps;

use pocketmine\network\protocol\ClientboundMapItemDataPacket;
use pocketmine\Player;

class MapInfo{

	/** @var Player */
	public $player;
	public $packetSendTimer = 0;
	public $dirty = true;

	public $minX = 0;
	public $minY = 0;
	public $maxX = 127;
	public $maxY = 127;

	public function __construct(Player $player){
		$this->player = $player;
	}

	public function getPacket(MapData $mapData) : ?ClientboundMapItemDataPacket{
		if($this->dirty){
			$this->dirty = false;
			$pk = new ClientboundMapItemDataPacket();
			$pk->scale = $mapData->getScale();
			$pk->colors = $mapData->getColors();
			$pk->mapId = $mapData->getId();
			$pk->decorations = [];
			foreach($mapData->getDecorations() as $decoration){
				$pk->decorations[] = [
					"rot" => $decoration->getRotation(),
					"img" => $decoration->getIcon(),
					"xOffset" => $decoration->getXOffset(),
					"yOffset" => $decoration->getYOffset(),
					"label" => $decoration->getLabel(),
					"color" => $decoration->getColor()
				];
			}
			$pk->cropTexture($this->minX, $this->minY, $this->maxX + 1 - $this->minX, $this->maxY + 1 - $this->minY);
			return $pk;
		}elseif(($this->packetSendTimer++ % 5) === 0){ // update decorations
			$pk = new ClientboundMapItemDataPacket();
			$pk->scale = $mapData->getScale();
			$pk->mapId = $mapData->getId();
			$pk->decorations = [];
			foreach($mapData->getDecorations() as $decoration){
				$pk->decorations[] = [
					"rot" => $decoration->getRotation(),
					"img" => $decoration->getIcon(),
					"xOffset" => $decoration->getXOffset(),
					"yOffset" => $decoration->getYOffset(),
					"label" => $decoration->getLabel(),
					"color" => $decoration->getColor()
				];
			}
			return $pk;
		}

		return null;
	}

	/**
	 * Calculates map canvas
	 */
	public function updateTextureAt(int $x, int $y) : void{
		if($this->dirty){
			$this->minX = min($this->minX, $x);
			$this->minY = min($this->minY, $y);
			$this->maxX = max($this->maxX, $x);
			$this->maxY = max($this->maxY, $y);
		}else{
			$this->dirty = true;

			$this->minX = $x;
			$this->minY = $y;
			$this->maxX = $x;
			$this->maxY = $y;
		}
	}
}
