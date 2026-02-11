<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}

use Bitrix\Booking\Component;
use Bitrix\Main\Grid\Component\ComponentParams;
use Bitrix\Main\Loader;
use Bitrix\Main\Grid\Settings;
use Kondrashov\CrmLog\Provider\LogProvider;

class KondrashovCrmLogGrid extends CBitrixComponent
{
	protected $gridId = 'KONDRASHOV_CRMLOG_GRID_' . SITE_ID;
	protected $filterId = 'KONDRASHOV_CRMLOG_GRID_FILTER_' . SITE_ID;

	public function executeComponent(): void
	{
		if (!Loader::includeModule('kondrashov.crmlog'))
		{
			ShowError('Mandatory modules are not installed: kondrashov.crmlog');

			return;
		}

		$this->arResult = $this->prepareData();

		$this->includeComponentTemplate();
	}

	protected function prepareData(): array
	{
		$result = [];

		$result['GRID_ID'] = $this->filterId;
		$result['FILTER_ID'] = $this->filterId;

		$grid = $this->getGrid();
		$grid->processRequest();

		$result['GRID_PARAMS'] = ComponentParams::get($grid);
		$result['GRID_FILTER'] = $grid->getFilter();

		return $result;
	}

	private function getGrid(): Kondrashov\CrmLog\Internal\Grid\LogGrid\LogGrid
	{
		if (!isset($this->grid)) {
			$grid = new Kondrashov\CrmLog\Internal\Grid\LogGrid\LogGrid(
				new Settings(['ID' => $this->gridId])
			);

			$logProvider = new LogProvider();
			$grid->setRawRowsWithLazyLoadPagination(
				function (array $ormParams) use ($logProvider)
				{
					unset($ormParams['limit'], $ormParams['offset']);
					return $logProvider->getList($ormParams);
				}
			);

			$grid->setTotalCountCalculator(
				function (array $ormParams) use ($logProvider)
				{
					unset($ormParams['limit'], $ormParams['offset']);
					return count($logProvider->getList($ormParams));
				}
			);

			$this->grid = $grid;
		}

		return $this->grid;
	}
}
