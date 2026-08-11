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

interface Info82{

	/**
	 * Actual Minecraft: PE protocol version
	 */
	const CURRENT_PROTOCOL = 82;
	const ACCEPTED_PROTOCOLS = [81, 82, 83, 84];

	const LOGIN_PACKET = 0x01;
	const PLAY_STATUS_PACKET = 0x02;
	const SERVER_TO_CLIENT_HANDSHAKE_PACKET = 0x03;
	const CLIENT_TO_SERVER_HANDSHAKE_PACKET = 0x04;
	const DISCONNECT_PACKET = 0x05;
	const BATCH_PACKET = 0x06;
	const RESOURCE_PACKS_INFO_PACKET = 0xff;
	const RESOURCE_PACK_STACK_PACKET = 0xff;
	const RESOURCE_PACK_CLIENT_RESPONSE_PACKET = 0xff;
	const TEXT_PACKET = 0x07;
	const SET_TIME_PACKET = 0x08;
	const START_GAME_PACKET = 0x09;
	const ADD_PLAYER_PACKET = 0x0a;
	const ADD_ENTITY_PACKET = 0x0b;
	const REMOVE_ENTITY_PACKET = 0x0c;
	const ADD_ITEM_ENTITY_PACKET = 0x0d;
	const ADD_HANGING_ENTITY_PACKET = 0xff;
	const TAKE_ITEM_ENTITY_PACKET = 0x0e;
	const MOVE_ENTITY_PACKET = 0x0f;
	const MOVE_PLAYER_PACKET = 0x10;
	const RIDER_JUMP_PACKET = 0x11;
	const REMOVE_BLOCK_PACKET = 0x12;
	const UPDATE_BLOCK_PACKET = 0x13;
	const ADD_PAINTING_PACKET = 0x14;
	const EXPLODE_PACKET = 0x15;
	const LEVEL_SOUND_EVENT_PACKET = 0xff;
	const LEVEL_EVENT_PACKET = 0x16;
	const BLOCK_EVENT_PACKET = 0x17;
	const ENTITY_EVENT_PACKET = 0x18;
	const MOB_EFFECT_PACKET = 0x19;
	const UPDATE_ATTRIBUTES_PACKET = 0x1a;
	const MOB_EQUIPMENT_PACKET = 0x1b;
	const MOB_ARMOR_EQUIPMENT_PACKET = 0x1c;
	const INTERACT_PACKET = 0x1e;
	const BLOCK_PICK_REQUEST_PACKET = 0xff;
	const USE_ITEM_PACKET = 0x1f;
	const PLAYER_ACTION_PACKET = 0x20;
	const PLAYER_FALL_PACKET = 0xff;
	const HURT_ARMOR_PACKET = 0x21;
	const SET_ENTITY_DATA_PACKET = 0x22;
	const SET_ENTITY_MOTION_PACKET = 0x23;
	const SET_ENTITY_LINK_PACKET = 0x24;
	const SET_HEALTH_PACKET = 0x25;
	const SET_SPAWN_POSITION_PACKET = 0x26;
	const ANIMATE_PACKET = 0x27;
	const RESPAWN_PACKET = 0x28;
	const DROP_ITEM_PACKET = 0x29;
	const INVENTORY_ACTION_PACKET = 0xff;
	const CONTAINER_OPEN_PACKET = 0x2a;
	const CONTAINER_CLOSE_PACKET = 0x2b;
	const CONTAINER_SET_SLOT_PACKET = 0x2c;
	const CONTAINER_SET_DATA_PACKET = 0x2d;
	const CONTAINER_SET_CONTENT_PACKET = 0x2e;
	const CRAFTING_DATA_PACKET = 0x2f;
	const CRAFTING_EVENT_PACKET = 0x30;
	const ADVENTURE_SETTINGS_PACKET = 0x31;
	const BLOCK_ENTITY_DATA_PACKET = 0x32;
	const PLAYER_INPUT_PACKET = 0x33;
	const FULL_CHUNK_DATA_PACKET = 0x34;
	const SET_COMMANDS_ENABLED_PACKET = 0xff;
	const SET_DIFFICULTY_PACKET = 0x35;
	const CHANGE_DIMENSION_PACKET = 0x36;
	const SET_PLAYER_GAME_TYPE_PACKET = 0x37;
	const PLAYER_LIST_PACKET = 0x38;
	const EVENT_PACKET = 0x39;
	const SPAWN_EXPERIENCE_ORB_PACKET = 0x3a;
	const CLIENTBOUND_MAP_ITEM_DATA_PACKET = 0x3b;
	const MAP_INFO_REQUEST_PACKET = 0x3c;
	const REQUEST_CHUNK_RADIUS_PACKET = 0x3d;
	const CHUNK_RADIUS_UPDATED_PACKET = 0x3e;
	const ITEM_FRAME_DROP_ITEM_PACKET = 0x3f;
	const REPLACE_ITEM_IN_SLOT_PACKET = 0x40;
	const GAME_RULES_CHANGED_PACKET = 0xff;
	const CAMERA_PACKET = 0xff;
	const ADD_ITEM_PACKET = 0x41;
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
