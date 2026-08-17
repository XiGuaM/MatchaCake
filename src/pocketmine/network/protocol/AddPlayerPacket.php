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
use pocketmine\utils\Binary;

class AddPlayerPacket extends DataPacket{
	const NETWORK_ID = Info::ADD_PLAYER_PACKET;

	public $uuid;
	public $clientID;
	public $username;
	public $eid;
	public $x;
	public $y;
	public $z;
	public $speedX;
	public $speedY;
	public $speedZ;
	public $pitch;
	public $headYaw;
	public $yaw;
	public $item;
	public $slim;
	public $skin;
	public $metadata = [];

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putUUID($this->uuid);
			$this->putString($this->username);
			$this->putEntityId($this->eid); //EntityUniqueID
			$this->putEntityId($this->eid); //EntityRuntimeID
			$this->putVector3f($this->x, $this->y, $this->z);
			$this->putVector3f($this->speedX, $this->speedY, $this->speedZ);
			$this->putLFloat($this->pitch);
			$this->putLFloat($this->headYaw ?? $this->yaw);
			$this->putLFloat($this->yaw);
			$this->putSlot($this->item);
			$this->putEntityMetadata(ProtocolManager::convertMetadataTo($this->metadata, $protocol));
		}elseif($protocol > 20){
			if($protocol > 27){
				$this->putUUID($this->uuid);
			}else{
				$this->putLong($this->clientID);
			}
			$this->putString($this->username);
			$this->putLong($this->eid);
			$this->putFloat($this->x);
			$this->putFloat($this->y);
			$this->putFloat($this->z);
			$this->putFloat($this->speedX);
			$this->putFloat($this->speedY);
			$this->putFloat($this->speedZ);
			$this->putFloat($this->yaw);
			$this->putFloat($this->yaw); //TODO headrot
			$this->putFloat($this->pitch);
			if($protocol > 27){
				$this->putSlot($this->item);
			}else{
				$this->putShort($this->item->getId());
				$this->putShort($this->item->getDamage());
				$this->putByte($this->slim ? 1 : 0);
				$this->putString($this->skin);
			}
			$meta = Binary::writeMetadata(ProtocolManager::convertMetadataTo($this->metadata, $protocol));
			$this->put($meta);
		}else{
			$this->putLong($this->clientID);
			$this->putString($this->username);
			$this->putInt($this->eid);
			$this->putFloat($this->x);
			$this->putFloat($this->y);
			$this->putFloat($this->z);
			$this->putByte((int) ($this->yaw * (256 / 360)));
			$this->putByte((int) ($this->pitch * (256 / 360)));
			$this->putShort($this->item->getId());
			$this->putShort($this->item->getDamage());
			$meta = Binary::writeMetadata(ProtocolManager::convertMetadataTo($this->metadata, $protocol));
			$this->put($meta);
		}
	}

}
