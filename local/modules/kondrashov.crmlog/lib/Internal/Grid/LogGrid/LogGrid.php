<?php

namespace Kondrashov\CrmLog\Internal\Grid\LogGrid;

use Bitrix\Main\Grid\Column\Columns;
use Bitrix\Main\Grid\Grid;
use Bitrix\Main\Grid\Pagination\LazyLoadTotalCount;
use Bitrix\Main\Grid\Pagination\PaginationFactory;
use Bitrix\Main\Grid\Row\Rows;
use Bitrix\Main\UI\PageNavigation;


class LogGrid extends Grid
{
	use LazyLoadTotalCount;

	protected function createColumns(): Columns
	{
		return new Columns(
			new LogColumnDataProvider($this->getSettings()),
		);
	}

	protected function createRows(): Rows
	{
		\Bitrix\Main\UI\Extension::load([
			'ui.common',
			'ui.avatar',
		]);

		$rowAssembler = new LogRowAssembler($this->getVisibleColumnsIds());
		$actionsProvider = new LogActionDataProvider();

		return new Rows($rowAssembler, $actionsProvider);
	}

	protected function createFilter(): ?LogFilter
	{
		return new LogFilter(
			$this->getId(),
			new LogFilterDataProvider($this->getId()),
		);
	}

	public function createPagination(): PageNavigation
	{
		$pagination = (new PaginationFactory($this, $this->getPaginationStorage()))->create();
		$pagination->setPageSize(999999);

		return $pagination;
	}
}