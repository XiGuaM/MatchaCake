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

class MobArmorEquipmentPacket extends DataPacket{
	const NETWORK_ID = Info::MOB_ARMOR_EQUIPMENT_PACKET;

	public $eid;
	public $slots = [];

	public function decode($protocol){
		$this->protocol = $protocol;
		if($protocol > 84){
			$this->eid = $this->getEntityId();
		}elseif($protocol > 20){
			$this->eid = $this->getLong();
		}else{
			$this->eid = $this->getInt();
		}
		if($protocol > 27){
			$this->slots[0] = $this->getSlot();
			$this->slots[1] = $this->getSlot();
			$this->slots[2] = $this->getSlot();
			$this->slots[3] = $this->getSlot();
		}else{
			$id = $this->getByte();
			$this->slots[0] = Item::get($id == 255 ? 0 : $id);
			$id = $this->getByte();
			$this->slots[1] = Item::get($id == 255 ? 0 : $id);
			$id = $this->getByte();
			$this->slots[2] = Item::get($id == 255 ? 0 : $id);
			$id = $this->getByte();
			$this->slots[3] = Item::get($id == 255 ? 0 : $id);
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putEntityId($this->eid);
		}elseif($protocol > 20){
			$this->putLong($this->eid);
		}else{
			$this->putInt($this->eid);
		}
		if($protocol > 27){
			$this->putSlot($this->slots[0]);
			$this->putSlot($this->slots[1]);
			$this->putSlot($this->slots[2]);
			$this->putSlot($this->slots[3]);
		}else{
			$id = $this->slots[0]->getId();
			$this->putByte($id == 0 ? 255 : $id);
			$id = $this->slots[1]->getId();
			$this->putByte($id == 0 ? 255 : $id);
			$id = $this->slots[2]->getId();
			$this->putByte($id == 0 ? 255 : $id);
			$id = $this->slots[3]->getId();
			$this->putByte($id == 0 ? 255 : $id);
		}
	}

}
