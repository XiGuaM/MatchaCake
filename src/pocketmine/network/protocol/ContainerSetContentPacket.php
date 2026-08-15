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

class ContainerSetContentPacket extends DataPacket{
	const NETWORK_ID = Info::CONTAINER_SET_CONTENT_PACKET;

	const SPECIAL_INVENTORY = 0;
	const SPECIAL_ARMOR = 0x78;
	const SPECIAL_CREATIVE = 0x79;
	const SPECIAL_HOTBAR = 0x7a;
	const SPECIAL_CRAFTING = 0x7a;

	public $windowid;
	public $targetEid;
	public $slots = [];
	public $hotbar = [];

	public function clean(){
		$this->slots = [];
		$this->hotbar = [];
		return parent::clean();
	}

	public function decode($protocol){
		$this->protocol = $protocol;
		if($protocol > 107){
			$this->windowid = $this->getUnsignedVarInt();
			$this->targetEid = $this->getEntityId();
		}else{
			$this->windowid = $this->getByte();
		}
		if($protocol > 84){
			$count = $this->getUnsignedVarInt();
			for($s = 0; $s < $count and !$this->feof(); ++$s){
				$this->slots[$s] = $this->getSlot();
			}
			if($this->windowid === self::SPECIAL_INVENTORY){
				$count = $this->getUnsignedVarInt();
				for($s = 0; $s < $count and !$this->feof(); ++$s){
					$this->hotbar[$s] = $this->getVarInt();
				}
			}
		}else{
			$count = $this->getShort();
			for($s = 0; $s < $count and !$this->feof(); ++$s){
				$this->slots[$s] = $this->getSlot();
			}
			if($this->windowid === self::SPECIAL_INVENTORY){
				$count = $this->getShort();
				for($s = 0; $s < $count and !$this->feof(); ++$s){
					$this->hotbar[$s] = $this->getInt();
				}
			}
		}
		var_dump($this);
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 107){
			$this->putUnsignedVarInt($this->windowid);
			$this->putEntityId($this->targetEid);
		}else{
			$this->putByte($this->windowid);
		}
		if($protocol > 84){
			$this->putUnsignedVarInt(count($this->slots));
			foreach($this->slots as $slot){
				$this->putSlot($slot);
			}
			if($this->windowid === self::SPECIAL_INVENTORY and count($this->hotbar) > 0){
				$this->putUnsignedVarInt(count($this->hotbar));
				foreach($this->hotbar as $slot){
					$this->putVarInt($slot);
				}
			}else{
				$this->putUnsignedVarInt(0);
			}
		}else{
			$this->putShort(count($this->slots));
			foreach($this->slots as $slot){
				$this->putSlot($slot);
			}
			if($this->windowid === self::SPECIAL_INVENTORY and count($this->hotbar) > 0){
				$this->putShort(count($this->hotbar));
				foreach($this->hotbar as $slot){
					$this->putInt($slot);
				}
			}else{
				$this->putShort(0);
			}
		}
	}

}
