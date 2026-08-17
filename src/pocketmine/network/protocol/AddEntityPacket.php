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
use pocketmine\entity\Attribute;
use pocketmine\entity\Creature;
use pocketmine\entity\Entity;
use pocketmine\network\ProtocolManager;
use pocketmine\utils\Binary;

class AddEntityPacket extends DataPacket{
	const NETWORK_ID = Info::ADD_ENTITY_PACKET;

	public $eid;
	public $type;
	public $x;
	public $y;
	public $z;
	public $speedX;
	public $speedY;
	public $speedZ;
	public $yaw;
	public $pitch;
	/** @var Attribute[] */
	public $attributes = [];
	public $metadata = [];
	public $links = [];

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putEntityId($this->eid); //EntityUniqueID - TODO: verify this
			$this->putEntityId($this->eid);
			$this->putUnsignedVarInt($this->type);
			$this->putVector3f($this->x, $this->y, $this->z);
			$this->putVector3f($this->speedX, $this->speedY, $this->speedZ);
			$this->putLFloat($this->pitch * (256 / 360));
			$this->putLFloat($this->yaw * (256 / 360));
			$this->putUnsignedVarInt(count($this->attributes));
			foreach($this->attributes as $entry){
				$this->putString($entry->getName());
				$this->putLFloat($entry->getMinValue());
				$this->putLFloat($entry->getValue());
				$this->putLFloat($entry->getMaxValue());
			}
			$this->putEntityMetadata(ProtocolManager::convertMetadataTo($this->metadata, $protocol));
			$this->putUnsignedVarInt(count($this->links));
			foreach($this->links as $link){
				$this->putEntityId($link[0]);
				$this->putEntityId($link[1]);
				$this->putByte($link[2]);
			}
		}elseif($protocol > 20){
			$this->putLong($this->eid);
			$this->putInt($this->type);
			$this->putFloat($this->x);
			$this->putFloat($this->y);
			$this->putFloat($this->z);
			$this->putFloat($this->speedX);
			$this->putFloat($this->speedY);
			$this->putFloat($this->speedZ);
			if($protocol > 70){
				$this->putFloat($this->yaw * 0.71111);
				$this->putFloat($this->pitch * 0.71111);
				$this->putInt(0); //modifiers
			}else{
				$this->putFloat($this->yaw);
				$this->putFloat($this->pitch);
			}
			$meta = Binary::writeMetadata(ProtocolManager::convertMetadataTo($this->metadata, $protocol));
			$this->put($meta);
			$this->putShort(count($this->links));
			foreach($this->links as $link){
				$this->putLong($link[0]);
				$this->putLong($link[1]);
				$this->putByte($link[2]);
			}
		}else{
			$isMob = is_a(Entity::getEntityByType($this->type), Creature::class, true);
			if($isMob) $this->buffer = chr(Info20::ADD_MOB_PACKET);
			$this->putInt($this->eid);
			$this->putInt($this->type);
			if($isMob){
				$this->putInt($this->x);
				$this->putInt($this->y);
				$this->putInt($this->z);
				$this->putByte(floor($this->yaw * (256 / 360)));
				$this->putByte(floor($this->pitch * (256 / 360)));
				$this->put(Binary::writeMetadata($this->metadata));
			}else{
				$this->putFloat($this->x);
				$this->putFloat($this->y);
				$this->putFloat($this->z);
				$this->putInt(1);
				$this->putShort($this->speedX * 8000);
				$this->putShort($this->speedY * 8000);
				$this->putShort($this->speedZ * 8000);
			}
		}
	}

}
