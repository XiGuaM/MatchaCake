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

interface Info27{

	/**
	 * Actual Minecraft: PE protocol version
	 */
	const CURRENT_PROTOCOL = 27;
	const ACCEPTED_PROTOCOLS = [21, 22, 23, 24, 25, 26, 27];

	const LOGIN_PACKET = 0x82;
	const PLAY_STATUS_PACKET = 0x83;
	const DISCONNECT_PACKET = 0x84;
	const TEXT_PACKET = 0x85;
	const SET_TIME_PACKET = 0x86;
	const START_GAME_PACKET = 0x87;
	const ADD_PLAYER_PACKET = 0x88;
	const REMOVE_PLAYER_PACKET = 0x89;
	const ADD_ENTITY_PACKET = 0x8a;
	const REMOVE_ENTITY_PACKET = 0x8b;
	const ADD_ITEM_ENTITY_PACKET = 0x8c;
	const TAKE_ITEM_ENTITY_PACKET = 0x8d;
	const MOVE_ENTITY_PACKET = 0x8e;
	const MOVE_PLAYER_PACKET = 0x8f;
	const REMOVE_BLOCK_PACKET = 0x90;
	const UPDATE_BLOCK_PACKET = 0x91;
	const ADD_PAINTING_PACKET = 0x92;
	const EXPLODE_PACKET = 0x93;
	const LEVEL_EVENT_PACKET = 0x94;
	const BLOCK_EVENT_PACKET = 0x95;
	const ENTITY_EVENT_PACKET = 0x96;
	const MOB_EFFECT_PACKET = 0x97;
	const MOB_EQUIPMENT_PACKET = 0x98;
	const MOB_ARMOR_EQUIPMENT_PACKET = 0x99;
	const INTERACT_PACKET = 0x9a;
	const USE_ITEM_PACKET = 0x9b;
	const PLAYER_ACTION_PACKET = 0x9c;
	const HURT_ARMOR_PACKET = 0x9d;
	const SET_ENTITY_DATA_PACKET = 0x9e;
	const SET_ENTITY_MOTION_PACKET = 0x9f;
	const SET_ENTITY_LINK_PACKET = 0xa0;
	const SET_HEALTH_PACKET = 0xa1;
	const SET_SPAWN_POSITION_PACKET = 0xa2;
	const ANIMATE_PACKET = 0xa3;
	const RESPAWN_PACKET = 0xa4;
	const DROP_ITEM_PACKET = 0xa5;
	const CONTAINER_OPEN_PACKET = 0xa6;
	const CONTAINER_CLOSE_PACKET = 0xa7;
	const CONTAINER_SET_SLOT_PACKET = 0xa8;
	const CONTAINER_SET_DATA_PACKET = 0xa9;
	const CONTAINER_SET_CONTENT_PACKET = 0xaa;
	//const CONTAINER_ACK_PACKET = 0xab;
	const ADVENTURE_SETTINGS_PACKET = 0xac;
	const BLOCK_ENTITY_DATA_PACKET = 0xad;
	const PLAYER_INPUT_PACKET = 0xae;
	const FULL_CHUNK_DATA_PACKET = 0xaf;
	const SET_DIFFICULTY_PACKET = 0xb0;
	const BATCH_PACKET = 0xb1;
	const SERVER_TO_CLIENT_HANDSHAKE_PACKET = 0xff;
	const CLIENT_TO_SERVER_HANDSHAKE_PACKET = 0xff;
	const RESOURCE_PACKS_INFO_PACKET = 0xff;
	const RESOURCE_PACK_STACK_PACKET = 0xff;
	const RESOURCE_PACK_CLIENT_RESPONSE_PACKET = 0xff;
	const ADD_HANGING_ENTITY_PACKET = 0xff;
	const RIDER_JUMP_PACKET = 0xff;
	const LEVEL_SOUND_EVENT_PACKET = 0xff;
	const UPDATE_ATTRIBUTES_PACKET = 0xff;
	const BLOCK_PICK_REQUEST_PACKET = 0xff;
	const PLAYER_FALL_PACKET = 0xff;
	const INVENTORY_ACTION_PACKET = 0xff;
	const CRAFTING_DATA_PACKET = 0xff;
	const CRAFTING_EVENT_PACKET = 0xff;
	const SET_COMMANDS_ENABLED_PACKET = 0xff;
	const CHANGE_DIMENSION_PACKET = 0xff;
	const SET_PLAYER_GAME_TYPE_PACKET = 0xff;
	const PLAYER_LIST_PACKET = 0xff;
	const EVENT_PACKET = 0xff;
	const SPAWN_EXPERIENCE_ORB_PACKET = 0xff;
	const CLIENTBOUND_MAP_ITEM_DATA_PACKET = 0xff;
	const MAP_INFO_REQUEST_PACKET = 0xff;
	const REQUEST_CHUNK_RADIUS_PACKET = 0xff;
	const CHUNK_RADIUS_UPDATED_PACKET = 0xff;
	const ITEM_FRAME_DROP_ITEM_PACKET = 0xff;
	const REPLACE_ITEM_IN_SLOT_PACKET = 0xff;
	const GAME_RULES_CHANGED_PACKET = 0xff;
	const CAMERA_PACKET = 0xff;
	const ADD_ITEM_PACKET = 0xff;
	const BOSS_EVENT_PACKET = 0xff;
	const SHOW_CREDITS_PACKET = 0xff;
	const AVAILABLE_COMMANDS_PACKET = 0xff;
	const COMMAND_STEP_PACKET = 0xff;
	const COMMAND_BLOCK_UPDATE_PACKET = 0xff;
	const UPDATE_TRADE_PACKET = 0xff;
	const RESOURCE_PACK_DATA_INFO_PACKET = 0xff;
	const RESOURCE_PACK_CHUNK_DATA_PACKET = 0xff;
	const RESOURCE_PACK_CHUNK_REQUEST_PACKET = 0xff;
	const TRANSFER_PACKET = 0x1b;
	const PLAY_SOUND_PACKET = 0xff;
	const STOP_SOUND_PACKET = 0xff;
	const SET_TITLE_PACKET = 0xff;

}
