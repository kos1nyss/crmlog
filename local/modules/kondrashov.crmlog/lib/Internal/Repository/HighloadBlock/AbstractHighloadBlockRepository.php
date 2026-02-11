<?php

namespace Kondrashov\Crmlog\Internal\Repository\HighloadBlock;

use Kondrashov\CrmLog\Internal\Integration\HighloadBlock\HighloadBlockProvider;
use Kondrashov\Crmlog\Internal\Repository\RepositoryInterface;

abstract class AbstractHighloadBlockRepository implements RepositoryInterface
{
	private ?string $dataClass;

	public function __construct()
	{
		$this->dataClass = (new HighloadBlockProvider())
			->getDataClassByName($this->getHighloadBlockName())
		;
	}


	public function add(array $parameters): bool
	{
		if (!$this->hasDataClass())
		{
			return false;
		}

		return $this->getDataClass()::add($parameters)->isSuccess();
	}

	public function getList(array $parameters): array
	{
		if (!$this->hasDataClass())
		{
			return [];
		}

		return $this->getDataClass()::getList([
			'select' => $parameters['select'] ?? [],
			'filter' => $parameters['filter'] ?? [],
			'order' => $parameters['order'] ?? [],
			'limit' => $parameters['limit'] ?? null,
			'offset' => $parameters['offset'] ?? null,
		])->fetchAll();
	}

	public function delete(array $filter): bool
	{
		if (!$this->hasDataClass())
		{
			return false;
		}

		if (!isset($filter['ID']))
		{
			return false;
		}

		return $this->getDataClass()::delete((int)$filter['ID'])->isSuccess();
	}

	protected function hasDataClass(): bool
	{
		return !empty($this->getDataClass());
	}

	/** @return class-string<\Bitrix\Main\ORM\Entity> */
	protected function getDataClass(): string
	{
		return $this->dataClass;
	}

	abstract protected function getHighloadBlockName(): string;
}