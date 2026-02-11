<?php

namespace Kondrashov\CrmLog\Provider;

use Kondrashov\CrmLog\Internal\Container;
use Kondrashov\Crmlog\Internal\Repository\LogRepositoryInterface;

class LogProvider
{
	private LogRepositoryInterface $repository;

	public function __construct()
	{
		$this->repository = Container::getInstance()->getLogRepository();
	}

	public function getList(array $parameters): array
	{
		return $this->repository->getList($parameters);
	}
}