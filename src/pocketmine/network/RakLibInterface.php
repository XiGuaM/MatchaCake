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

namespace pocketmine\network;

use pocketmine\event\player\PlayerCreationEvent;
use pocketmine\network\protocol\BatchPacket;
use pocketmine\network\protocol\DataPacket;
use pocketmine\network\protocol\Info;
use pocketmine\Player;
use pocketmine\Server;

use raklib\protocol\EncapsulatedPacket;
use raklib\protocol\PacketReliability;
use raklib\RakLib;
use raklib\server\RakLibServer;
use raklib\server\ServerHandler;
use raklib\server\ServerInstance;

class RakLibInterface implements ServerInstance, AdvancedSourceInterface{

	/** @var Server */
	private $server;

	/** @var Network */
	private $network;

	/** @var RakLibServer */
	private $rakLib;

	/** @var Player[] */
	private $players = [];

	/** @var string[] */
	private $identifiers;

	/** @var int[] */
	private $identifiersACK = [];

	/** @var ServerHandler */
	private $interface;

	public function __construct(Server $server){

		$this->server = $server;
		$this->identifiers = [];

		$this->rakLib = new RakLibServer($this->server->getLogger(), $this->server->getLoader(), $this->server->getPort(), $this->server->getIp() === "" ? "0.0.0.0" : $this->server->getIp());
		$this->interface = new ServerHandler($this->rakLib, $this);
	}

	public function setNetwork(Network $network){
		$this->network = $network;
	}

	public function process(){
		$work = false;
		if($this->interface->handlePacket()){
			$work = true;
			$lasttime = time();
			while($this->interface->handlePacket()){
				$diff = time() - $lasttime;
				if($diff >= 1) break;
			}
		}

		if(!$this->rakLib->isRunning() and !$this->rakLib->isShutdown()){
			$this->network->unregisterInterface($this);

			throw new \Exception("RakLib Thread crashed");
		}

		return $work;
	}

	public function closeSession($identifier, $reason) : void{
		if(isset($this->players[$identifier])){
			$player = $this->players[$identifier];
			unset($this->identifiers[spl_object_hash($player)]);
			unset($this->players[$identifier]);
			unset($this->identifiersACK[$identifier]);
			$player->close($player->getLeaveMessage(), $reason);
		}
	}

	public function handlePing($identifier, $ping){
		if(isset($this->players[$identifier])){
			$this->players[$identifier]->setPing($ping);
		}
	}

	public function close(Player $player, $reason = "unknown reason") : void{
		if(isset($this->identifiers[$h = spl_object_hash($player)])){
			unset($this->players[$this->identifiers[$h]]);
			unset($this->identifiersACK[$this->identifiers[$h]]);
			$this->interface->closeSession($this->identifiers[$h], $reason);
			unset($this->identifiers[$h]);
		}
	}

	public function shutdown() : void {
		$this->interface->shutdown();
	}

	public function emergencyShutdown() : void{
		$this->interface->emergencyShutdown();
	}

	public function openSession($identifier, $address, $port, $clientID) : void{
		$ev = new PlayerCreationEvent($this, Player::class, Player::class, null, $address, $port);
		$this->server->getPluginManager()->callEvent($ev);
		$class = $ev->getPlayerClass();

		$player = new $class($this, $ev->getClientId(), $ev->getAddress(), $ev->getPort());
		$this->players[$identifier] = $player;
		$this->identifiersACK[$identifier] = 0;
		$this->identifiers[spl_object_hash($player)] = $identifier;
		$this->server->addPlayer($identifier, $player);
	}

	public function handleEncapsulated($identifier, EncapsulatedPacket $packet, $flags){
		if(isset($this->players[$identifier])){
			try{
				if($packet->buffer !== ""){
					$player = $this->players[$identifier];
					$protocol = $player->getProtocol() ?? (ord($packet->buffer[0]) == 0x8e ? 70 : Info::CURRENT_PROTOCOL);
					if(ord($packet->buffer[0]) == 0xb1 && ord($packet->buffer[5]) == 0x78){
						$pk = $this->network->getPacket(0xb1, 27);
						$pk->setBuffer($packet->buffer, 1);
						$pk->setProtocol(27);
						$pk->decode(27);
						assert($pk->feof(), "Still " . strlen(substr($pk->buffer, $pk->offset)) . " bytes unread!");
						$player->handleDataPacket($pk);
						return;
					}
					$pk = $this->getPacket($packet->buffer, $protocol);
					if($pk !== null){
						$pk->decode($pk->getProtocol());
						assert($pk->feof(), "Still " . strlen(substr($pk->buffer, $pk->offset)) . " bytes unread!");
						$player->handleDataPacket($pk);
					}elseif(ord($packet->buffer[0]) == 0xfe && ord($packet->buffer[1]) == 0x78){
						$pk = $this->network->getPacket(0xfe, 113);
						$pk->setBuffer($packet->buffer, 1);
						$pk->setProtocol(113);
						$pk->decode(113);
						assert($pk->feof(), "Still " . strlen(substr($pk->buffer, $pk->offset)) . " bytes unread!");
						$player->handleDataPacket($pk);
					}
				}
			}catch(\Throwable $e){
				$logger = $this->server->getLogger();
				if(\pocketmine\DEBUG > 1 and isset($pk)){
					$logger->debug("Exception in packet " . get_class($pk) . " 0x" . bin2hex($packet->buffer));
				}
				$logger->logException($e);
			}
		}
	}

	public function blockAddress($address, $timeout = 300){
		$this->interface->blockAddress($address, $timeout);
	}

	public function unblockAddress($address){
		$this->interface->unblockAddress($address);
	}

	public function handleRaw($address, $port, $payload){
		$this->server->handlePacket($address, $port, $payload);
	}

	public function sendRawPacket($address, $port, $payload){
		$this->interface->sendRaw($address, $port, $payload);
	}

	public function notifyACK($identifier, $identifierACK){

	}

	public function setName($name){
		if($this->server->isDServerEnabled()){
			if($this->server->dserverConfig["motdMaxPlayers"] > 0) $pc = $this->server->dserverConfig["motdMaxPlayers"];
			elseif($this->server->dserverConfig["motdAllPlayers"]) $pc = $this->server->getDServerMaxPlayers();
			else $pc = $this->server->getMaxPlayers();

			if($this->server->dserverConfig["motdPlayers"]) $poc = $this->server->getDServerOnlinePlayers();
			else $poc = count($this->server->getOnlinePlayers());
		}else{
			$info = $this->server->getQueryInformation();
			$pc = $info->getMaxPlayerCount();
			$poc = $info->getPlayerCount();
		}

		$this->interface->sendOption("name",
			"MCPE;" . rtrim(addcslashes($name, ";"), '\\') . ";" .
			Info::CURRENT_PROTOCOL . ";" .
			ProtocolManager::MINECRAFT_VERSION_NETWORK . ";" .
			$poc . ";" .
			$pc
		);
	}

	public function setPortCheck($name){
		$this->interface->sendOption("portChecking", (bool) $name);
	}

	public function handleOption($name, $value){
		if($name === "bandwidth"){
			$v = unserialize($value);
			$this->network->addStatistics($v["up"], $v["down"]);
		}
	}

	public function putPacket(Player $player, DataPacket $packet, $needACK = false, $immediate = false){
		if(isset($this->identifiers[$h = spl_object_hash($player)])){
			$identifier = $this->identifiers[$h];
			$pk = null;
			if($player->getProtocol() !== null && $player->getProtocol() > 107 && !$packet instanceof BatchPacket){
				if($this->server->getNetwork()->getPacketId(get_class($packet), 113) !== 0xff && $this->server->getNetwork()->getPacketId(get_class($packet), 113) !== null) $this->server->batchPackets([$player], [$packet], true);
				return null;
			}
			if(!$packet->isEncoded){
				$packet->encode($player->getProtocol() ?? Info::CURRENT_PROTOCOL);
				$packet->isEncoded = true;
			}elseif(!$needACK){
				if(!isset($packet->__encapsulatedPacket)){
					$packet->__encapsulatedPacket = new CachedEncapsulatedPacket();
					$packet->__encapsulatedPacket->identifierACK = null;
					if($player->getProtocol() <= 39 || $player->getProtocol() >= 110){
						$packet->__encapsulatedPacket->buffer = $packet->buffer; // #blameshoghi
					}elseif($player->getProtocol() <= 70){
						$packet->__encapsulatedPacket->buffer = chr(0x8e) . $packet->buffer; // #blameshoghi
					}else{
						$packet->__encapsulatedPacket->buffer = chr(0xfe) . $packet->buffer; // #blameshoghi
					 }
					$packet->__encapsulatedPacket->reliability = PacketReliability::RELIABLE_ORDERED;
					$packet->__encapsulatedPacket->orderChannel = 0;
				}
				$pk = $packet->__encapsulatedPacket;
			}

			if(!$immediate and !$needACK and $packet::NETWORK_ID !== Info::BATCH_PACKET
				and Network::$BATCH_THRESHOLD >= 0
				and strlen($packet->buffer) >= Network::$BATCH_THRESHOLD){
				$this->server->batchPackets([$player], [$packet], true);
				return null;
			}

			if($pk === null){
				$pk = new EncapsulatedPacket();
				if($player->getProtocol() <= 39 || $player->getProtocol() >= 110){
					$pk->buffer = $packet->buffer; // #blameshoghi
				}elseif($player->getProtocol() <= 70){
					$pk->buffer = chr(0x8e) . $packet->buffer; // #blameshoghi
				}else{
					$pk->buffer = chr(0xfe) . $packet->buffer; // #blameshoghi
				}
				$packet->reliability = PacketReliability::RELIABLE_ORDERED;
				$packet->orderChannel = 0;

				if($needACK === true){
					$pk->identifierACK = $this->identifiersACK[$identifier]++;
				}
			}

			$this->interface->sendEncapsulated($identifier, $pk, ($needACK === true ? RakLib::FLAG_NEED_ACK : 0) | ($immediate === true ? RakLib::PRIORITY_IMMEDIATE : RakLib::PRIORITY_NORMAL));

			return $pk->identifierACK;
		}

		return null;
	}

	private function getPacket($buffer, $protocol){
		$pid = ord($buffer[0]);
		$start = 1;
		if($pid == 0xfe){
			$pid = ord($buffer[1]);
			$start++;
		}
		if($pid == 0x8e){
			$pid = ord($buffer[1]);
			$start++;
		}
		if(($data = $this->network->getPacket($pid, $protocol)) === null){
			if(($data = $this->network->getPacket($pid, 70)) === null){
				if(($data = $this->network->getPacket($pid, 27)) === null){
					return null;
				}else{
					$data->setProtocol(27);
				}
			}else{
				$data->setProtocol(70);
			}
		}else{
			$data->setProtocol($protocol);
		}
		$data->setBuffer($buffer, $start);

		return $data;
	}
}
