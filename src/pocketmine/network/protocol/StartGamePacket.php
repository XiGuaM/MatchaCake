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

namespace pocketmine\network\protocol;

#include <rules/DataPacket.h>

class StartGamePacket extends DataPacket{
	const NETWORK_ID = Info::START_GAME_PACKET;

	public $entityUniqueId;
	public $entityRuntimeId;
	public $x;
	public $y;
	public $z;
	public $seed;
	public $dimension;
	public $generator = 1; //default infinite - 0 old, 1 infinite, 2 flat
	public $gamemode;
	public $worldgamemode;
	public $difficulty;
	public $spawnX;
	public $spawnY;
	public $spawnZ;
	public $hasAchievementsDisabled = 1;
	public $dayCycleStopTime = -1; //-1 = not stopped, any positive value = stopped at that time
	public $eduMode = 0;
	public $rainLevel;
	public $lightningLevel;
	public $commandsEnabled;
	public $isTexturePacksRequired = 0;
	public $unknown;
	public $worldName;

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 107){
			$this->putEntityId($this->entityUniqueId); //EntityUniqueID
			$this->putEntityId($this->entityRuntimeId); //EntityRuntimeID
			$this->putVarInt($this->gamemode); //client gamemode, other field is world gamemode
			$this->putVector3f($this->x, $this->y, $this->z);
			$this->putLFloat($this->pitch);
			$this->putLFloat($this->yaw);
			$this->putVarInt($this->seed);
			$this->putVarInt($this->dimension);
			$this->putVarInt($this->generator);
			$this->putVarInt($this->worldGamemode);
			$this->putVarInt($this->difficulty);
			$this->putBlockCoords($this->spawnX, $this->spawnY, $this->spawnZ);
			$this->putBool($this->hasAchievementsDisabled);
			$this->putVarInt($this->dayCycleStopTime);
			$this->putBool($this->eduMode);
			$this->putLFloat($this->rainLevel);
			$this->putLFloat($this->lightningLevel);
			$this->putBool($this->commandsEnabled);
			$this->putBool($this->isTexturePacksRequired);
			$this->putUnsignedVarInt(0); //TODO: gamerules
			$this->putString($this->unknown);
			$this->putString($this->worldName);
			$this->putString("");//premiumWorldTemplateId
		}elseif($protocol > 84){
			$this->putEntityId($this->entityUniqueId); //EntityUniqueID
			$this->putEntityId($this->entityRuntimeId); //EntityRuntimeID
			$this->putVector3f($this->x, $this->y, $this->z);
			$this->putLFloat($this->pitch);
			$this->putLFloat($this->yaw);
			$this->putVarInt($this->seed);
			$this->putVarInt($this->dimension);
			$this->putVarInt($this->generator);
			$this->putVarInt($this->gamemode);
			$this->putVarInt($this->difficulty);
			$this->putBlockCoords($this->spawnX, $this->spawnY, $this->spawnZ);
			$this->putBool($this->hasAchievementsDisabled);
			$this->putVarInt($this->dayCycleStopTime);
			$this->putBool($this->eduMode);
			$this->putLFloat($this->rainLevel);
			$this->putLFloat($this->lightningLevel);
			$this->putBool($this->commandsEnabled);
			$this->putBool($this->isTexturePacksRequired);
			$this->putString($this->unknown);
			$this->putString($this->worldName);
		}else{
			$this->putInt($this->seed);
			if($protocol > 27) $this->putByte($this->dimension);
			$this->putInt($this->generator);
			$this->putInt($this->gamemode);
			if($protocol > 20){
				$this->putLong($this->entityUniqueId);
			}else{
				$this->putInt($this->entityUniqueId);
			}
			$this->putInt($this->spawnX);
			$this->putInt($this->spawnY);
			$this->putInt($this->spawnZ);
			$this->putFloat($this->x);
			$this->putFloat($this->y);
			$this->putFloat($this->z);
			if($protocol > 27) $this->putByte(1);
			if($protocol > 39){
				$this->putByte(1);
				$this->putByte(0);
				$this->putString($this->unknown);
			}
		}
	}

}
