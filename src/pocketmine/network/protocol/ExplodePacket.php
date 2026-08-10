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

class ExplodePacket extends DataPacket{
	const NETWORK_ID = Info::EXPLODE_PACKET;

	public $x;
	public $y;
	public $z;
	public $radius;
	public $records = [];

	public function clean(){
		$this->records = [];
		return parent::clean();
	}

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putVector3f($this->x, $this->y, $this->z);
			$this->putLFloat($this->radius);
			$this->putUnsignedVarInt(count($this->records));
			if(count($this->records) > 0){
				foreach($this->records as $record){
					$this->putBlockCoords($record->x, $record->y, $record->z);
				}
			}
		}else{
			$this->putFloat($this->x);
			$this->putFloat($this->y);
			$this->putFloat($this->z);
			$this->putFloat($this->radius);
			$this->putInt(count($this->records));
			if(count($this->records) > 0){
				foreach($this->records as $record){
					$this->putByte($record->x);
					$this->putByte($record->y);
					$this->putByte($record->z);
				}
			}
		}
	}

}
