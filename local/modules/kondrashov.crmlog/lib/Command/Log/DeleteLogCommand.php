<?php

namespace Kondrashov\CrmLog\Command\Log;

use Bitrix\Main\Error;
use Bitrix\Main\Result;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\Web\Json;
use Kondrashov\CrmLog\Command\CommandInterface;
use Kondrashov\CrmLog\Internal\Container;
use Kondrashov\Crmlog\Internal\Repository\LogRepositoryInterface;

class DeleteLogCommand implements CommandInterface
{
	private LogRepositoryInterface $repository;

	public function __construct()
	{
		$this->repository = Container::getInstance()->getLogRepository();
	}

	public function execute(array $parameters): Result
	{
		$result = new Result();

		$logs = $this->repository->getList([
			'select' => ['ID'],
			'filter' => $parameters['FILTER'] ?? [],
			'limit' => $parameters['LIMIT'] ?? null,
		]);

		foreach ($logs as $log)
		{
			$this->repository->delete([
				'ID' => (int)$log['ID'],
			]);
		}

		return $result;
	}
}