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

class PlayerInputPacket extends DataPacket{
	const NETWORK_ID = Info::PLAYER_INPUT_PACKET;

	public $motionX;
	public $motionY;
	public $unknownBool1;
	public $unknownBool2;

	public function decode($protocol){
		if($protocol > 84){
			$this->motionX = $this->getLFloat();
			$this->motionY = $this->getLFloat();
			$this->unknownBool1 = $this->getBool();
			$this->unknownBool2 = $this->getBool();
		}else{
			$this->motionX = $this->getFloat();
			$this->motionY = $this->getFloat();
			$flags = $this->getByte();
			$this->unknownBool1 = ($flags & 0x80) > 0;
			$this->unknownBool2 = ($flags & 0x40) > 0;
		}
	}

	public function encode($protocol){

	}

}
