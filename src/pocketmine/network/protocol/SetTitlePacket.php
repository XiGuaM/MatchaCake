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

class SetTitlePacket extends DataPacket{

	const NETWORK_ID = Info::SET_TITLE_PACKET;

	const TYPE_CLEAR = 0;
	const TYPE_RESET = 1;
	const TYPE_TITLE = 2;
	const TYPE_SUB_TITLE = 3;
	const TYPE_ACTION_BAR = 4;
	const TYPE_TIMES = 5;
	const TYPE_SET_ANIMATION_TIMES = 5;
	const TYPE_SET_TITLE = 2;
	const TYPE_SET_SUBTITLE = 3;
	const TYPE_SET_ACTIONBAR_MESSAGE = 4;

	public $type;
	public $title;
	public $fadeInDuration;
	public $duration;
	public $fadeOutDuration;

	public function decode($protocol){
		$this->type = $this->getVarInt();
		$this->title = $this->getString();
		$this->fadeInDuration = $this->getVarInt();
		$this->duration = $this->getVarInt();
		$this->fadeOutDuration = $this->getVarInt();
	}

	public function encode($protocol){
		$this->reset($protocol);
		$this->putVarInt($this->type);
		$this->putString($this->title);
		$this->putVarInt($this->fadeInDuration);
		$this->putVarInt($this->duration);
		$this->putVarInt($this->fadeOutDuration);
	}

	/**
	 * @return PacketName|string
	 */
	public function getName(){
		return "SetTitlePacket";
	}

}
