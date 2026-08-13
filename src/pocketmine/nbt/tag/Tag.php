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

/**
 * All the NBT Tags
 */

namespace pocketmine\nbt\tag;

use pocketmine\nbt\NBT;

abstract class Tag extends \stdClass implements \Stringable {

	protected $value;

	/**
	 * @return mixed
	 */
	public function &getValue(){
		return $this->value;
	}

	/**
	 * @return mixed
	 */
	public abstract function getType();

	public function setValue($value){
		$this->value = $value;
	}

	/**
	 * @return mixed
	 */
	abstract public function write(NBT $nbt, bool $network = false);

	/**
	 * @return mixed
	 */
	abstract public function read(NBT $nbt, bool $network = false);

	public function __toString() : string{
		return (string) $this->value;
	}
}
