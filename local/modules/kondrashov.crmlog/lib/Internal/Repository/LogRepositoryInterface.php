<?php

namespace Kondrashov\Crmlog\Internal\Repository;

interface LogRepositoryInterface extends RepositoryInterface
{
	public function add(array $parameters): bool;

	public function getList(array $parameters): array;

	public function delete(array $filter): bool;
}