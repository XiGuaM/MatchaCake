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

class AdventureSettingsPacket extends DataPacket{
	const NETWORK_ID = Info::ADVENTURE_SETTINGS_PACKET;

	const PERMISSION_NORMAL = 0;
	const PERMISSION_OPERATOR = 1;
	const PERMISSION_HOST = 2;
	const PERMISSION_AUTOMATION = 3;
	const PERMISSION_ADMIN = 4;

	public $worldImmutable = false;
	public $noPvp = false;
	public $noPvm = false;
	public $noMvp = false;

	public $autoJump = true;
	public $allowFlight = false;
	public $noClip = false;
	public $worldBuilder = false;
	public $isFlying = false;
	public $muted = false;

	/*
	 bit mask | flag name
	0x00000001 world_immutable
	0x00000002 no_pvp
	0x00000004 no_pvm
	0x00000008 no_mvp
	0x00000010 ?
	0x00000020 auto_jump
	0x00000040 allow_fly
	0x00000080 noclip
	0x00000100 world_builder (seems to allow building even if the world_immutable flag is set (???))
	0x00000200 is_flying
	*/

	public $flags = 0;
	public $userPermission;

	public function decode($protocol){
		if($protocol > 84){
			$this->flags = $this->getUnsignedVarInt();
			$this->userPermission = $this->getUnsignedVarInt();
		}else{
			$this->flags = $this->getInt();
			$this->userPermission = $this->getInt();
			$this->getInt(); //globalPermission - unused in 0.15
		}

		$this->worldImmutable = (bool) ($this->flags & 1);
		$this->noPvp = (bool) ($this->flags & (1 << 1));
		$this->noPvm = (bool) ($this->flags & (1 << 2));
		$this->noMvp = (bool) ($this->flags & (1 << 3));

		$this->autoJump = (bool) ($this->flags & (1 << 5));
		$this->allowFlight = (bool) ($this->flags & (1 << 6));
		$this->noClip = (bool) ($this->flags & (1 << 7));
		$this->worldBuilder = (bool) ($this->flags & (1 << 8));
		$this->isFlying = (bool) ($this->flags & (1 << 9));
		$this->muted = (bool) ($this->flags & (1 << 10));
	}

	public function encode($protocol){
		$this->reset($protocol);

		if($protocol > 84){
			$this->flags |= ((int) $this->worldImmutable);
			$this->flags |= ((int) $this->noPvp) << 1;
			$this->flags |= ((int) $this->noPvm) << 2;
			$this->flags |= ((int) $this->noMvp) << 3;

			$this->flags |= ((int) $this->autoJump) << 5;
			$this->flags |= ((int) $this->allowFlight) << 6;
			$this->flags |= ((int) $this->noClip) << 7;
			$this->flags |= ((int) $this->worldBuilder) << 8;
			$this->flags |= ((int) $this->isFlying) << 9;
			$this->flags |= ((int) $this->muted) << 10;
			$this->putUnsignedVarInt($this->flags);
			$this->putUnsignedVarInt($this->userPermission);
		}else{
			$this->flags |= ((int) $this->worldImmutable);
			$this->flags |= 0x02; // No PvP (Remove hit markers client-side).
			$this->flags |= 0x04; // No PvM (Remove hit markers client-side).
			$this->flags |= 0x08; // No PvE (Remove hit markers client-side).

			$this->flags |= ((int) $this->autoJump) << 6;
			$this->flags |= ((int) $this->allowFlight) << 7;
			$this->flags |= ((int) $this->noClip) << 8;
			$this->putInt($this->flags);
			if($protocol > 39){
				$this->putInt(2);
				$this->putInt(2); //globalPermission
			}
		}
	}

}
