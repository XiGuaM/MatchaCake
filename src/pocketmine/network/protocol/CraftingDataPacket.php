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

use pocketmine\inventory\FurnaceRecipe;
use pocketmine\inventory\ShapedRecipe;
use pocketmine\inventory\ShapelessRecipe;
use pocketmine\item\enchantment\EnchantmentList;
use pocketmine\utils\BinaryStream;

class CraftingDataPacket extends DataPacket{
	const NETWORK_ID = Info::CRAFTING_DATA_PACKET;

	const ENTRY_SHAPELESS = 0;
	const ENTRY_SHAPED = 1;
	const ENTRY_FURNACE = 2;
	const ENTRY_FURNACE_DATA = 3;
	const ENTRY_MULTI = 4;

	/** @var object[] */
	public $entries = [];
	public $cleanRecipes = false;

	public function clean(){
		$this->entries = [];
		return parent::clean();
	}

	public function decode($protocol){
		$this->protocol = $protocol;
		$entries = [];
		if($protocol > 84){
			$recipeCount = $this->getUnsignedVarInt();
			for($i = 0; $i < $recipeCount; ++$i){
				$entry = [];
				$entry["type"] = $recipeType = $this->getVarInt();

				switch($recipeType){
					case self::ENTRY_SHAPELESS:
						$ingredientCount = $this->getUnsignedVarInt();
						$entry["input"] = [];
						for($j = 0; $j < $ingredientCount; ++$j){
							$entry["input"][] = $this->getSlot();
						}
						$resultCount = $this->getUnsignedVarInt();
						$entry["output"] = [];
						for($k = 0; $k < $resultCount; ++$k){
							$entry["output"][] = $this->getSlot();
						}
						$entry["uuid"] = $this->getUUID()->toString();

						break;
					case self::ENTRY_SHAPED:
						$entry["width"] = $this->getVarInt();
						$entry["height"] = $this->getVarInt();
						$count = $entry["width"] * $entry["height"];
						$entry["input"] = [];
						for($j = 0; $j < $count; ++$j){
							$entry["input"][] = $this->getSlot();
						}
						$resultCount = $this->getUnsignedVarInt();
						$entry["output"] = [];
						for($k = 0; $k < $resultCount; ++$k){
							$entry["output"][] = $this->getSlot();
						}
						$entry["uuid"] = $this->getUUID()->toString();
						break;
					case self::ENTRY_FURNACE:
					case self::ENTRY_FURNACE_DATA:
						$entry["inputId"] = $this->getVarInt();
						if($recipeType === self::ENTRY_FURNACE_DATA){
							$entry["inputDamage"] = $this->getVarInt();
						}
						$entry["output"] = $this->getSlot();
						break;
					case self::ENTRY_MULTI:
						$entry["uuid"] = $this->getUUID()->toString();
						break;
					default:
						throw new \UnexpectedValueException("Unhandled recipe type $recipeType!");
				}
				$entries[] = $entry;
			}
			$this->getBool(); //cleanRecipes
		}else{
			$recipeCount = $this->getInt();
			for($i = 0; $i < $recipeCount; ++$i){
				$entry = [];
				$entry["type"] = $recipeType = $this->getInt();
				$this->getInt(); //skip length prefix in > 84

				switch($recipeType){
					case self::ENTRY_SHAPELESS:
						$ingredientCount = $this->getInt();
						$entry["input"] = [];
						for($j = 0; $j < $ingredientCount; ++$j){
							$entry["input"][] = $this->getSlot();
						}
						$resultCount = $this->getInt();
						$entry["output"] = [];
						for($k = 0; $k < $resultCount; ++$k){
							$entry["output"][] = $this->getSlot();
						}
						$entry["uuid"] = $this->getUUID()->toString();

						break;
					case self::ENTRY_SHAPED:
						$entry["width"] = $this->getInt();
						$entry["height"] = $this->getInt();
						$count = $entry["width"] * $entry["height"];
						$entry["input"] = [];
						for($j = 0; $j < $count; ++$j){
							$entry["input"][] = $this->getSlot();
						}
						$resultCount = $this->getInt();
						$entry["output"] = [];
						for($k = 0; $k < $resultCount; ++$k){
							$entry["output"][] = $this->getSlot();
						}
						$entry["uuid"] = $this->getUUID()->toString();
						break;
					case self::ENTRY_FURNACE:
					case self::ENTRY_FURNACE_DATA:
						$entry["inputId"] = $this->getInt();
						$entry["output"] = $this->getSlot();
						break;
					case self::ENTRY_MULTI:
						$entry["uuid"] = $this->getUUID()->toString();
						break;
					default:
						throw new \UnexpectedValueException("Unhandled recipe type $recipeType!");
				}
				$entries[] = $entry;
			}
			$this->getByte(); //cleanRecipes
		}
	}

	private static function writeEntry($entry, BinaryStream $stream){
		if($entry instanceof ShapelessRecipe){
			return self::writeShapelessRecipe($entry, $stream);
		}elseif($entry instanceof ShapedRecipe){
			return self::writeShapedRecipe($entry, $stream);
		}elseif($entry instanceof FurnaceRecipe){
			return self::writeFurnaceRecipe($entry, $stream);
		}
		//TODO: add MultiRecipe

		return -1;
	}

	private static function writeShapelessRecipe(ShapelessRecipe $recipe, BinaryStream $stream){
		$stream->putUnsignedVarInt($recipe->getIngredientCount());
		foreach($recipe->getIngredientList() as $item){
			$stream->putSlot($item);
		}

		$stream->putUnsignedVarInt(1);
		$stream->putSlot($recipe->getResult());

		$stream->putUUID($recipe->getId());

		return CraftingDataPacket::ENTRY_SHAPELESS;
	}

	private static function writeShapedRecipe(ShapedRecipe $recipe, BinaryStream $stream){
		$stream->putVarInt($recipe->getWidth());
		$stream->putVarInt($recipe->getHeight());

		for($z = 0; $z < $recipe->getHeight(); ++$z){
			for($x = 0; $x < $recipe->getWidth(); ++$x){
				$stream->putSlot($recipe->getIngredient($x, $z));
			}
		}

		$stream->putUnsignedVarInt(1);
		$stream->putSlot($recipe->getResult());

		$stream->putUUID($recipe->getId());

		return CraftingDataPacket::ENTRY_SHAPED;
	}

	private static function writeFurnaceRecipe(FurnaceRecipe $recipe, BinaryStream $stream){
		if(!$recipe->getInput()->hasAnyDamageValue()){ //Data recipe
			$stream->putVarInt($recipe->getInput()->getId());
			$stream->putVarInt($recipe->getInput()->getDamage());
			$stream->putSlot($recipe->getResult());

			return CraftingDataPacket::ENTRY_FURNACE_DATA;
		}else{
			$stream->putVarInt($recipe->getInput()->getId());
			$stream->putSlot($recipe->getResult());

			return CraftingDataPacket::ENTRY_FURNACE;
		}
	}

	private static function writeEntry82($entry, BinaryStream $stream){
		if($entry instanceof ShapelessRecipe){
			return self::writeShapelessRecipe82($entry, $stream);
		}elseif($entry instanceof ShapedRecipe){
			return self::writeShapedRecipe82($entry, $stream);
		}elseif($entry instanceof FurnaceRecipe){
			return self::writeFurnaceRecipe82($entry, $stream);
		}elseif($entry instanceof EnchantmentList){
			return self::writeEnchantList82($entry, $stream);
		}

		return -1;
	}

	private static function writeShapelessRecipe82(ShapelessRecipe $recipe, BinaryStream $stream){
		$stream->putInt($recipe->getIngredientCount());
		foreach($recipe->getIngredientList() as $item){
			$stream->putSlot($item);
		}

		$stream->putInt(1);
		$stream->putSlot($recipe->getResult());

		$stream->putUUID($recipe->getId());

		return CraftingDataPacket::ENTRY_SHAPELESS;
	}

	private static function writeShapedRecipe82(ShapedRecipe $recipe, BinaryStream $stream){
		$stream->putInt($recipe->getWidth());
		$stream->putInt($recipe->getHeight());

		for($z = 0; $z < $recipe->getWidth(); ++$z){
			for($x = 0; $x < $recipe->getHeight(); ++$x){
				$stream->putSlot($recipe->getIngredient($x, $z));
			}
		}

		$stream->putInt(1);
		$stream->putSlot($recipe->getResult());

		$stream->putUUID($recipe->getId());

		return CraftingDataPacket::ENTRY_SHAPED;
	}

	private static function writeFurnaceRecipe82(FurnaceRecipe $recipe, BinaryStream $stream){
		if($recipe->getInput()->getDamage() !== null){ //Data recipe
			$stream->putInt(($recipe->getInput()->getId() << 16) | ($recipe->getInput()->getDamage()));
			$stream->putSlot($recipe->getResult());

			return CraftingDataPacket::ENTRY_FURNACE_DATA;
		}else{
			$stream->putInt($recipe->getInput()->getId());
			$stream->putSlot($recipe->getResult());

			return CraftingDataPacket::ENTRY_FURNACE;
		}
	}

	private static function writeEnchantList82(EnchantmentList $list, BinaryStream $stream){
		$stream->putByte($list->getSize());
		for($i = 0; $i < $list->getSize(); ++$i){
			$entry = $list->getSlot($i);
			$stream->putInt($entry->getCost());
			$stream->putByte(count($entry->getEnchantments()));
			foreach($entry->getEnchantments() as $enchantment){
				$stream->putInt($enchantment->getId());
				$stream->putInt($enchantment->getLevel());
			}
			$stream->putString($entry->getRandomName());
		}

		return CraftingDataPacket::ENTRY_ENCHANT_LIST;
	}

	public function addShapelessRecipe(ShapelessRecipe $recipe){
		$this->entries[] = $recipe;
	}

	public function addShapedRecipe(ShapedRecipe $recipe){
		$this->entries[] = $recipe;
	}

	public function addFurnaceRecipe(FurnaceRecipe $recipe){
		$this->entries[] = $recipe;
	}

	public function encode($protocol){
		$this->reset($protocol);
		if($protocol > 84){
			$this->putUnsignedVarInt(count($this->entries));
			$writer = new BinaryStream();
			$writer->setProtocol($protocol);
			foreach($this->entries as $d){
				$entryType = self::writeEntry($d, $writer);
				if($entryType >= 0){
					$this->putVarInt($entryType);
					$this->put($writer->getBuffer());
				}else{
					$this->putVarInt(-1);
				}
				$writer->reset();
			}
			$this->putBool($this->cleanRecipes);
		}else{
			$this->putInt(count($this->entries));
			$writer = new BinaryStream();
			$writer->setProtocol($protocol);
			foreach($this->entries as $d){
				$entryType = self::writeEntry82($d, $writer);
				if($entryType >= 0){
					$this->putInt($entryType);
					$this->putInt(strlen($writer->getBuffer()));
					$this->put($writer->getBuffer());
				}else{
					$this->putInt(-1);
					$this->putInt(0);
				}
				$writer->reset();
			}
			$this->putByte($this->cleanRecipes ? 1 : 0);
		}
	}

}
