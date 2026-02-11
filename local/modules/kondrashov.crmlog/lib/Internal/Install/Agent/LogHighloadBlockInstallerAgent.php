<?php

namespace Kondrashov\CrmLog\Internal\Install\Agent;

use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Entity\AddResult;
use Bitrix\Main\Error;
use Bitrix\Main\Loader;
use CUserTypeEntity;
use Kondrashov\CrmLog\Internal\Entity\HighloadBlockName;
use Kondrashov\CrmLog\Internal\Integration\HighloadBlock\HighloadBlockProvider;

final class LogHighloadBlockInstallerAgent
{
	public static function execute(): void
	{
		if (!Loader::includeModule('highloadblock'))
		{
			return;
		}

		$addHighloadBlockResult = self::addHighloadBlock();
		if (!$addHighloadBlockResult->isSuccess())
		{
			return;
		}

		$highloadBlockId = (int)$addHighloadBlockResult->getId();
		self::addFieldsToHighloadBlock($highloadBlockId);
	}

	private static function addHighloadBlock(): AddResult
	{
		if (!Loader::includeModule('kondrashov.crmlog'))
		{
			$addResult = new AddResult();
			$addResult->addError(new Error('Module "kondrashov.crmlog" not found.'));

			return $addResult;
		}

		$highloadBlock = (new HighloadBlockProvider())->getTableByName(HighloadBlockName::CRM_LOG);
		if ($highloadBlock)
		{
			$addResult = new AddResult();
			$addResult->addError(new Error('HighloadBlock "CrmLog" already exists.'));

			return $addResult;
		}

		$data = [
			'NAME' => HighloadBlockName::CRM_LOG,
			'TABLE_NAME' => 'b_crmlog_log',
		];

		return HighloadBlockTable::add($data);
	}

	private static function addFieldsToHighloadBlock(int $highloadBlockId): void
	{
		$userTypeEntity = new CUserTypeEntity();

		$entityId = 'HLBLOCK_' . $highloadBlockId;

		$fields = [
			[
				'ENTITY_ID' => $entityId,
				'FIELD_NAME' => 'UF_USER_ID',
				'USER_TYPE_ID' => 'employee',
				'XML_ID' => 'UF_USER_ID',
				'SORT' => 100,
				'MANDATORY' => 'Y',
			],
			[
				'ENTITY_ID' => $entityId,
				'FIELD_NAME' => 'UF_ENTITY_ID',
				'USER_TYPE_ID' => 'string',
				'XML_ID' => 'UF_ENTITY_ID',
				'SORT' => 200,
				'MANDATORY' => 'Y',
			],
			[
				'ENTITY_ID' => $entityId,
				'FIELD_NAME' => 'UF_ELEMENT_ID',
				'USER_TYPE_ID' => 'integer',
				'XML_ID' => 'UF_ELEMENT_ID',
				'SORT' => 300,
				'MANDATORY' => 'Y',
			],
			[
				'ENTITY_ID' => $entityId,
				'FIELD_NAME' => 'UF_CHANGE_LOG',
				'USER_TYPE_ID' => 'string',
				'XML_ID' => 'UF_CHANGE_LOG',
				'SORT' => 500,
				'MANDATORY' => 'Y',
			],
			[
				'ENTITY_ID' => $entityId,
				'FIELD_NAME' => 'UF_DATE',
				'USER_TYPE_ID' => 'datetime',
				'XML_ID' => 'UF_DATE',
				'SORT' => 600,
				'MANDATORY' => 'Y',
			],
		];

		foreach ($fields as $field)
		{
			$userTypeEntity->Add($field);
		}
	}
}