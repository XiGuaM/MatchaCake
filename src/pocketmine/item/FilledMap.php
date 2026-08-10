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

namespace pocketmine\item;

use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\StringTag;
class FilledMap extends Item {
	public function __construct($meta = 0, $count = 1) {
		parent::__construct(self::FILLED_MAP, $meta, $count, "Filled Map");
	}

	public function getMaxStackSize() : int {
		return 1;
	}

	public function setMapId($id){

		$tag = new CompoundTag("", [
			"map_uuid" => new StringTag("map_uuid", $id),
		]);

		$this->setNamedTag($tag);
	}

	public function getMapId() : string {
		return $this->getNamedTagEntry("map_uuid");
	}

}
