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

class PlayerActionPacket extends DataPacket{
	const NETWORK_ID = Info::PLAYER_ACTION_PACKET;

	const ACTION_START_BREAK = 0;
	const ACTION_ABORT_BREAK = 1;
	const ACTION_STOP_BREAK = 2;

	const ACTION_RELEASE_ITEM = 5;
	const ACTION_STOP_SLEEPING = 6;
	const ACTION_SPAWN_SAME_DIMENSION = 7;
	const ACTION_JUMP = 8;
	const ACTION_START_SPRINT = 9;
	const ACTION_STOP_SPRINT = 10;
	const ACTION_START_SNEAK = 11;
	const ACTION_STOP_SNEAK = 12;
	const ACTION_SPAWN_OVERWORLD = 13;
	const ACTION_SPAWN_NETHER = 14;

	const ACTION_START_GLIDE = 15;
	const ACTION_STOP_GLIDE = 16;

	const ACTION_BUILD_DENIED = 17;

	const ACTION_CONTINUE_BREAK = 18;

	public $eid;
	public $action;
	public $x;
	public $y;
	public $z;
	public $face;

	public function decode($protocol){
		if($protocol > 84){
			$this->eid = $this->getEntityId();
			$this->action = $this->getVarInt();
			$this->getBlockCoords($this->x, $this->y, $this->z);
			$this->face = $this->getVarInt();
		}elseif($protocol > 20){
			$this->eid = $this->getLong();
			$this->action = $this->getInt();
			$this->x = $this->getInt();
			$this->y = $this->getInt();
			$this->z = $this->getInt();
			$this->face = $this->getInt();
		}else{
			$this->action = $this->getInt();
			$this->x = $this->getInt();
			$this->y = $this->getInt();
			$this->z = $this->getInt();
			$this->face = $this->getInt();
			$this->eid = $this->getInt();
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putEntityId($this->eid);
			$this->putVarInt($this->action);
			$this->putBlockCoords($this->x, $this->y, $this->z);
			$this->putVarInt($this->face);
		}else{
			$this->putLong($this->eid);
			$this->putInt($this->action);
			$this->putInt($this->x);
			$this->putInt($this->y);
			$this->putInt($this->z);
			$this->putInt($this->face);
		}
	}

}
