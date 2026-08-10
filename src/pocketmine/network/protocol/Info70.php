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

interface Info70{

	/**
	 * Actual Minecraft: PE protocol version
	 */
	public const CURRENT_PROTOCOL = 70;
	public const ACCEPTED_PROTOCOLS = [28, 29, 30, 31, 32, 33, 34, 37, 38, 39, 41, 42, 43, 44, 45, 46, 60, 70];

	public const LOGIN_PACKET = 0x8f;
	public const PLAY_STATUS_PACKET = 0x90;
	public const SERVER_TO_CLIENT_HANDSHAKE_PACKET = 0xff;
	public const CLIENT_TO_SERVER_HANDSHAKE_PACKET = 0xff;
	public const DISCONNECT_PACKET = 0x91;
	public const BATCH_PACKET = 0x92;
	public const RESOURCE_PACKS_INFO_PACKET = 0xff;
	public const RESOURCE_PACK_STACK_PACKET = 0xff;
	public const RESOURCE_PACK_CLIENT_RESPONSE_PACKET = 0xff;
	public const TEXT_PACKET = 0x93;
	public const SET_TIME_PACKET = 0x94;
	public const START_GAME_PACKET = 0x95;
	public const ADD_PLAYER_PACKET = 0x96;
	public const REMOVE_PLAYER_PACKET = 0xff;
	public const ADD_ENTITY_PACKET = 0x98;
	public const REMOVE_ENTITY_PACKET = 0x99;
	public const ADD_ITEM_ENTITY_PACKET = 0x9a;
	public const ADD_HANGING_ENTITY_PACKET = 0xff;
	public const TAKE_ITEM_ENTITY_PACKET = 0x9b;
	public const MOVE_ENTITY_PACKET = 0x9c;
	public const MOVE_PLAYER_PACKET = 0x9d;
	public const RIDER_JUMP_PACKET = 0xff;
	public const REMOVE_BLOCK_PACKET = 0x9e;
	public const UPDATE_BLOCK_PACKET = 0x9f;
	public const ADD_PAINTING_PACKET = 0xa0;
	public const EXPLODE_PACKET = 0xa1;
	public const LEVEL_SOUND_EVENT_PACKET = 0xff;
	public const LEVEL_EVENT_PACKET = 0xa2;
	public const BLOCK_EVENT_PACKET = 0xa3;
	public const ENTITY_EVENT_PACKET = 0xa4;
	public const MOB_EFFECT_PACKET = 0xa5;
	public const UPDATE_ATTRIBUTES_PACKET = 0xa6;
	public const MOB_EQUIPMENT_PACKET = 0xa7;
	public const MOB_ARMOR_EQUIPMENT_PACKET = 0xa8;
	public const INTERACT_PACKET = 0xa9;
	public const BLOCK_PICK_REQUEST_PACKET = 0xff;
	public const USE_ITEM_PACKET = 0xaa;
	public const PLAYER_ACTION_PACKET = 0xab;
	public const PLAYER_FALL_PACKET = 0xff;
	public const HURT_ARMOR_PACKET = 0xac;
	public const SET_ENTITY_DATA_PACKET = 0xad;
	public const SET_ENTITY_MOTION_PACKET = 0xae;
	public const SET_ENTITY_LINK_PACKET = 0xaf;
	public const SET_HEALTH_PACKET = 0xb0;
	public const SET_SPAWN_POSITION_PACKET = 0xb1;
	public const ANIMATE_PACKET = 0xb2;
	public const RESPAWN_PACKET = 0xb3;
	public const DROP_ITEM_PACKET = 0xb4;
	public const INVENTORY_ACTION_PACKET = 0xff;
	public const CONTAINER_OPEN_PACKET = 0xb5;
	public const CONTAINER_CLOSE_PACKET = 0xb6;
	public const CONTAINER_SET_SLOT_PACKET = 0xb7;
	public const CONTAINER_SET_DATA_PACKET = 0xb8;
	public const CONTAINER_SET_CONTENT_PACKET = 0xb9;
	public const CRAFTING_DATA_PACKET = 0xba;
	public const CRAFTING_EVENT_PACKET = 0xbb;
	public const ADVENTURE_SETTINGS_PACKET = 0xbc;
	public const BLOCK_ENTITY_DATA_PACKET = 0xbd;
	public const PLAYER_INPUT_PACKET = 0xbe;
	public const FULL_CHUNK_DATA_PACKET = 0xbf;
	public const SET_COMMANDS_ENABLED_PACKET = 0xff;
	public const SET_DIFFICULTY_PACKET = 0xc0;
	public const CHANGE_DIMENSION_PACKET = 0xc1;
	public const SET_PLAYER_GAME_TYPE_PACKET = 0xc2;
	public const PLAYER_LIST_PACKET = 0xc3;
	public const EVENT_PACKET = 0xff;
	public const SPAWN_EXPERIENCE_ORB_PACKET = 0xff;
	public const CLIENTBOUND_MAP_ITEM_DATA_PACKET = 0xff;
	public const MAP_INFO_REQUEST_PACKET = 0xff;
	public const REQUEST_CHUNK_RADIUS_PACKET = 0xc8;
	public const CHUNK_RADIUS_UPDATED_PACKET = 0xc9;
	public const ITEM_FRAME_DROP_ITEM_PACKET = 0xca;
	public const REPLACE_ITEM_IN_SLOT_PACKET = 0xff;
	public const GAME_RULES_CHANGED_PACKET = 0xff;
	public const CAMERA_PACKET = 0xff;
	public const ADD_ITEM_PACKET = 0xff;
	public const BOSS_EVENT_PACKET = 0xff;
	public const SHOW_CREDITS_PACKET = 0xff;
	public const AVAILABLE_COMMANDS_PACKET = 0xff;
	public const COMMAND_STEP_PACKET = 0xff;
	public const COMMAND_BLOCK_UPDATE_PACKET = 0xff;
	public const UPDATE_TRADE_PACKET = 0xff;
	public const RESOURCE_PACK_DATA_INFO_PACKET = 0xff;
	public const RESOURCE_PACK_CHUNK_DATA_PACKET = 0xff;
	public const RESOURCE_PACK_CHUNK_REQUEST_PACKET = 0xff;
	public const TRANSFER_PACKET = 0x1b;
	public const PLAY_SOUND_PACKET = 0xff;
	public const STOP_SOUND_PACKET = 0xff;
	public const SET_TITLE_PACKET = 0xff;

}
