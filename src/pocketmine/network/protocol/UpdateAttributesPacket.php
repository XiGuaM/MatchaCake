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

class UpdateAttributesPacket extends DataPacket{

	const NETWORK_ID = Info::UPDATE_ATTRIBUTES_PACKET;

	public $entityId;

	/** @var Attribute[] */
	public $entries = [];

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putEntityId($this->entityId);
			$this->putUnsignedVarInt(count($this->entries));
			foreach($this->entries as $entry){
				$this->putLFloat($entry->getMinValue());
				$this->putLFloat($entry->getMaxValue());
				$this->putLFloat($entry->getValue());
				$this->putLFloat($entry->getDefaultValue());
				$this->putString($entry->getName());
			}
		}else{
			$this->putLong($this->entityId);
			$this->putShort(count($this->entries));
			foreach($this->entries as $entry){
				$this->putFloat($entry->getMinValue());
				$this->putFloat($entry->getMaxValue());
				$this->putFloat($entry->getValue());
				$this->putString($entry->getNameForProtocol(82));
			}
		}
	}

}
