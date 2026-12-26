<?php

/*
 *
 *  ____                                  ____  _    _
 * |  _ \ ___ _ __ ___  ___  _ __   __ _ / ___|| | _(_)_ __
 * | |_) / _ \ '__/ __|/ _ \| '_ \ / _` |\___ \| |/ / | '_ \
 * |  __/  __/ |  \__ \ (_) | | | | (_| | ___) |   <| | | | |
 * |_|   \___|_|  |___/\___/|_| |_|\__,_||____/|_|\_\_|_| |_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author Serhii Cherneha
 * @link https://chernega.eu.org/
 *
 *
 */

declare(strict_types=1);

namespace Newlandpe\PersonaSkin;

use pocketmine\entity\Skin;
use pocketmine\network\mcpe\convert\LegacySkinAdapter;
use pocketmine\network\mcpe\protocol\types\skin\SkinData;
use WeakMap;

final class PersonaSkinAdapter extends LegacySkinAdapter {

    /** @var WeakMap<Skin, SkinData> */
    private WeakMap $personaSkinData;

    public function __construct() {
        $this->personaSkinData = new WeakMap();
    }

    public function fromSkinData(SkinData $data): Skin {
        $skin = parent::fromSkinData($data);
        if ($data->isPersona()) {
            $this->personaSkinData[$skin] = $data;
        }
        return $skin;
    }

    public function toSkinData(Skin $skin): SkinData {
        return $this->personaSkinData[$skin] ?? parent::toSkinData($skin);
    }
}
