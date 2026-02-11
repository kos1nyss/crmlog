<?php

namespace Kondrashov\CrmLog\Internal\Integration\HighloadBlock;

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Loader;

class HighloadBlockProvider
{
	/** @return class-string<\Bitrix\Main\ORM\Entity> */
	public function getDataClassByName(string $name): ?string
	{
		if (!Loader::includeModule('highloadblock'))
		{
			return null;
		}

		$highloadBlock = $this->getTableByName($name);
		if (!$highloadBlock)
		{
			return null;
		}

		$entity = HighloadBlockTable::compileEntity($highloadBlock);

		return $entity->getDataClass();
	}

	public function getTableByName(string $name): ?array
	{
		if (!Loader::includeModule('highloadblock'))
		{
			return null;
		}

		$highloadBlock = HighloadBlockTable::getList([
			'filter' => ['=NAME' => $name],
			'select' => ['*']
		])->fetch();

		if (!$highloadBlock)
		{
			return null;
		}

		return $highloadBlock;
	}
}