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

class PlaySoundPacket extends DataPacket{

	const NETWORK_ID = Info::PLAY_SOUND_PACKET;

	public $unknown;
	public $x;
	public $y;
	public $z;
	public $unknown1;
	public $unknown2;

	public function decode($protocol){
		$this->unknown = $this->getString();
		$this->getBlockCoords($this->x, $this->y, $this->z); //Not sure if it's BlockCoords
		$this->unknown1 = $this->getFloat();
		$this->unknown2 = $this->getFloat();
	}

	public function encode($protocol){
		$this->reset($protocol);
		$this->putString($this->unknown);
		$this->putBlockCoords($this->x, $this->y, $this->z); //Not sure if it's BlockCoords
		$this->putFloat($this->unknown1);
		$this->putFloat($this->unknown2);
	}

	/**
	 * @return PacketName|string
	 */
	public function getName(){
		return "PlaySoundPacket";
	}

}
