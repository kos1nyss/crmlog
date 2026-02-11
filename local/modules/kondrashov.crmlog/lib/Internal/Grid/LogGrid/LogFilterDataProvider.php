<?php

namespace Kondrashov\CrmLog\Internal\Grid\LogGrid;

use Bitrix\Main\Filter\DataProvider;
use Bitrix\Main\Filter\Settings;

class LogFilterDataProvider extends DataProvider
{
	private string $gridId;

	public function __construct(string $gridID)
	{
		$this->gridId = $gridID;
	}

	/**
	 * @inheritDoc
	 */
	public function getSettings(): Settings
	{
		return new Settings([
			'ID' => $this->gridId,
		]);
	}

	public function prepareFields(): array
	{
		$result = [];

		$result['UF_USER_ID'] = $this->createField('UF_USER_ID', [
			'name' => 'Пользователь',
			'type' => 'integer',
			'default' => true,
		]);

		$result['UF_DATE'] = $this->createField('UF_DATE', [
			'name' => 'Дата',
			'type' => 'date',
			'default' => true,
		]);

		return $result;
	}

	public function prepareFieldData($fieldID)
	{
		return [];
	}
}
