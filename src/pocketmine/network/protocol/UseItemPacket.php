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
use pocketmine\item\Item;

class UseItemPacket extends DataPacket{
	const NETWORK_ID = Info::USE_ITEM_PACKET;

	public $x;
	public $y;
	public $z;
	public $blockId;
	public $face;
	public $item;
	public $fx;
	public $fy;
	public $fz;
	public $posX;
	public $posY;
	public $posZ;
	public $slot;

	public function decode($protocol){
		if($protocol > 84){
			$this->getBlockCoords($this->x, $this->y, $this->z);
			$this->blockId = $protocol > 91 ? $this->getUnsignedVarInt() : 0;
			$this->face = $this->getVarInt();
			$this->getVector3f($this->fx, $this->fy, $this->fz);
			$this->getVector3f($this->posX, $this->posY, $this->posZ);
			$this->slot = $this->getVarInt();
			$this->item = $this->getSlot();
		}else{
			$this->x = $this->getInt();
			$this->y = $this->getInt();
			$this->z = $this->getInt();
			$this->blockId = 0;
			$this->face = $this->getByte();
			if($protocol > 27){
				$this->fx = $this->getFloat();
				$this->fy = $this->getFloat();
				$this->fz = $this->getFloat();
				$this->posX = $this->getFloat();
				$this->posY = $this->getFloat();
				$this->posZ = $this->getFloat();
				$this->slot = $protocol < 70 ? -1 : $this->getInt();
				$this->item = $this->getSlot();
			}else{
				$this->item = Item::get($this->getShort(), $this->getShort());
				if($protocol > 20){
					$this->getLong(); // eid
				}else{
					$this->getInt(); // eid
				}
				$this->fx = $this->getFloat();
				$this->fy = $this->getFloat();
				$this->fz = $this->getFloat();
				$this->posX = $this->getFloat();
				$this->posY = $this->getFloat();
				$this->posZ = $this->getFloat();
				$this->slot = -1;
			}
		}
	}

	public function encode($protocol){

	}
}
