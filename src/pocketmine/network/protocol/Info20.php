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

interface Info20{

	/**
	 * Actual Minecraft: PE protocol version
	 */
	const CURRENT_PROTOCOL = 20;
	const ACCEPTED_PROTOCOLS = [15, 16, 17, 18, 19, 20];

	const LOGIN_PACKET = 0x82;
	const PLAY_STATUS_PACKET = 0x83;
	const TEXT_PACKET = 0x85;
	const SET_TIME_PACKET = 0x86;
	const START_GAME_PACKET = 0x87;
	const ADD_MOB_PACKET = 0x88;
	const ADD_PLAYER_PACKET = 0x89;
	const REMOVE_PLAYER_PACKET = 0x8a;
	const ADD_ENTITY_PACKET = 0x8c;
	const REMOVE_ENTITY_PACKET = 0x8d;
	const ADD_ITEM_ENTITY_PACKET = 0x8e;
	const TAKE_ITEM_ENTITY_PACKET = 0x8f;
	const MOVE_ENTITY_PACKET = 0x90;
	const ROTATE_HEAD_PACKET = 0x94;
	const MOVE_PLAYER_PACKET = 0x95;
	const PLACE_BLOCK_PACKET = 0x96;
	const REMOVE_BLOCK_PACKET = 0x97;
	const UPDATE_BLOCK_PACKET = 0x98;
	const ADD_PAINTING_PACKET = 0x99;
	const EXPLODE_PACKET = 0x9a;
	const LEVEL_EVENT_PACKET = 0x9b;
	const BLOCK_EVENT_PACKET = 0x9c;
	const ENTITY_EVENT_PACKET = 0x9d;
	const MOB_EQUIPMENT_PACKET = 0xa0;
	const MOB_ARMOR_EQUIPMENT_PACKET = 0xa1;
	const INTERACT_PACKET = 0xa2;
	const USE_ITEM_PACKET = 0xa3;
	const PLAYER_ACTION_PACKET = 0xa4;
	const HURT_ARMOR_PACKET = 0xa6;
	const SET_ENTITY_DATA_PACKET = 0xa7;
	const SET_ENTITY_MOTION_PACKET = 0xa8;
	const SET_ENTITY_LINK_PACKET = 0xa9;
	const SET_HEALTH_PACKET = 0xaa;
	const SET_SPAWN_POSITION_PACKET = 0xab;
	const ANIMATE_PACKET = 0xac;
	const RESPAWN_PACKET = 0xad;
	const SEND_INVENTORY_PACKET = 0xae;
	const DROP_ITEM_PACKET = 0xaf;
	const CONTAINER_OPEN_PACKET = 0xb0;
	const CONTAINER_CLOSE_PACKET = 0xb1;
	const CONTAINER_SET_SLOT_PACKET = 0xb2;
	const CONTAINER_SET_DATA_PACKET = 0xb3;
	const CONTAINER_SET_CONTENT_PACKET = 0xb4;
	const CONTAINER_ACK_PACKET = 0xb5;
	const CHAT_PACKET = 0xb6;
	const ADVENTURE_SETTINGS_PACKET = 0xb7;
	const BLOCK_ENTITY_DATA_PACKET = 0xb8;
	const PLAYER_INPUT_PACKET = 0xb9;
	const FULL_CHUNK_DATA_PACKET = 0xba;
	const UNLOAD_CHUNK_PACKET = 0xbb;
	const SET_DIFFICULTY_PACKET = 0xbc;
	const SERVER_TO_CLIENT_HANDSHAKE_PACKET = 0xff;
	const CLIENT_TO_SERVER_HANDSHAKE_PACKET = 0xff;
	const DISCONNECT_PACKET = 0xff;
	const BATCH_PACKET = 0xff;
	const RESOURCE_PACKS_INFO_PACKET = 0xff;
	const RESOURCE_PACK_STACK_PACKET = 0xff;
	const RESOURCE_PACK_CLIENT_RESPONSE_PACKET = 0xff;
	const ADD_HANGING_ENTITY_PACKET = 0xff;
	const RIDER_JUMP_PACKET = 0xff;
	const LEVEL_SOUND_EVENT_PACKET = 0xff;
	const MOB_EFFECT_PACKET = 0xff;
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
	const TRANSFER_PACKET = 0xff;
	const PLAY_SOUND_PACKET = 0xff;
	const STOP_SOUND_PACKET = 0xff;
	const SET_TITLE_PACKET = 0xff;

}
