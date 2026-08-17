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

class RemoveEntityPacket extends DataPacket{
	const NETWORK_ID = Info::REMOVE_ENTITY_PACKET;

	public $eid;
	public $clientId;
	public $uuid;

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putEntityId($this->eid);
		}elseif(isset($this->clientId)){
			if($protocol > 27){
				$this->buffer = chr(Info70::REMOVE_PLAYER_PACKET);
			}elseif($protocol > 20){
				$this->buffer = chr(Info27::REMOVE_PLAYER_PACKET);
			}else{
				$this->buffer = chr(Info20::REMOVE_PLAYER_PACKET);
			}
			$this->putLong($this->eid);
			if($protocol > 27){
				$this->putUUID($this->uuid);
			}else{
				$this->putLong($this->clientId);
			}
		}elseif($protocol > 20){
			$this->putLong($this->eid);
		}else{
			$this->putInt($this->eid);
		}
	}

}
