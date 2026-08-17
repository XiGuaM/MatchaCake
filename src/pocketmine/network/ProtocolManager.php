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

use pocketmine\network\protocol\AddEntityPacket;
use pocketmine\network\protocol\AddHangingEntityPacket;
use pocketmine\network\protocol\AddItemEntityPacket;
use pocketmine\network\protocol\AddItemPacket;
use pocketmine\network\protocol\AddPaintingPacket;
use pocketmine\network\protocol\AddPlayerPacket;
use pocketmine\network\protocol\AdventureSettingsPacket;
use pocketmine\network\protocol\AnimatePacket;
use pocketmine\network\protocol\AvailableCommandsPacket;
use pocketmine\network\protocol\BatchPacket;
use pocketmine\network\protocol\BlockEntityDataPacket;
use pocketmine\network\protocol\BlockEventPacket;
use pocketmine\network\protocol\BlockPickRequestPacket;
use pocketmine\network\protocol\BossEventPacket;
use pocketmine\network\protocol\CameraPacket;
use pocketmine\network\protocol\ChangeDimensionPacket;
use pocketmine\network\protocol\ChunkRadiusUpdatedPacket;
use pocketmine\network\protocol\ClientboundMapItemDataPacket;
use pocketmine\network\protocol\ClientToServerHandshakePacket;
use pocketmine\network\protocol\CommandBlockUpdatePacket;
use pocketmine\network\protocol\CommandStepPacket;
use pocketmine\network\protocol\ContainerClosePacket;
use pocketmine\network\protocol\ContainerOpenPacket;
use pocketmine\network\protocol\ContainerSetContentPacket;
use pocketmine\network\protocol\ContainerSetDataPacket;
use pocketmine\network\protocol\ContainerSetSlotPacket;
use pocketmine\network\protocol\CraftingDataPacket;
use pocketmine\network\protocol\CraftingEventPacket;
use pocketmine\network\protocol\DisconnectPacket;
use pocketmine\network\protocol\DropItemPacket;
use pocketmine\network\protocol\EntityEventPacket;
use pocketmine\network\protocol\ExplodePacket;
use pocketmine\network\protocol\FullChunkDataPacket;
use pocketmine\network\protocol\HurtArmorPacket;
use pocketmine\network\protocol\InteractPacket;
use pocketmine\network\protocol\InventoryActionPacket;
use pocketmine\network\protocol\ItemFrameDropItemPacket;
use pocketmine\network\protocol\LevelEventPacket;
use pocketmine\network\protocol\LevelSoundEventPacket;
use pocketmine\network\protocol\LoginPacket;
use pocketmine\network\protocol\MapInfoRequestPacket;
use pocketmine\network\protocol\MobArmorEquipmentPacket;
use pocketmine\network\protocol\MobEffectPacket;
use pocketmine\network\protocol\MobEquipmentPacket;
use pocketmine\network\protocol\MoveEntityPacket;
use pocketmine\network\protocol\MovePlayerPacket;
use pocketmine\network\protocol\PlayerActionPacket;
use pocketmine\network\protocol\PlayerFallPacket;
use pocketmine\network\protocol\PlayerInputPacket;
use pocketmine\network\protocol\PlayerListPacket;
use pocketmine\network\protocol\PlaySoundPacket;
use pocketmine\network\protocol\PlayStatusPacket;
use pocketmine\network\protocol\RemoveBlockPacket;
use pocketmine\network\protocol\RemoveEntityPacket;
use pocketmine\network\protocol\ReplaceItemInSlotPacket;
use pocketmine\network\protocol\RequestChunkRadiusPacket;
use pocketmine\network\protocol\ResourcePackChunkDataPacket;
use pocketmine\network\protocol\ResourcePackChunkRequestPacket;
use pocketmine\network\protocol\ResourcePackClientResponsePacket;
use pocketmine\network\protocol\ResourcePackDataInfoPacket;
use pocketmine\network\protocol\ResourcePacksInfoPacket;
use pocketmine\network\protocol\ResourcePackStackPacket;
use pocketmine\network\protocol\RespawnPacket;
use pocketmine\network\protocol\RiderJumpPacket;
use pocketmine\network\protocol\ServerToClientHandshakePacket;
use pocketmine\network\protocol\SetCommandsEnabledPacket;
use pocketmine\network\protocol\SetDifficultyPacket;
use pocketmine\network\protocol\SetEntityDataPacket;
use pocketmine\network\protocol\SetEntityLinkPacket;
use pocketmine\network\protocol\SetEntityMotionPacket;
use pocketmine\network\protocol\SetHealthPacket;
use pocketmine\network\protocol\SetPlayerGameTypePacket;
use pocketmine\network\protocol\SetSpawnPositionPacket;
use pocketmine\network\protocol\SetTimePacket;
use pocketmine\network\protocol\SetTitlePacket;
use pocketmine\network\protocol\ShowCreditsPacket;
use pocketmine\network\protocol\SpawnExperienceOrbPacket;
use pocketmine\network\protocol\StartGamePacket;
use pocketmine\network\protocol\StopSoundPacket;
use pocketmine\network\protocol\TakeItemEntityPacket;
use pocketmine\network\protocol\TextPacket;
use pocketmine\network\protocol\TransferPacket;
use pocketmine\network\protocol\UpdateAttributesPacket;
use pocketmine\network\protocol\UpdateBlockPacket;
use pocketmine\network\protocol\UpdateTradePacket;
use pocketmine\network\protocol\UseItemPacket;

use pocketmine\network\protocol\Info20;
use pocketmine\network\protocol\Info27;
use pocketmine\network\protocol\Info70;
use pocketmine\network\protocol\Info82;
use pocketmine\network\protocol\Info91;
use pocketmine\network\protocol\Info102;
use pocketmine\network\protocol\Info as Info107;
use pocketmine\network\protocol\Info113;

use pocketmine\network\protocol\types\InventoryNetworkIds;
use pocketmine\entity\Entity;
use pocketmine\level\generator\biome\Biome;
use pocketmine\level\particle\Particle;
use pocketmine\nbt\NBT;
use pocketmine\utils\Binary;
use pocketmine\utils\BinaryStream;

class ProtocolManager{

	/**
	 * 0.9.0.b1 -> unknown
	 * 0.9.0.b2 -> 15
	 * 0.9.0.b3 - 0.9.0.b6 -> unknown
	 * 0.9.0.b7 -> 16
	 * 0.9.0.b8 - 0.9.0.b11 -> unknown
	 * 0.9.0.b12 -> 17
	 * 0.9.0 - 0.9.4 -> unknown
	 * 0.9.5 -> 18
	 * 0.10.0.b1 - 0.10.0.b5 -> 19
	 * 0.10.0.b6 - 0.10.5 -> 20
	 * 0.11.0.b1 - 0.11.0.b3 -> 21
	 * 0.11.0.b4 -> 22
	 * 0.11.0.b5 - 0.11.0.b6 -> 23
	 * 0.11.0.b7 -> 24
	 * 0.11.0.b8 - 0.11.0.b10 -> 25
	 * 0.11.0.b11 - 0.11.0.b13 -> 26
	 * 0.11.0.b14 - 0.11.1 -> 27
	 * 0.11.2 -> unknown
	 * 0.12.0 -> 28
	 * 0.12.0.1 -> unknown
	 * 0.12.1.b1 -> 29
	 * 0.12.1.b2 - 0.12.1.b3 -> 30
	 * 0.12.1.b4 - 0.12.1.b5 -> 31
	 * 0.12.1.b6 -> 32
	 * 0.12.1.b7 - 0.12.1.b8 -> 33
	 * 0.12.1.b9 - 0.12.3 -> 34
	 * 0.13.0.b1 - 0.13.0.b2 -> 37
	 * 0.13.0.b3 - 0.13.1 -> 38
	 * 0.13.2 -> 39
	 * 0.14.0.b1 - 0.14.0.b2 -> 41
	 * 0.14.0.b3 -> 42
	 * 0.14.0.b4 - 0.14.0.b5 -> 43
	 * 0.14.0.b6 -> 44
	 * 0.14.0.b7 - 0.14.0 -> 45,
	 * 0.14.1 -> 46
	 * 0.14.2 / 0.15.0.a2 - 0.15.0.a4 -> 60
	 * 0.14.3 -> 70
	 * 0.15.0.b1 - 0.15.3 -> 81
	 * 0.15.4 - 0.15.8 -> 82
	 * 0.15.5 -> unknown
	 * 0.15.9 -> 83
	 * 0.15.10 ->84
	 * 0.16.0.b1 - 0.16.0.b5 -> 90
	 * 0.16.0 - 0.17.0.2 -> 91
	 * 1.0.0.0 - 1.0.0.1 -> 92
	 * 1.0.0.2 - 1.0.2 -> 100
	 * 1.0.3.0 - 1.0.4.0 -> 101
	 * 1.0.4.1 - 1.0.4 -> 102
	 * 1.0.5.0 - 1.0.6.0 -> 105
	 * 1.0.6 -> 106
	 * 1.0.7 - 1.0.9 -> 107
	 * 1.1.0.0 - 1.1.0.5 -> 110
	 * 1.1.0.8 -> 111
	 * 1.1.0.9 -> 112
	 * 1.1.0 - 1.1.7 -> 113
	 */

	const MINECRAFT_VERSION = ["v0.9", "v0.10", "v0.11", "v0.12", "v0.13", "v0.14", "v0.15", "v0.16", "v0.17", "v1.0", "v1.1"];
	const MINECRAFT_VERSION_NETWORK = "";

	private $protocolInfos = [];
	private $packetPool = [];
	private $acceptedProtocols = [];

	public function __construct(){
		$this->protocolInfos = [Info113::class, Info107::class, Info102::class, Info91::class, Info82::class, Info70::class, Info27::class, Info20::class];
		foreach($this->protocolInfos as $info){
			$this->registerPackets($info::CURRENT_PROTOCOL, $info);
			foreach($info::ACCEPTED_PROTOCOLS as $acceptedProtocol){
				$this->acceptedProtocols[$acceptedProtocol] = $info;
			}
		}
	}

	public function isAcceptedProtocol(int $protocol){
		return isset($this->acceptedProtocols[$protocol]);
	}

	public function getCurrentProtocol(int $protocol){
		$info = $this->acceptedProtocols[$protocol] ?? Info107::class;
		return $info::CURRENT_PROTOCOL;
	}

	public function getProtocolInfos(){
		return $this->protocolInfos;
	}

	public function getPacketPool(){
		return $this->packetPool;
	}

	private function registerPackets(int $protocolVersion, $protocolInfo){
		$this->packetPool[$protocolVersion][$protocolInfo::ADD_ENTITY_PACKET] = AddEntityPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ADD_HANGING_ENTITY_PACKET] = AddHangingEntityPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ADD_ITEM_ENTITY_PACKET] = AddItemEntityPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ADD_ITEM_PACKET] = AddItemPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ADD_PAINTING_PACKET] = AddPaintingPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ADD_PLAYER_PACKET] = AddPlayerPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ADVENTURE_SETTINGS_PACKET] = AdventureSettingsPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ANIMATE_PACKET] = AnimatePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::AVAILABLE_COMMANDS_PACKET] = AvailableCommandsPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::BATCH_PACKET] = BatchPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::BLOCK_ENTITY_DATA_PACKET] = BlockEntityDataPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::BLOCK_EVENT_PACKET] = BlockEventPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::BOSS_EVENT_PACKET] = BossEventPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CAMERA_PACKET] = CameraPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CHANGE_DIMENSION_PACKET] = ChangeDimensionPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CHUNK_RADIUS_UPDATED_PACKET] = ChunkRadiusUpdatedPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CLIENTBOUND_MAP_ITEM_DATA_PACKET] = ClientboundMapItemDataPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CLIENT_TO_SERVER_HANDSHAKE_PACKET] = ClientToServerHandshakePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::COMMAND_STEP_PACKET] = CommandStepPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CONTAINER_CLOSE_PACKET] = ContainerClosePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CONTAINER_OPEN_PACKET] = ContainerOpenPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CONTAINER_SET_CONTENT_PACKET] = ContainerSetContentPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CONTAINER_SET_DATA_PACKET] = ContainerSetDataPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CONTAINER_SET_SLOT_PACKET] = ContainerSetSlotPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CRAFTING_DATA_PACKET] = CraftingDataPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::CRAFTING_EVENT_PACKET] = CraftingEventPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::DISCONNECT_PACKET] = DisconnectPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::DROP_ITEM_PACKET] = DropItemPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ENTITY_EVENT_PACKET] = EntityEventPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::EXPLODE_PACKET] = ExplodePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::FULL_CHUNK_DATA_PACKET] = FullChunkDataPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::HURT_ARMOR_PACKET] = HurtArmorPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::INTERACT_PACKET] = InteractPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::INVENTORY_ACTION_PACKET] = InventoryActionPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::ITEM_FRAME_DROP_ITEM_PACKET] = ItemFrameDropItemPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::LEVEL_EVENT_PACKET] = LevelEventPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::LEVEL_SOUND_EVENT_PACKET] = LevelSoundEventPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::LOGIN_PACKET] = LoginPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::MAP_INFO_REQUEST_PACKET] = MapInfoRequestPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::MOB_ARMOR_EQUIPMENT_PACKET] = MobArmorEquipmentPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::MOB_EQUIPMENT_PACKET] = MobEquipmentPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::MOVE_ENTITY_PACKET] = MoveEntityPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::MOVE_PLAYER_PACKET] = MovePlayerPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::PLAYER_FALL_PACKET] = PlayerFallPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::PLAYER_ACTION_PACKET] = PlayerActionPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::PLAYER_INPUT_PACKET] = PlayerInputPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::PLAYER_LIST_PACKET] = PlayerListPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::PLAY_STATUS_PACKET] = PlayStatusPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::REMOVE_BLOCK_PACKET] = RemoveBlockPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::REMOVE_ENTITY_PACKET] = RemoveEntityPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::REPLACE_ITEM_IN_SLOT_PACKET] = ReplaceItemInSlotPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::REQUEST_CHUNK_RADIUS_PACKET] = RequestChunkRadiusPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::RESOURCE_PACK_CHUNK_REQUEST_PACKET] = ResourcePackChunkRequestPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::RESOURCE_PACK_CHUNK_DATA_PACKET] = ResourcePackChunkDataPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::RESOURCE_PACK_CLIENT_RESPONSE_PACKET] = ResourcePackClientResponsePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::RESOURCE_PACK_DATA_INFO_PACKET] = ResourcePackDataInfoPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::RESOURCE_PACKS_INFO_PACKET] = ResourcePacksInfoPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::RESOURCE_PACK_STACK_PACKET] = ResourcePackStackPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::RESPAWN_PACKET] = RespawnPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::RIDER_JUMP_PACKET] = RiderJumpPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SHOW_CREDITS_PACKET] = ShowCreditsPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SERVER_TO_CLIENT_HANDSHAKE_PACKET] = ServerToClientHandshakePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_COMMANDS_ENABLED_PACKET] = SetCommandsEnabledPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_DIFFICULTY_PACKET] = SetDifficultyPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_ENTITY_DATA_PACKET] = SetEntityDataPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_ENTITY_LINK_PACKET] = SetEntityLinkPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_ENTITY_MOTION_PACKET] = SetEntityMotionPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_HEALTH_PACKET] = SetHealthPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_PLAYER_GAME_TYPE_PACKET] = SetPlayerGameTypePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_SPAWN_POSITION_PACKET] = SetSpawnPositionPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_TIME_PACKET] = SetTimePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SPAWN_EXPERIENCE_ORB_PACKET] = SpawnExperienceOrbPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::START_GAME_PACKET] = StartGamePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::TAKE_ITEM_ENTITY_PACKET] = TakeItemEntityPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::TEXT_PACKET] = TextPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::TRANSFER_PACKET] = TransferPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::UPDATE_BLOCK_PACKET] = UpdateBlockPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::UPDATE_TRADE_PACKET] = UpdateTradePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::USE_ITEM_PACKET] = UseItemPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::BLOCK_PICK_REQUEST_PACKET] = BlockPickRequestPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::COMMAND_BLOCK_UPDATE_PACKET] = CommandBlockUpdatePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::PLAY_SOUND_PACKET] = PlaySoundPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::SET_TITLE_PACKET] = SetTitlePacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::STOP_SOUND_PACKET] = StopSoundPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::MOB_EFFECT_PACKET] = MobEffectPacket::class;
		$this->packetPool[$protocolVersion][$protocolInfo::UPDATE_ATTRIBUTES_PACKET] = UpdateAttributesPacket::class;
		//$this->packetPool[$protocolVersion][$protocolInfo::EVENT_PACKET] = EventPacket::class;
		//$this->packetPool[$protocolVersion][$protocolInfo::GAME_RULES_CHANGED_PACKET] = GameRulesChangedPacket::class;
	}

	private const P82_ATTRIBUTE_NAME_MAP = [
		"minecraft:absorption" => "generic.absorption",
		"minecraft:player.saturation" => "player.saturation",
		"minecraft:player.exhaustion" => "player.exhaustion",
		"minecraft:knockback_resistance" => "generic.knockbackResistance",
		"minecraft:health" => "generic.health",
		"minecraft:movement" => "generic.movementSpeed",
		"minecraft:follow_range" => "generic.followRange",
		"minecraft:player.hunger" => "player.hunger",
		"minecraft:attack_damage" => "generic.attackDamage",
		"minecraft:player.level" => "player.level",
		"minecraft:player.experience" => "player.experience",
	];

	public static function convertAttributeNameTo(string $name, int $protocol) : string{
		if($protocol < 90 and isset(self::P82_ATTRIBUTE_NAME_MAP[$name])){
			return self::P82_ATTRIBUTE_NAME_MAP[$name];
		}
		return $name;
	}

	public static function convertInventoryTypeTo(int $type, int $protocol) : string{
		if($protocol < 41){
			switch($type){
				case InventoryNetworkIds::ENCHANTMENT:
					$type = 4;
					break;
				case InventoryNetworkIds::BREWING_STAND:
					$type = 5;
					break;
				case InventoryNetworkIds::ANVIL:
					$type = 6;
					break;
			}
		}
		return $type;
	}

	private const P82_PARTICLE_ID_MAP = [
		Particle::TYPE_BUBBLE => 1,
		Particle::TYPE_CRITICAL => 2,
		Particle::TYPE_BLOCK_FORCE_FIELD => 0,
		Particle::TYPE_SMOKE => 3,
		Particle::TYPE_EXPLODE => 4,
		Particle::TYPE_EVAPORATION => 0,
		Particle::TYPE_FLAME => 6,
		Particle::TYPE_LAVA => 7,
		Particle::TYPE_LARGE_SMOKE => 8,
		Particle::TYPE_REDSTONE => 9,
		Particle::TYPE_RISING_RED_DUST => 0,
		Particle::TYPE_ITEM_BREAK => 10,
		Particle::TYPE_SNOWBALL_POOF => 11,
		Particle::TYPE_HUGE_EXPLODE => 13,
		Particle::TYPE_HUGE_EXPLODE_SEED => 12,
		Particle::TYPE_MOB_FLAME => 14,
		Particle::TYPE_HEART => 15,
		Particle::TYPE_TERRAIN => 16,
		Particle::TYPE_SUSPENDED_TOWN => 17,
		Particle::TYPE_TOWN_AURA => 17,
		Particle::TYPE_PORTAL => 18,
		Particle::TYPE_SPLASH => 19,
		Particle::TYPE_WATER_SPLASH => 19,
		Particle::TYPE_WATER_WAKE => 20,
		Particle::TYPE_DRIP_WATER => 21,
		Particle::TYPE_DRIP_LAVA => 22,
		Particle::TYPE_FALLING_DUST => 23,
		Particle::TYPE_DUST => 23,
		Particle::TYPE_MOB_SPELL => 24,
		Particle::TYPE_MOB_SPELL_AMBIENT => 25,
		Particle::TYPE_MOB_SPELL_INSTANTANEOUS => 26,
		Particle::TYPE_INK => 27,
		Particle::TYPE_SLIME => 28,
		Particle::TYPE_RAIN_SPLASH => 29,
		Particle::TYPE_VILLAGER_ANGRY => 30,
		Particle::TYPE_VILLAGER_HAPPY => 31,
		Particle::TYPE_ENCHANTMENT_TABLE => 32,
		Particle::TYPE_TRACKING_EMITTER => 0,
		Particle::TYPE_NOTE => 0,
		Particle::TYPE_WITCH_SPELL => 0,
		Particle::TYPE_CARROT => 0,
		Particle::TYPE_END_ROD => 0,
		Particle::TYPE_DRAGONS_BREATH => 0,
	];

	public static function convertParticleIdTo(int $particleId, int $protocol) : int {
		if($protocol > 84) return $particleId;
		return self::P82_PARTICLE_ID_MAP[$particleId] ?? 0;
	}

	public static function convertMetadataTo(array $metadata, int $protocol) : array {
		if($protocol < 90){
			$targetMetadata = [];
			foreach($metadata as $key => $entry){
				[$type, $value] = $entry;
				switch($key){
					case Entity::DATA_FLAGS:
						$flagsLong = (int) $value;
						$flags = 0;
						if($flagsLong & (1 << Entity::DATA_FLAG_ONFIRE))   $flags |= 1 << 0;
						if($flagsLong & (1 << Entity::DATA_FLAG_SNEAKING)) $flags |= 1 << 1;
						if($flagsLong & (1 << Entity::DATA_FLAG_RIDING))   $flags |= 1 << 2;
						if($flagsLong & (1 << Entity::DATA_FLAG_SPRINTING))$flags |= 1 << 3;
						if($flagsLong & (1 << Entity::DATA_FLAG_ACTION))   $flags |= 1 << 4;
						if($flagsLong & (1 << Entity::DATA_FLAG_INVISIBLE))$flags |= 1 << 5;
						$targetMetadata[0] = [Entity::DATA_TYPE_BYTE, $flags];
						$targetMetadata[3] = [Entity::DATA_TYPE_BYTE,
							($flagsLong & (1 << Entity::DATA_FLAG_ALWAYS_SHOW_NAMETAG)) ||
							($flagsLong & (1 << Entity::DATA_FLAG_CAN_SHOW_NAMETAG)) ? 1 : 0];
						$targetMetadata[4] = [Entity::DATA_TYPE_BYTE, ($flagsLong >> Entity::DATA_FLAG_SILENT) & 1];
						$targetMetadata[14] = [Entity::DATA_TYPE_BYTE, ($flagsLong & (1 << Entity::DATA_FLAG_BABY)) ? 1 : 0];
						$targetMetadata[15] = [Entity::DATA_TYPE_BYTE, ($flagsLong >> Entity::DATA_FLAG_NO_AI) & 1];
						$targetMetadata[19] = [Entity::DATA_TYPE_BYTE, ($flagsLong & (1 << Entity::DATA_FLAG_POWERED)) ? 1 : 0];
						break;

					case Entity::DATA_AIR:
						$targetMetadata[1] = [$type, $value];
						break;

					case Entity::DATA_NAMETAG:
						$targetMetadata[2] = [$type, $value];
						break;

					case Entity::DATA_POTION_COLOR:
						$targetMetadata[7] = [$type, $value & 0x00ffffff];
						break;

					case Entity::DATA_POTION_AMBIENT:
						$targetMetadata[8] = [$type, $value];
						break;

					case Entity::DATA_PLAYER_FLAGS:
						$targetMetadata[16] = [$type, $value];
						break;

					case Entity::DATA_SWELL_DIRECTION:
						$targetMetadata[16] = [$type, $value];
						break;

					case Entity::DATA_PLAYER_BED_POSITION:
						$targetMetadata[17] = [$type, $value];
						break;

					case Entity::DATA_SWELL:
						$targetMetadata[17] = [$type, $value];
						break;

					case Entity::DATA_HURT_TIME:
						$targetMetadata[17] = [$type, $value];
						break;

					case Entity::DATA_HURT_DIRECTION:
						$targetMetadata[18] = [$type, $value];
						break;

					case Entity::DATA_HEALTH:
						$targetMetadata[19] = [Entity::DATA_TYPE_FLOAT, $value];
						break;

					case Entity::DATA_LEAD_HOLDER_EID:
						$targetMetadata[23] = [$type, $value];
						$targetMetadata[24] = [0, 0];
						break;

					case Entity::DATA_OWNER_EID:
						$targetMetadata[23] = [$type, $value];
						break;

					case Entity::DATA_TARGET_EID:
						$targetMetadata[24] = [$type, $value];
						break;

					case Entity::DATA_BLOCK_INFO:
						$targetMetadata[$key] = [$type, $value];
						break;

					case Entity::DATA_POTION_ID:
						$targetMetadata[$key] = [$type, $value];
						break;

					case Entity::DATA_ENDERMAN_HELD_ITEM_ID:
						$targetMetadata[48] = [$type, $value];
						break;

					case Entity::DATA_ENDERMAN_HELD_ITEM_DAMAGE:
						$targetMetadata[49] = [$type, $value];
						break;
				}
			}
			return $targetMetadata;
		}elseif($protocol < 92){
			$targetMetadata = [];
			foreach($metadata as $key => $entry){
				[$type, $value] = $entry;
				switch($key){
					case Entity::DATA_BOUNDING_BOX_WIDTH:
						$targetMetadata[53] = [$type, $value];
						break;

					case Entity::DATA_BOUNDING_BOX_HEIGHT:
						$targetMetadata[54] = [$type, $value];
						break;

					case Entity::DATA_FUSE_LENGTH:
						$targetMetadata[55] = [$type, $value];
						break;

					case Entity::DATA_POTION_COLOR:
						$targetMetadata[$key] = [$type, $value & 0x00ffffff];
						break;

					default:
						$targetMetadata[$key] = [$type, $value];
						break;
				}
			}
			return $targetMetadata;
		}elseif($protocol < 110){
			return $metadata;
		}else{
			$targetMetadata = [];
			foreach($metadata as $key => $entry){
				[$type, $value] = $entry;
				switch($key){
					case Entity::DATA_FLAGS:
						$flagsLong = (int) $value;
						$flags = 0;

						if($flagsLong & (1 << Entity::DATA_FLAG_ONFIRE)) $flags |= 1 << 0;
						if($flagsLong & (1 << Entity::DATA_FLAG_SNEAKING)) $flags |= 1 << 1;
						if($flagsLong & (1 << Entity::DATA_FLAG_RIDING)) $flags |= 1 << 2;
						if($flagsLong & (1 << Entity::DATA_FLAG_SPRINTING)) $flags |= 1 << 3;
						if($flagsLong & (1 << Entity::DATA_FLAG_ACTION)) $flags |= 1 << 4;
						if($flagsLong & (1 << Entity::DATA_FLAG_INVISIBLE)) $flags |= 1 << 5;
						if($flagsLong & (1 << Entity::DATA_FLAG_TEMPTED)) $flags |= 1 << 6;
						if($flagsLong & (1 << Entity::DATA_FLAG_INLOVE)) $flags |= 1 << 7;
						if($flagsLong & (1 << Entity::DATA_FLAG_SADDLED)) $flags |= 1 << 8;
						if($flagsLong & (1 << Entity::DATA_FLAG_POWERED)) $flags |= 1 << 9;
						if($flagsLong & (1 << Entity::DATA_FLAG_IGNITED)) $flags |= 1 << 10;
						if($flagsLong & (1 << Entity::DATA_FLAG_BABY)) $flags |= 1 << 11;
						if($flagsLong & (1 << Entity::DATA_FLAG_CONVERTING)) $flags |= 1 << 12;
						if($flagsLong & (1 << Entity::DATA_FLAG_CRITICAL)) $flags |= 1 << 13;
						if($flagsLong & (1 << Entity::DATA_FLAG_CAN_SHOW_NAMETAG)) $flags |= 1 << 14;
						if($flagsLong & (1 << Entity::DATA_FLAG_ALWAYS_SHOW_NAMETAG)) $flags |= 1 << 15;
						if($flagsLong & (1 << Entity::DATA_FLAG_IMMOBILE)) $flags |= 1 << 16;
						if($flagsLong & (1 << Entity::DATA_FLAG_SILENT)) $flags |= 1 << 17;
						if($flagsLong & (1 << Entity::DATA_FLAG_WALLCLIMBING)) $flags |= 1 << 18;
						if($flagsLong & (1 << Entity::DATA_FLAG_RESTING)) $flags |= 1 << 22;
						if($flagsLong & (1 << Entity::DATA_FLAG_SITTING)) $flags |= 1 << 23;
						if($flagsLong & (1 << Entity::DATA_FLAG_ANGRY)) $flags |= 1 << 24;
						if($flagsLong & (1 << Entity::DATA_FLAG_INTERESTED)) $flags |= 1 << 25;
						if($flagsLong & (1 << Entity::DATA_FLAG_CHARGED)) $flags |= 1 << 26;
						if($flagsLong & (1 << Entity::DATA_FLAG_TAMED)) $flags |= 1 << 27;
						if($flagsLong & (1 << Entity::DATA_FLAG_LEASHED)) $flags |= 1 << 28;
						if($flagsLong & (1 << Entity::DATA_FLAG_SHEARED)) $flags |= 1 << 29;
						if($flagsLong & (1 << Entity::DATA_FLAG_GLIDING)) $flags |= 1 << 30;
						if($flagsLong & (1 << Entity::DATA_FLAG_ELDER)) $flags |= 1 << 31;
						if($flagsLong & (1 << Entity::DATA_FLAG_MOVING)) $flags |= 1 << 32;
						if($flagsLong & (1 << Entity::DATA_FLAG_BREATHING)) $flags |= 1 << 33;
						if($flagsLong & (1 << Entity::DATA_FLAG_CHESTED)) $flags |= 1 << 34;
						if($flagsLong & (1 << Entity::DATA_FLAG_STACKABLE)) $flags |= 1 << 35;
						if($flagsLong & (1 << Entity::DATA_FLAG_IDLING)) $flags |= 1 << 39;

						$targetMetadata[$key] = [Entity::DATA_TYPE_LONG, $flags];
						break;

					case Entity::DATA_URL_TAG:
						$targetMetadata[42] = [$type, $value];
						break;

					case Entity::DATA_MAX_AIR:
						$targetMetadata[43] = [$type, $value];
						break;

					case Entity::DATA_MARK_VARIANT:
						$targetMetadata[44] = [$type, $value];
						break;

					case Entity::DATA_BLOCK_INFO:
						$targetMetadata[Entity::DATA_VARIANT] = [$type, $value];
						break;

					default:
						$targetMetadata[$key] = [$type, $value];
						break;
				}
			}

			return $targetMetadata;
		}
	}

	public static function convertNbtNetworkTo(string $networkNbt, int $protocol) : string{
		if($protocol > 84) return $networkNbt;
		if(empty($networkNbt)){
			return '';
		}
		$nbt = new NBT(NBT::LITTLE_ENDIAN);
		$nbt->read($networkNbt, true, true); // doMultiple=true, network=true
		return $nbt->write(false); // network=false
	}

	private static $GAUSSIAN_KERNEL = null;
	private const SMOOTH_SIZE = 2;

	private static function generateKernel(){
		if(self::$GAUSSIAN_KERNEL !== null){
			return;
		}

		self::$GAUSSIAN_KERNEL = [];

		$bellSize = 1 / self::SMOOTH_SIZE;
		$bellHeight = 2 * self::SMOOTH_SIZE;

		for($sx = -self::SMOOTH_SIZE; $sx <= self::SMOOTH_SIZE; ++$sx){
			self::$GAUSSIAN_KERNEL[$sx + self::SMOOTH_SIZE] = [];

			for($sz = -self::SMOOTH_SIZE; $sz <= self::SMOOTH_SIZE; ++$sz){
				$bx = $bellSize * $sx;
				$bz = $bellSize * $sz;
				self::$GAUSSIAN_KERNEL[$sx + self::SMOOTH_SIZE][$sz + self::SMOOTH_SIZE] =
					$bellHeight * exp(-($bx * $bx + $bz * $bz) / 2);
			}
		}
	}

	public static function convertChunkTo(string $binary, int $protocol) : string {
		if($protocol > 92) return $binary;
		self::generateKernel();

		$offset = 0;
		$subChunkCount = ord($binary[$offset++]);

		$subChunks = [];
		for($y = 0; $y < $subChunkCount; ++$y){
			$version = ord($binary[$offset++]);
			$ids = substr($binary, $offset, 4096);
			$offset += 4096;
			$data = substr($binary, $offset, 2048);
			$offset += 2048;
			$skyLight = substr($binary, $offset, 2048);
			$offset += 2048;
			$blockLight = substr($binary, $offset, 2048);
			$offset += 2048;
			$subChunks[$y] = [
				'ids' => $ids,
				'data' => $data,
				'skyLight' => $skyLight,
				'blockLight' => $blockLight,
			];
		}

		$fullIds = '';
		$fullData = '';
		$fullSkyLight = '';
		$fullBlockLight = '';

		for($x = 0; $x < 16; ++$x){
			for($z = 0; $z < 16; ++$z){
				for($y = 0; $y < 8; ++$y){
					if(isset($subChunks[$y])){
						$sub = $subChunks[$y];
						$fullIds .= substr($sub['ids'], ($x << 8) | ($z << 4), 16);
						$fullData .= substr($sub['data'], ($x << 7) | ($z << 3), 8);
						$fullSkyLight .= substr($sub['skyLight'], ($x << 7) | ($z << 3), 8);
						$fullBlockLight .= substr($sub['blockLight'], ($x << 7) | ($z << 3), 8);
					}else{
						$fullIds .= str_repeat("\x00", 16);
						$fullData .= str_repeat("\x00", 8);
						$fullSkyLight .= str_repeat("\xff", 8);
						$fullBlockLight .= str_repeat("\x00", 8);
					}
				}
			}
		}

		$heightMapStr = '';
		for($i = 0; $i < 256; ++$i){
			$val = unpack('v', substr($binary, $offset, 2))[1];
			$offset += 2;
			if($val > 127) $val = 127;
			$heightMapStr .= chr($val);
		}

		$biomeIds = substr($binary, $offset, 256);
		$offset += 256;

		$biomes = [];
		for($i = 0; $i < 256; ++$i){
			$x = $i & 0x0f;
			$z = $i >> 4;
			$biomes[$x][$z] = Biome::getBiome(ord($biomeIds[$i]));
		}

		$biomeColorsStr = '';
		for($i = 0; $i < 256; ++$i){
			$x = $i & 0x0f;
			$z = $i >> 4;

			$colorR = 0.0;
			$colorG = 0.0;
			$colorB = 0.0;
			$weightSum = 0.0;

			for($sx = -self::SMOOTH_SIZE; $sx <= self::SMOOTH_SIZE; ++$sx){
				for($sz = -self::SMOOTH_SIZE; $sz <= self::SMOOTH_SIZE; ++$sz){
					$nx = $x + $sx;
					$nz = $z + $sz;
					if($nx < 0) $nx = 0;
					if($nx > 15) $nx = 15;
					if($nz < 0) $nz = 0;
					if($nz > 15) $nz = 15;

					$weight = self::$GAUSSIAN_KERNEL[$sx + self::SMOOTH_SIZE][$sz + self::SMOOTH_SIZE];

					$biome = $biomes[$nx][$nz];
					$bColor = Biome::generateBiomeColor($biome->getTemperature(), $biome->getRainfall());

					$r = ($bColor >> 16) & 0xFF;
					$g = ($bColor >> 8) & 0xFF;
					$b = $bColor & 0xFF;

					$colorR += ($r * $r) * $weight;
					$colorG += ($g * $g) * $weight;
					$colorB += ($b * $b) * $weight;
					$weightSum += $weight;
				}
			}

			$finalR = (int) sqrt($colorR / $weightSum);
			$finalG = (int) sqrt($colorG / $weightSum);
			$finalB = (int) sqrt($colorB / $weightSum);

			if($protocol > 20){
				$finalColor = (0xFF << 24) | ($finalR << 16) | ($finalG << 8) | $finalB;
			}else{
				$finalColor = (0x00 << 24) | ($finalR << 16) | ($finalG << 8) | $finalB;
			}
			$biomeColorsStr .= pack('N', $finalColor);
		}

		$borderBlockCount = ord($binary[$offset++]);

		$stream = new BinaryStream(substr($binary, $offset));
		$extraCount = $stream->getVarInt();

		$extraData = Binary::writeInt($extraCount);
		for($i = 0; $i < $extraCount; ++$i){
			$key = $stream->getVarInt();
			$value = $stream->getLShort();
			$extraData .= Binary::writeInt($key);
			$extraData .= Binary::writeShort($value);
		}

		$tilesData = self::convertNbtNetworkTo($stream->get(true), $protocol);

		if($protocol < 21) $heightMapStr = '';
		if($protocol > 20) $biomeIds = '';
		if($protocol < 28) $extraData = '';

		return $fullIds .
			   $fullData .
			   $fullSkyLight .
			   $fullBlockLight .
			   $heightMapStr .
			   $biomeIds .
			   $biomeColorsStr .
			   $extraData .
			   $tilesData;
	}
}
