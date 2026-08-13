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

namespace pocketmine\maps;

use pocketmine\nbt\NBT;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\Server;

class MapManager{

	/** @var MapData[] */
	protected static $maps = [];
	/** @var int */
	protected static $mapIdCounter = 10;

	private function __construct(){
		// NOOP
	}

	public static function setMapData(MapData $map) : void{
		self::$maps[$map->getId()] = $map;
	}

	public static function unsetMapData(int $mapId) : void{
		unset(self::$maps[$mapId]);
	}

	public static function getMapDataById(int $id) : ?MapData{
		if(!isset(self::$maps[$id])){
			self::loadMapData($id);
		}
		return self::$maps[$id] ?? null;
	}

	public static function getNextId() : int{
		return self::$mapIdCounter++;
	}

	public static function loadIdCounts() : void{
		@mkdir($path = Server::getInstance()->getDataPath() . "maps/", 0777);
		$nbt = new NBT();

		if(is_file($path . "idcounts.dat")){
			/** @var CompoundTag $data */
			$nbt->read(file_get_contents($path . "idcounts.dat"));
			self::$mapIdCounter = $nbt->getData()->getInt("map", 10);
		}
	}

	public static function loadMapData(int $id) : void{
		@mkdir($path = Server::getInstance()->getDataPath() . "maps/");
		$nbt = new NBT(NBT::BIG_ENDIAN);

		if(is_file($fp = $path . "map_" . strval($id) . ".dat")){
			/** @var CompoundTag $data */
			$nbt->readCompressed(file_get_contents($fp));
			$mp = new MapData($id);
			$mp->readSaveData($nbt->getData());

			self::setMapData($mp);
		}
	}

	public static function saveMaps() : void{
		@mkdir($path = Server::getInstance()->getDataPath() . "maps/", 0777);
		$nbt = new NBT();

		$idcounts = new CompoundTag();
		$idcounts->setInt("map", self::$mapIdCounter);
		$nbt->setData($idcounts);

		file_put_contents($path . "idcounts.dat", $nbt->write());
		$nbt = new NBT(NBT::BIG_ENDIAN);

		foreach(self::$maps as $data){
			if(!$data->isVirtual() and $data->isDirty()){
				$tag = new CompoundTag("data");
				$data->writeSaveData($tag);
				$nbt->setData($tag);

				file_put_contents($path . "map_" . strval($data->getId()) . ".dat", $nbt->writeCompressed());
			}
		}
	}

	public static function resetMaps() : void{
		self::$maps = [];
	}
}
