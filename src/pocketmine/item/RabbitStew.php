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

class RabbitStew extends Food{
	public function __construct($meta = 0, $count = 1){
		parent::__construct(self::RABBIT_STEW, 0, $count, "Rabbit Stew");
	}

	public function getMaxStackSize() : int{
		return 1;
	}

	public function getFoodRestore() : int{
		return 10;
	}

	public function getSaturationRestore() : float{
		return 12;
	}

	public function getResidue(){
		return Item::get(Item::BOWL);
	}
}
