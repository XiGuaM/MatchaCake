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

class MovePlayerPacket extends DataPacket{
	const NETWORK_ID = Info::MOVE_PLAYER_PACKET;

	const MODE_NORMAL = 0;
	const MODE_RESET = 1;
	const MODE_ROTATION = 2;

	public $eid;
	public $x;
	public $y;
	public $z;
	public $yaw;
	public $bodyYaw;
	public $pitch;
	public $mode = self::MODE_NORMAL;
	public $onGround;

	public function decode($protocol){
		if($protocol > 84){
			$this->eid = $this->getEntityId(); //EntityRuntimeID
			$this->getVector3f($this->x, $this->y, $this->z);
			$this->pitch = $this->getLFloat();
			$this->yaw = $this->getLFloat();
			$this->bodyYaw = $this->getLFloat();
			$this->mode = $this->getByte();
			$this->onGround = $this->getBool();
			if($protocol > 107) $this->getEntityId();
		}elseif($protocol > 20){
			$this->eid = $this->getLong();
			$this->x = $this->getFloat();
			$this->y = $this->getFloat();
			$this->z = $this->getFloat();
			$this->yaw = $this->getFloat();
			$this->bodyYaw = $this->getFloat();
			$this->pitch = $this->getFloat();
			$this->mode = $this->getByte();
			$this->onGround = $this->getByte() > 0;
		}else{
			$this->eid = $this->getInt();
			$this->x = $this->getFloat();
			$this->y = $this->getFloat() + 1.7;
			$this->z = $this->getFloat();
			$this->yaw = $this->getFloat();
			$this->pitch = $this->getFloat();
			$this->bodyYaw = $this->getFloat();
			$this->mode = ($this->getByte() & 0x80) > 0 ? self::MODE_RESET : self::MODE_NORMAL;
			$this->onGround = true;
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putEntityId($this->eid); //EntityRuntimeID
			$this->putVector3f($this->x, $this->y, $this->z);
			$this->putLFloat($this->pitch);
			$this->putLFloat($this->yaw);
			$this->putLFloat($this->bodyYaw); //TODO
			$this->putByte($this->mode);
			$this->putBool($this->onGround);
			if($protocol > 107) $this->putEntityId(0);
		}elseif($protocol > 20){
			$this->putLong($this->eid);
			$this->putFloat($this->x);
			$this->putFloat($this->y);
			$this->putFloat($this->z);
			$this->putFloat($this->yaw);
			$this->putFloat($this->bodyYaw); //TODO
			$this->putFloat($this->pitch);
			$this->putByte($this->mode);
			$this->putByte($this->onGround ? 1 : 0);
		}else{
			$this->putInt($this->eid);
			$this->putFloat($this->x);
			$this->putFloat($this->y - 1.7);
			$this->putFloat($this->z);
			$this->putFloat($this->yaw);
			$this->putFloat($this->pitch);
			$this->putFloat($this->bodyYaw); //TODO
			$this->putByte($this->mode == self::MODE_RESET ? 0x80 : 0x00);
		}
	}

}
