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
use pocketmine\network\ProtocolManager;

class ContainerOpenPacket extends DataPacket{
	const NETWORK_ID = Info::CONTAINER_OPEN_PACKET;

	public $windowid;
	public $type;
	public $slots;
	public $x;
	public $y;
	public $z;
	public $entityId = -1;

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putByte($this->windowid);
			$this->putByte($this->type);
			if($protocol <= 107) $this->putVarInt($this->slots);
			$this->putBlockCoords($this->x, $this->y, $this->z);
			$this->putEntityId($this->entityId);
		}else{
			$this->putByte($this->windowid);
			if($protocol > 39){
				$this->putByte($this->type);
			}else{
				$this->putByte(ProtocolManager::convertInventoryTypeTo($this->type, $protocol));
			}
			$this->putShort($this->slots);
			$this->putInt($this->x);
			$this->putInt($this->y);
			$this->putInt($this->z);
			if($protocol > 39) $this->putLong($this->entityId);
		}
	}

}
