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

class InventoryActionPacket extends DataPacket{
	const NETWORK_ID = Info::INVENTORY_ACTION_PACKET;

	public $uvarint0;
	public $item;
	public $varint1;
	public $varint2;

	public function decode($protocol){
		$this->protocol = $protocol;
	}

	public function encode($protocol){
		$this->reset($protocol);
		$this->putUnsignedVarInt($this->uvarint0);
		$this->putSlot($this->item);
		$this->putVarInt($this->varint1);
		$this->putVarInt($this->varint2);
	}
}
