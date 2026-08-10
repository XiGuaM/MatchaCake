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

class CookedFish extends Fish{
	public function __construct($meta = 0, $count = 1){
		Food::__construct(self::COOKED_FISH, $meta, $count, $meta === self::FISH_SALMON ? "Cooked Salmon" : "Cooked Fish");
	}

	public function getFoodRestore() : int{
		return $this->meta === self::FISH_SALMON ? 6 : 5;
	}

	public function getSaturationRestore() : float{
		return $this->meta === self::FISH_SALMON ? 9.6 : 6;
	}
}
