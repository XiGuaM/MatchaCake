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

class TextPacket extends DataPacket{
	const NETWORK_ID = Info::TEXT_PACKET;

	const TYPE_RAW = 0;
	const TYPE_CHAT = 1;
	const TYPE_TRANSLATION = 2;
	const TYPE_POPUP = 3;
	const TYPE_TIP = 4;
	const TYPE_SYSTEM = 5;
	const TYPE_WHISPER = 6;

	public $type;
	public $source;
	public $message;
	public $parameters = [];

	public function decode($protocol){
		$this->protocol = $protocol;
		if($protocol > 20){
			$this->type = $this->getByte();
		}else{
			$this->type = self::TYPE_CHAT;
		}
		if($protocol > 84){
			switch($this->type){
				case self::TYPE_POPUP:
				case self::TYPE_CHAT:
				/** @noinspection PhpMissingBreakStatementInspection */
				case (self::TYPE_WHISPER):
					$this->source = $this->getString();
					//fall through intended for >82, but> 84 has separate handling
				case self::TYPE_RAW:
				case self::TYPE_TIP:
				case self::TYPE_SYSTEM:
					$this->message = $this->getString();
					break;

				case self::TYPE_TRANSLATION:
					$this->message = $this->getString();
					$count = $this->getUnsignedVarInt();
					for($i = 0; $i < $count; ++$i){
						$this->parameters[] = $this->getString();
					}
			}
		}else{
			switch($this->type){
				case self::TYPE_POPUP:
				case self::TYPE_CHAT:
				/** @noinspection PhpMissingBreakStatementInspection */
				case (self::TYPE_WHISPER):
					$this->source = $this->getString();
					//fall through intended for >82, but> 84 has separate handling
				case self::TYPE_RAW:
				case self::TYPE_TIP:
				case self::TYPE_SYSTEM:
					$this->message = $this->getString();
					break;

				case self::TYPE_TRANSLATION:
					$this->message = $this->getString();
					$count = $this->getByte();
					for($i = 0; $i < $count; ++$i){
						$this->parameters[] = $this->getString();
					}
			}
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 20){
			$this->putByte($this->type);
			if($protocol > 84){
				switch($this->type){
					case self::TYPE_POPUP:
					case self::TYPE_CHAT:
					/** @noinspection PhpMissingBreakStatementInspection */
					case self::TYPE_WHISPER:
						$this->putString($this->source);
					case self::TYPE_RAW:
					case self::TYPE_TIP:
					case self::TYPE_SYSTEM:
						$this->putString($this->message);
						break;

					case self::TYPE_TRANSLATION:
						$this->putString($this->message);
						$this->putUnsignedVarInt(count($this->parameters));
						foreach($this->parameters as $p){
							$this->putString($p);
						}
				}
			}else{
				switch($this->type){
					case self::TYPE_POPUP:
					case self::TYPE_CHAT:
					/** @noinspection PhpMissingBreakStatementInspection */
					case self::TYPE_WHISPER:
						$this->putString($this->source);
					case self::TYPE_RAW:
					case self::TYPE_TIP:
					case self::TYPE_SYSTEM:
						$this->putString($this->message);
						break;

					case self::TYPE_TRANSLATION:
						$this->putString($this->message);
						$this->putByte(count($this->parameters));
						foreach($this->parameters as $p){
							$this->putString($p);
						}
				}
			}
		}else{
			$this->buffer = chr(Info20::CHAT_PACKET);
			$this->putString($this->message);
		}
	}

}
