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

class BlockEntityDataPacket extends DataPacket{
	const NETWORK_ID = Info::BLOCK_ENTITY_DATA_PACKET;

	public $x;
	public $y;
	public $z;
	public $namedtag;

	public function decode($protocol){
		if($protocol > 84){
			$this->getBlockCoords($this->x, $this->y, $this->z);
		}else{
			$this->x = $this->getInt();
			if($protocol > 27){
				$this->y = $this->getInt();
			}else{
				$this->y = $this->getByte();
			}
			$this->z = $this->getInt();
		}
		$this->namedtag = $this->get(true);
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putBlockCoords($this->x, $this->y, $this->z);
		}else{
			$this->putInt($this->x);
			if($protocol > 27){
				$this->putInt($this->y);
			}else{
				$this->putByte($this->y);
			}
			$this->putInt($this->z);
		}
		$this->put($this->namedtag);
	}

}
