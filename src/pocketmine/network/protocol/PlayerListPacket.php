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

class PlayerListPacket extends DataPacket{
	const NETWORK_ID = Info::PLAYER_LIST_PACKET;

	const TYPE_ADD = 0;
	const TYPE_REMOVE = 1;

	//REMOVE: UUID, ADD: UUID, entity id, name, skinId, skin
	/** @var array[] */
	public $entries = [];
	public $type;

	public function clean(){
		$this->entries = [];
		return parent::clean();
	}

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		$this->putByte($this->type);
		if($protocol > 84){
			$this->putUnsignedVarInt(count($this->entries));
			foreach($this->entries as $d){
				if($this->type === self::TYPE_ADD){
					$this->putUUID($d[0]);
					$this->putEntityId($d[1]);
					$this->putString($d[2]);
					$this->putString($d[3]);
					$this->putString($d[4]);
				}else{
					$this->putUUID($d[0]);
				}
			}
		}else{
			$this->putInt(count($this->entries));
			foreach($this->entries as $d){
				if($this->type === self::TYPE_ADD){
					$this->putUUID($d[0]);
					$this->putLong($d[1]);
					$this->putString($d[2]);
					if($protocol < 37){
						$this->putByte($d[3] == "Standard_CustomSlim" ? 1 : 0);
					}elseif($protocol < 41){
						$this->putShort($d[3] == "Standard_CustomSlim" ? 256 : 0);
					}else{
						$this->putString($d[3]);
					}
					$this->putString($d[4]);
				}else{
					$this->putUUID($d[0]);
				}
			}
		}
	}

}
