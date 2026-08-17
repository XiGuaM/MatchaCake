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

class FullChunkDataPacket extends DataPacket{
	const NETWORK_ID = Info::FULL_CHUNK_DATA_PACKET;

	public $chunkX;
	public $chunkZ;
	public $data;

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putVarInt($this->chunkX);
			$this->putVarInt($this->chunkZ);
			if($protocol > 91){
				$this->putString($this->data);
			}else{
				$this->putByte(0); // ORDER_COLUMNS
				$this->putString(ProtocolManager::convertChunkTo($this->data, $protocol));
			}
		}elseif($protocol > 20){
			$this->putInt($this->chunkX);
			$this->putInt($this->chunkZ);
			if($protocol > 27) $this->putByte(0); // ORDER_COLUMNS
			$data = ProtocolManager::convertChunkTo($this->data, $protocol);
			$this->putInt(strlen($data));
			$this->put($data);
		}else{
			$data = ProtocolManager::convertChunkTo($this->data, $protocol);
			$this->put(zlib_encode(Binary::writeLInt($this->chunkX) . Binary::writeLInt($this->chunkZ) . $data, ZLIB_ENCODING_DEFLATE, 8));
		}
	}

}
