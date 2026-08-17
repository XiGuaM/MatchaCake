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

class UpdateBlockPacket extends DataPacket{
	const NETWORK_ID = Info::UPDATE_BLOCK_PACKET;

	const FLAG_NONE = 0b0000;
	const FLAG_NEIGHBORS = 0b0001;
	const FLAG_NETWORK = 0b0010;
	const FLAG_NOGRAPHIC = 0b0100;
	const FLAG_PRIORITY = 0b1000;

	const FLAG_ALL = (self::FLAG_NEIGHBORS | self::FLAG_NETWORK);
	const FLAG_ALL_PRIORITY = (self::FLAG_ALL | self::FLAG_PRIORITY);

	public $x;
	public $z;
	public $y;
	public $blockId;
	public $blockData;
	public $flags;

	public function decode($protocol){
		$this->get(true); // what f**k is this
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putBlockCoords($this->x, $this->y, $this->z);
			$this->putUnsignedVarInt($this->blockId);
			$this->putUnsignedVarInt(($this->flags << 4) | $this->blockData);
		}elseif($protocol > 20){
			if($protocol < 81) $this->putInt(1);
			$this->putInt($this->x);
			$this->putInt($this->z);
			$this->putByte($this->y);
			$this->putByte($this->blockId);
			$this->putByte(($this->flags << 4) | $this->blockData);
		}else{
			$this->putInt($this->x);
			$this->putInt($this->z);
			$this->putByte($this->y);
			$this->putByte($this->blockId);
			$this->putByte($this->blockData);
		}
	}

}
