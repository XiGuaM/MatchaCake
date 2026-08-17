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

class AnimatePacket extends DataPacket{
	const NETWORK_ID = Info::ANIMATE_PACKET;

	public $action;
	public $eid;

	public function decode($protocol){
		if($protocol > 84){
			$this->action = $this->getVarInt();
			$this->eid = $this->getEntityId();
		}else{
			$this->action = $this->getByte();
			if($protocol > 20){
				$this->eid = $this->getLong();
			}else{
				$this->eid = $this->getInt();
			}
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putVarInt($this->action);
			$this->putEntityId($this->eid);
		}else{
			$this->putByte($this->action);
			if($protocol > 20){
				$this->putLong($this->eid);
			}else{
				$this->putInt($this->eid);
			}
		}
	}

}
