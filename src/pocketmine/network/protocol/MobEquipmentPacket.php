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

class MobEquipmentPacket extends DataPacket{
	const NETWORK_ID = Info::MOB_EQUIPMENT_PACKET;

	public $eid;
	public $item;
	public $slot;
	public $selectedSlot;
	public $unknownByte;

	public function decode($protocol){
		$this->protocol = $protocol;
		if($protocol > 84){
			$this->eid = $this->getEntityId(); //EntityRuntimeID
			$this->item = $this->getSlot();
			$this->slot = $this->getByte();
			$this->selectedSlot = $this->getByte();
			$this->unknownByte = $this->getByte();
		}else{
			if($protocol > 20){
				$this->eid = $this->getLong();
			}else{
				$this->eid = $this->getInt();
			}
			if($protocol > 27){
				$this->item = $this->getSlot();
			}else{
				$this->item = Item::get($this->getShort(), $this->getShort());
			}
			$this->slot = $this->getByte();
			$this->selectedSlot = $protocol > 20 ? $this->getByte() : 0;
			$this->unknownByte = 0;
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putEntityId($this->eid); //EntityRuntimeID
			$this->putSlot($this->item);
			$this->putByte($this->slot);
			$this->putByte($this->selectedSlot);
			$this->putByte($this->unknownByte);
		}else{
			if($protocol > 20){
				$this->putLong($this->eid);
			}else{
				$this->putInt($this->eid);
			}
			if($protocol > 27){
				$this->putSlot($this->item);
			}else{
				$this->putShort($this->item->getId());
				$this->putShort($this->item->getDamage());
			}
			$this->putByte($this->slot);
			if($protocol > 20) $this->putByte($this->selectedSlot);
		}
	}

}
