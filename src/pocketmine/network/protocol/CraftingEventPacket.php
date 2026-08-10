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

use pocketmine\item\Item;

class CraftingEventPacket extends DataPacket{
	const NETWORK_ID = Info::CRAFTING_EVENT_PACKET;

	public $windowId;
	public $type;
	public $id;
	/** @var Item[] */
	public $input = [];
	/** @var Item[] */
	public $output = [];

	public function clean(){
		$this->input = [];
		$this->output = [];
		return parent::clean();
	}

	public function decode($protocol){
		$this->windowId = $this->getByte();
		if($protocol > 84){
			$this->type = $this->getVarInt();
			$this->id = $this->getUUID();
			$size = $this->getUnsignedVarInt();
			for($i = 0; $i < $size and $i < 128; ++$i){
				$this->input[] = $this->getSlot();
			}
			$size = $this->getUnsignedVarInt();
		}else{
			$this->type = $this->getInt();
			$this->id = $this->getUUID();
			$size = $this->getInt();
			for($i = 0; $i < $size and $i < 128; ++$i){
				$this->input[] = $this->getSlot();
			}
			$size = $this->getInt();
		}
		for($i = 0; $i < $size and $i < 128; ++$i){
			$this->output[] = $this->getSlot();
		}
	}

	public function encode($protocol){

	}

}
