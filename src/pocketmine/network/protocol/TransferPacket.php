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

class TransferPacket extends DataPacket{
	const NETWORK_ID = Info::TRANSFER_PACKET;

	public $address;
	public $port = 19132;

	public function decode($protocol){

	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 91){
			$this->putString($this->address);
			$this->putLShort($this->port);
		}elseif($protocol < 37){
			if(filter_var($this->address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)){
				$this->putByte(4);
				foreach(explode(".", $this->address) as $b){
					$this->putByte((~((int) $b)) & 0xff);
				}
				$this->putShort($this->port);
			}elseif(filter_var($this->address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)){
				//IPv6
			}
		}
	}

}
