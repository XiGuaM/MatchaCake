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

class SetEntityMotionPacket extends DataPacket{
	const NETWORK_ID = Info::SET_ENTITY_MOTION_PACKET;

	public $eid;
	public $motionX;
	public $motionY;
	public $motionZ;

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putEntityId($this->eid);
			$this->putVector3f($this->motionX, $this->motionY, $this->motionZ);
		}elseif($protocol > 20){
			if($protocol < 81) $this->putInt(1);
			$this->putLong($this->eid);
			$this->putFloat($this->motionX);
			$this->putFloat($this->motionY);
			$this->putFloat($this->motionZ);
		}else{
			$this->putInt(1);
			$this->putInt($this->eid);
			$this->putShort((int) ($this->motionX * 8000));
			$this->putShort((int) ($this->motionY * 8000));
			$this->putShort((int) ($this->motionZ * 8000));
		}
	}

}
