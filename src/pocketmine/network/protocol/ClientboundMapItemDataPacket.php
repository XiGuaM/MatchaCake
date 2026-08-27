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
use pocketmine\utils\Color;

class ClientboundMapItemDataPacket extends DataPacket {
	const NETWORK_ID = Info::CLIENTBOUND_MAP_ITEM_DATA_PACKET;

	const BITFLAG_TEXTURE_UPDATE = 0x02;
	const BITFLAG_DECORATION_UPDATE = 0x04;
	const BITFLAG_ENTITY_UPDATE = 0x08;

	public $mapId;
	public $type;
	public $eids = [];
	public $scale = 0;
	public $decorations = [];
	public $width = 128;
	public $height = 128;
	public $xOffset = 0;
	public $yOffset = 0;
	/** @var Color[][] */
	public $colors = [];
	public $encodedColors = null;

	public function decode($protocol){
		if($protocol > 84){
			$this->mapId = $this->getVarInt();
			$this->type = $this->getUnsignedVarInt();
			if(($this->type & self::BITFLAG_ENTITY_UPDATE) !== 0){
				$count = $this->getUnsignedVarInt();
				for($i = 0; $i < $count; ++$i){
					$this->eids[] = $this->getVarInt(); //entity unique ID, signed var-int
				}
			}
			if(($this->type & (self::BITFLAG_DECORATION_UPDATE | self::BITFLAG_TEXTURE_UPDATE)) !== 0){
				$this->scale = $this->getByte();
			}
			if(($this->type & self::BITFLAG_DECORATION_UPDATE) !== 0){
				$count = $this->getUnsignedVarInt();
				for($i = 0; $i < $count; ++$i){
					$weird = $this->getVarInt();
					$this->decorations[$i]["rot"] = $weird & 0x0f;
					$this->decorations[$i]["img"] = $weird >> 4;
					$this->decorations[$i]["xOffset"] = $this->getByte();
					$this->decorations[$i]["yOffset"] = $this->getByte();
					$this->decorations[$i]["label"] = $this->getString();
					$this->decorations[$i]["color"] = Color::fromARGB($this->getLInt());
				}
			}
			if(($this->type & self::BITFLAG_TEXTURE_UPDATE) !== 0){
				$this->width = $this->getVarInt();
				$this->height = $this->getVarInt();
				$this->xOffset = $this->getVarInt();
				$this->yOffset = $this->getVarInt();
				for($y = 0; $y < $this->height; ++$y){
					for($x = 0; $x < $this->width; ++$x){
						$this->colors[$y][$x] = Color::fromABGR($this->getUnsignedVarInt());
					}
				}
			}
		}else{
			$this->mapId = $this->getLong();
			$this->type = $this->getInt();
			if(($this->type & self::BITFLAG_TEXTURE_UPDATE) !== 0){
				$this->scale = $this->getByte();
				$this->width = $this->getInt();
				$this->height = $this->getInt();
				$this->xOffset = $this->getInt();
				$this->yOffset = $this->getInt();
				for($y = 0; $y < $this->height; ++$y){
					for($x = 0; $x < $this->width; ++$x){
						$r = $this->getByte();
						$g = $this->getByte();
						$b = $this->getByte();
						$a = $this->getByte();
						$this->colors[$y][$x] = Color::fromARGB(($a << 24) | ($r << 16) | ($g << 8) | $b);
					}
				}
			}
		}
	}

	public function encode($protocol){
		$this->reset($protocol);
		if(isset($this->encodedColors)){
			if($protocol > 84){
				$this->putVarInt($this->mapId);
				$this->putUnsignedVarInt(self::BITFLAG_TEXTURE_UPDATE);
				$this->putByte($this->scale);
				$this->putVarInt($this->width);
				$this->putVarInt($this->height);
				$this->putVarInt($this->xOffset);
				$this->putVarInt($this->yOffset);
				$this->buffer .= $this->encodedColors;
			}else{
				$this->putLong($this->mapId);
				$this->putInt(self::BITFLAG_TEXTURE_UPDATE);
				$this->putByte($this->scale);
				$this->putInt($this->width);
				$this->putInt($this->height);
				$this->putInt($this->xOffset);
				$this->putInt($this->yOffset);
				$this->buffer .= $this->encodedColors;
			}
			return;
		}
		if($protocol > 84){
			$this->putVarInt($this->mapId); //entity unique ID, signed var-int
			$type = 0;
			if(($eidsCount = count($this->eids)) > 0){
				$type |= self::BITFLAG_ENTITY_UPDATE;
			}
			if(($decorationCount = count($this->decorations)) > 0){
				$type |= self::BITFLAG_DECORATION_UPDATE;
			}
			if(count($this->colors) > 0){
				$type |= self::BITFLAG_TEXTURE_UPDATE;
			}
			$this->putUnsignedVarInt($type);
			if(($type & self::BITFLAG_ENTITY_UPDATE) !== 0){ //TODO: find out what these are for
				$this->putUnsignedVarInt($eidsCount);
				foreach($this->eids as $eid){
					$this->putVarInt($eid);
				}
			}
			if(($type & (self::BITFLAG_TEXTURE_UPDATE | self::BITFLAG_DECORATION_UPDATE)) !== 0){
				$this->putByte($this->scale);
			}
			if(($type & self::BITFLAG_DECORATION_UPDATE) !== 0){
				$this->putUnsignedVarInt($decorationCount);
				foreach($this->decorations as $decoration){
					$this->putVarInt(($decoration["rot"] & 0x0f) | ($decoration["img"] << 4));
					$this->putByte($decoration["xOffset"]);
					$this->putByte($decoration["yOffset"]);
					$this->putString($decoration["label"]);
					$this->putLInt($decoration["color"]->toARGB());
				}
			}
			if(($type & self::BITFLAG_TEXTURE_UPDATE) !== 0){
				$this->putVarInt($this->width);
				$this->putVarInt($this->height);
				$this->putVarInt($this->xOffset);
				$this->putVarInt($this->yOffset);
				for($y = 0; $y < $this->height; ++$y){
					for($x = 0; $x < $this->width; ++$x){
						$this->putUnsignedVarInt($this->colors[$y][$x]->toABGR());
					}
				}
			}
		}else{
			$this->putLong($this->mapId);
			$type = 0x00;
			if(count($this->colors) > 0){
				$type |= self::BITFLAG_TEXTURE_UPDATE;
			}
			$this->putInt($type);
			if(($type & (self::BITFLAG_TEXTURE_UPDATE | self::BITFLAG_DECORATION_UPDATE)) !== 0){
				$this->putByte($this->scale);
			}
			if(($type & self::BITFLAG_DECORATION_UPDATE) !== 0){
				$this->putInt($decorationCount);
				foreach($this->decorations as $decoration){
					$this->putInt(($decoration["rot"] & 0x0f) | ($decoration["img"] << 4));
					$this->putByte($decoration["xOffset"]);
					$this->putByte($decoration["yOffset"]);
					$this->putString($decoration["label"]);
					$color = $decoration["color"];
					$this->putByte($color->getR());
					$this->putByte($color->getG());
					$this->putByte($color->getB());
					$this->putByte($color->getA());
				}
			}
			if(($type & self::BITFLAG_TEXTURE_UPDATE) !== 0){
				$this->putInt($this->width);
				$this->putInt($this->height);
				$this->putInt($this->xOffset);
				$this->putInt($this->yOffset);
				for($y = 0; $y < $this->height; ++$y){
					for($x = 0; $x < $this->width; ++$x){
						$color = $this->colors[$y][$x];
						$this->putByte($color->getR());
						$this->putByte($color->getG());
						$this->putByte($color->getB());
						$this->putByte($color->getA());
					}
				}
			}
		}
	}

	public function cropTexture(int $minX, int $minY, int $maxX, int $maxY) : void{
		$this->height = $maxY;
		$this->width = $maxX;
		$this->xOffset = $minX;
		$this->yOffset = $minY;
		$newColors = [];
		for($y = 0; $y < $maxY; $y++){
			for($x = 0; $x < $maxX; $x++){
				$newColors[$y][$x] = $this->colors[$minY + $y][$minX + $x];
			}
		}
		$this->colors = $newColors;
	}

	public function setEncodedData(int $mapId, string $encodedData, int $protocol){
		$this->mapId = $mapId;
		$this->type = self::BITFLAG_TEXTURE_UPDATE;
		$this->scale = 0;
		$this->width = 128;
		$this->height = 128;
		$this->xOffset = 0;
		$this->yOffset = 0;
		$this->encodedColors = $encodedData;
		$this->encodedProtocol = $protocol;
	}
}
