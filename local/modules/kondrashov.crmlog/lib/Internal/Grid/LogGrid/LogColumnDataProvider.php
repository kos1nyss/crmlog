<?php

namespace Kondrashov\CrmLog\Internal\Grid\LogGrid;

use Bitrix\Main\Grid\Column\DataProvider;

class LogColumnDataProvider extends DataProvider
{
	public function prepareColumns(): array
	{
		return [
			$this->createColumn('ID')
				->setDefault(true)
				->setName('ID')
				->setWidth(100)
				->setSort('ID'),

			$this->createColumn('UF_USER_ID')
				->setDefault(true)
				->setName('Пользователь')
				->setWidth(100)
				->setSort('UF_USER_ID'),

			$this->createColumn('UF_ELEMENT_ID')
				->setDefault(true)
				->setName('Элемент')
				->setWidth(100)
				->setSort('UF_ELEMENT_ID'),

			$this->createColumn('UF_ENTITY_ID')
				->setDefault(true)
				->setName('ID сущности')
				->setWidth(100)
				->setSort('UF_ELEMENT_ID'),

			$this->createColumn('UF_CHANGE_LOG')
				->setDefault(true)
				->setName('Изменения')
				->setWidth(100)
				->setSort('UF_CHANGE_LOG'),

			$this->createColumn('UF_DATE')
				->setDefault(true)
				->setName('Дата изменения')
				->setWidth(200)
				->setSort('UF_DATE'),
		];
	}
}
