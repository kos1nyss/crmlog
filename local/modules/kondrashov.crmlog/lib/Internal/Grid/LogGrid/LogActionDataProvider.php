<?php

namespace Kondrashov\CrmLog\Internal\Grid\LogGrid;

use Bitrix\Main\Grid\Row\Action\DataProvider;

class LogActionDataProvider extends DataProvider
{

	public function prepareActions(): array
	{
		return [];
	}
}