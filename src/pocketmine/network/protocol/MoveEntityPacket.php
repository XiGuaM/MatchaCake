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

class MoveEntityPacket extends DataPacket{
	const NETWORK_ID = Info::MOVE_ENTITY_PACKET;

	public $eid;
	public $x;
	public $y;
	public $z;
	public $yaw;
	public $headYaw;
	public $pitch;

	public function decode($protocol){
		if($protocol > 84){
			$this->eid = $this->getEntityId();
			$this->getVector3f($this->x, $this->y, $this->z);
		}else{
			$this->eid = $this->getLong();
			$this->x = $this->getFloat();
			$this->y = $this->getFloat();
			$this->z = $this->getFloat();
		}
		$this->pitch = $this->getByte() * (360.0 / 256);
		$this->yaw = $this->getByte() * (360.0 / 256);
		$this->headYaw = $this->getByte() * (360.0 / 256);
		if($protocol > 107) $this->getByte();
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 70){
			if($protocol > 84){
				$this->putEntityId($this->eid);
				$this->putVector3f($this->x, $this->y, $this->z);
			}else{
				$this->putLong($this->eid);
				$this->putFloat($this->x);
				$this->putFloat($this->y);
				$this->putFloat($this->z);
			}
			$this->putByte($this->pitch / (360.0 / 256));
			$this->putByte($this->yaw / (360.0 / 256));
			$this->putByte($this->headYaw / (360.0 / 256));
			if($protocol > 107) $this->putByte(0);
		}else{
			$this->putInt(1);
			if($protocol > 20){
				$this->putLong($this->eid);
			}else{
				$this->putInt($this->eid);
			}
			$this->putFloat($this->x);
			$this->putFloat($this->y);
			$this->putFloat($this->z);
			$this->putFloat($this->yaw);
			if($protocol > 20) $this->putFloat($this->headYaw);
			$this->putFloat($this->pitch);
		}
	}
}
