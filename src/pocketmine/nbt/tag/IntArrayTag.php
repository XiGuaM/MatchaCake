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

namespace pocketmine\nbt\tag;

use pocketmine\nbt\NBT;
use function array_values;
use function count;
use function implode;
use function pack;
use function unpack;

#include <rules/NBT.h>

class IntArrayTag extends NamedTag {

	/**
	 * @return int
	 */
	public function getType(){
		return NBT::TAG_IntArray;
	}

	/**
	 * @return mixed|void
	 */
	public function read(NBT $nbt, bool $network = false){
		$size = $nbt->getInt($network);
		$this->value = array_values(unpack($nbt->endianness === NBT::LITTLE_ENDIAN ? "V*" : "N*", $nbt->get($size * 4)));
	}

	/**
	 * @return mixed|void
	 */
	public function write(NBT $nbt, bool $network = false){
		$nbt->putInt(count($this->value), $network);
		$nbt->put(pack($nbt->endianness === NBT::LITTLE_ENDIAN ? "V*" : "N*", ...$this->value));
	}

	public function __toString() : string{
		$str = static::class . "{\n";
		$str .= implode(", ", $this->value);
		return $str . "}";
	}
}
