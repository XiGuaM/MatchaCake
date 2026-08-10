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

class ContainerSetSlotPacket extends DataPacket{
	const NETWORK_ID = Info::CONTAINER_SET_SLOT_PACKET;

	public $windowid;
	public $slot;
	/** @var Item */
	public $item;
	public $hotbarSlot;
	public $unknown;

	public function decode($protocol){
		$this->protocol = $protocol;
		$this->windowid = $this->getByte();
		if($protocol > 84){
			$this->slot = $this->getVarInt();
			$this->hotbarSlot = $this->getVarInt();
			$this->item = $this->getSlot();
			$this->unknown = $protocol > 91 ? $this->getByte() : 0;
		}else{
			$this->slot = $this->getShort();
			if($protocol > 34) $this->hotbarSlot = $this->getShort();
			$this->item = $this->getSlot();
			$this->unknown = 0;
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		$this->putByte($this->windowid);
		if($protocol > 84){
			$this->putVarInt($this->slot);
			$this->putVarInt($this->hotbarSlot);
			$this->putSlot($this->item);
			if($protocol > 91) $this->putByte($this->unknown);
		}else{
			$this->putShort($this->slot);
			if($protocol > 34) $this->putShort($this->hotbarSlot);
			$this->putSlot($this->item);
		}
	}

}
